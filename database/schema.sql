-- Saboo Plywood catalogue tables.
-- They live in the same database as the admin CMS (see admin/config/database.php).
-- Run through `php database/setup.php`; safe to run more than once.

CREATE TABLE IF NOT EXISTS product_categories (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    parent_id        INT UNSIGNED NULL,
    name             VARCHAR(150) NOT NULL,
    slug             VARCHAR(170) NOT NULL,
    description      TEXT NULL,
    long_description TEXT NULL,
    faqs             TEXT NULL,
    image            VARCHAR(500) NULL,
    image_alt        VARCHAR(255) NULL,
    icon             VARCHAR(50) NULL,
    sort_order       INT NOT NULL DEFAULT 0,
    is_active        TINYINT(1) NOT NULL DEFAULT 1,
    show_on_home     TINYINT(1) NOT NULL DEFAULT 1,
    meta_title       VARCHAR(255) NULL,
    meta_description VARCHAR(320) NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_product_categories_slug (slug),
    KEY idx_product_categories_parent (parent_id),
    CONSTRAINT fk_product_categories_parent FOREIGN KEY (parent_id) REFERENCES product_categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS brands (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name             VARCHAR(150) NOT NULL,
    slug             VARCHAR(170) NOT NULL,
    description      TEXT NULL,
    logo             VARCHAR(500) NULL,
    sort_order       INT NOT NULL DEFAULT 0,
    is_active        TINYINT(1) NOT NULL DEFAULT 1,
    show_on_home     TINYINT(1) NOT NULL DEFAULT 1,
    meta_title       VARCHAR(255) NULL,
    meta_description VARCHAR(320) NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_brands_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS brand_categories (
    brand_id    INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    sort_order  INT NOT NULL DEFAULT 0,
    PRIMARY KEY (brand_id, category_id),
    KEY idx_brand_categories_category (category_id),
    CONSTRAINT fk_brand_categories_brand FOREIGN KEY (brand_id) REFERENCES brands (id) ON DELETE CASCADE,
    CONSTRAINT fk_brand_categories_category FOREIGN KEY (category_id) REFERENCES product_categories (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id       INT UNSIGNED NOT NULL,
    brand_id          INT UNSIGNED NULL,
    name              VARCHAR(190) NOT NULL,
    slug              VARCHAR(190) NOT NULL,
    sku               VARCHAR(80) NULL,
    short_description VARCHAR(500) NULL,
    description       TEXT NULL,
    image             VARCHAR(500) NULL,
    image_alt         VARCHAR(255) NULL,
    gallery           LONGTEXT NULL,
    unit              VARCHAR(40) NOT NULL DEFAULT 'Sheets',
    price_text        VARCHAR(100) NULL,
    variants          LONGTEXT NULL,
    features          LONGTEXT NULL,
    applications      LONGTEXT NULL,
    specifications    LONGTEXT NULL,
    status            ENUM('published','draft') NOT NULL DEFAULT 'draft',
    is_featured       TINYINT(1) NOT NULL DEFAULT 0,
    is_illustrative   TINYINT(1) NOT NULL DEFAULT 0,
    sort_order        INT NOT NULL DEFAULT 0,
    meta_title        VARCHAR(255) NULL,
    meta_description  VARCHAR(320) NULL,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_products_slug (slug),
    KEY idx_products_category (category_id),
    KEY idx_products_brand (brand_id),
    KEY idx_products_status (status, sort_order),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES product_categories (id),
    CONSTRAINT fk_products_brand FOREIGN KEY (brand_id) REFERENCES brands (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reference      VARCHAR(20) NOT NULL,
    customer_name  VARCHAR(150) NOT NULL,
    phone          VARCHAR(30) NOT NULL,
    email          VARCHAR(190) NULL,
    address        VARCHAR(500) NOT NULL,
    city           VARCHAR(120) NOT NULL,
    pincode        VARCHAR(12) NOT NULL,
    notes          VARCHAR(1000) NULL,
    status         VARCHAR(20) NOT NULL DEFAULT 'new',
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_orders_reference (reference)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id     INT UNSIGNED NOT NULL,
    product_id   INT UNSIGNED NOT NULL,
    product_name VARCHAR(190) NOT NULL,
    options      VARCHAR(500) NULL,
    quantity     INT UNSIGNED NOT NULL,
    unit         VARCHAR(40) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_order_items_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
