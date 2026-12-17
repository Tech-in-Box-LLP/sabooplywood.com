<?php
/**
 * Quote requests: when a visitor presses "Submit quote" on the checkout page, their details and the items of
 * their quote list are saved here, and show up in the admin under "Quote Requests" and on its dashboard.
 * Nothing is saved before they press the button.
 *
 * Kept to what a quote needs: name, phone, optional email, delivery address, city, pincode, notes and the items.
 * No IP address, device details or tracking data. leadPurge() deletes requests after LEAD_SUBMITTED_DAYS.
 * Keep admin/app/Controllers/LeadController.php (same table) in step with this file.
 */
const PRIVACY_VERSION = '2026-12-17';   // change when the privacy policy wording changes
const LEAD_SUBMITTED_DAYS = 365;        // requests are deleted after this many days

function ensureLeadTable(): void
{
    static $done = false;
    if ($done) { return; }
    db()->exec('CREATE TABLE IF NOT EXISTS quote_leads (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        token CHAR(32) NOT NULL,
        status ENUM(\'draft\',\'submitted\') NOT NULL DEFAULT \'submitted\',
        basis ENUM(\'consent\',\'request\') NOT NULL DEFAULT \'request\',
        name VARCHAR(150) NULL, phone VARCHAR(30) NULL, email VARCHAR(190) NULL,
        address VARCHAR(500) NULL, city VARCHAR(100) NULL, pincode VARCHAR(10) NULL, notes VARCHAR(1000) NULL,
        items_json LONGTEXT NULL,
        item_count INT UNSIGNED NOT NULL DEFAULT 0,
        total_qty INT UNSIGNED NOT NULL DEFAULT 0,
        consent_at DATETIME NULL,
        policy_version VARCHAR(20) NOT NULL,
        order_reference VARCHAR(30) NULL,
        follow_up ENUM(\'new\',\'contacted\',\'closed\') NOT NULL DEFAULT \'new\',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_quote_leads_token (token),
        KEY idx_quote_leads_status (status, updated_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    $done = true;
}

/** Items of the quote list as stored with the request. */
function leadItems(array $lines): array
{
    return array_map(static fn (array $l): array => [
        'id' => (int) $l['product']['id'],
        'name' => $l['product']['name'],
        'options' => optionsText($l['options']),
        'qty' => (int) $l['qty'],
        'unit' => $l['product']['unit'],
    ], $lines);
}

/** Saves the submitted quote request (called right after the order is saved). */
function leadSave(array $customer, array $lines, string $ref): void
{
    ensureLeadTable();
    $items = leadItems($lines);
    db()->prepare("INSERT INTO quote_leads (token,status,basis,name,phone,email,address,city,pincode,notes,items_json,item_count,total_qty,order_reference,policy_version)
                   VALUES (?,'submitted','request',?,?,?,?,?,?,?,?,?,?,?,?)")
        ->execute([bin2hex(random_bytes(16)), $customer['name'], $customer['phone'], $customer['email'] ?: null, $customer['address'], $customer['city'],
            $customer['pincode'], $customer['notes'] ?: null, json_encode($items, JSON_UNESCAPED_UNICODE), count($items),
            array_sum(array_column($items, 'qty')), $ref, PRIVACY_VERSION]);
    if (random_int(1, 40) === 1) { leadPurge(); }
}

/** Storage limitation: deletes requests older than the retention period. */
function leadPurge(): void
{
    ensureLeadTable();
    db()->exec("DELETE FROM quote_leads WHERE created_at < (NOW() - INTERVAL ".(int) LEAD_SUBMITTED_DAYS." DAY)");
    db()->exec("DELETE FROM quote_leads WHERE status = 'draft'"); // older versions of the site could keep drafts; none are kept now
}
