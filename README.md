# Saboo Plywood

A Core PHP 8.2+ catalogue with Tailwind CSS, vanilla JavaScript and local Lucide icons. The catalogue includes plywood listings and a broader product category directory, with WhatsApp enquiries. No database, admin, checkout, payments or backend API.

## Run locally

1. `npm ci`
2. `npm run build`
3. `php -S 127.0.0.1:8080`
4. Open http://127.0.0.1:8080

The committed compiled CSS and local icon script mean Node is not required on the hosting server. Edit `resources/css/input.css`, then rebuild CSS. Tailwind is compiled locally, never loaded through a CDN. Brand collections use a simple grid.

## Configuration

Edit `config/site.php`. Set the real domain, business address, phone, email, hours and `whatsapp` (country code followed by digits, without +, spaces or punctuation). Alternatively set `WHATSAPP_NUMBER` in your server environment. Unconfigured WhatsApp buttons are disabled; no placeholder number sends messages. Set `environment` to `production` or use `APP_ENV=production` to hide the development setup banner. Disabled contact controls remain disabled until configured.

The product directory includes plywood, doors, laminates, veneer, cement board, HDHMR and other categories. The catalogue contains 41 illustrative product listings across plywood, doors, laminates, veneer, cement board, hardware and panel categories. Product descriptions, selection options and image references are provided for browsing; they are not verified stock or manufacturer specifications. Brand availability remains unconfirmed. Brand wordmarks are styled text, not official logo assets. Brand availability and dealership relationships are unverified. Product names, specifications and variants are illustrative. Replace these with verified content before launch. Images are externally hosted representative Unsplash photographs, not product photographs; replace with licensed actual product photos. Google Fonts loads the requested fonts externally, with local system fallbacks. No social profiles or map location are invented. The contact page intentionally shows a map placeholder until a verified location is supplied.

## cPanel upload

1. Select PHP 8.2 or newer in cPanel.
2. Build CSS locally with `npm ci && npm run build`.
3. Upload root `.php` files, `includes`, `config`, `data`, `functions`, `assets`, `.htaccess`, `robots.txt` and `sitemap.xml` into the domain's `public_html`. Preserve hidden `.htaccess` files in subdirectories. No Node runtime required.
4. Do not upload `node_modules`, `scripts`, `resources`, package files or development tools.
5. Configure verified contacts and set production mode. Enable HTTPS for the domain.
6. Check direct PHP URLs, product options, search, filters and WhatsApp on desktop and mobile. Regenerate the sitemap if catalogue slugs change. Review the privacy policy against actual hosting and business practices.

Apache rules disable directory listings and protect includes/data/config from direct web requests. PHP includes continue to work. If the host restricts the `Options` directive, remove only `Options -Indexes` and disable directory listing through cPanel.

## Data and integration boundary

`data/brands.php`, `data/categories.php`, `data/products.php` are the central arrays. `functions/helpers.php` loads them once. Replace these loaders with your existing admin's data access later while preserving the array contracts; no integration exists now. IDs must match relationships. Each product has its own `variants`, images, specification rows, applications and quantity unit. Variants list valid combinations; the product UI restricts subsequent choices to valid combinations. Listings share `catalogue()` and cards. GET filters are shareable and require no JavaScript.

## Verification

Run `php scripts/check.php` for data consistency, variants, route and sitemap checks. Use `find . -name '*.php' -not -path './node_modules/*' -exec php -l {} \;` for PHP syntax validation. Product quantity accepts 1–100 units and is clamped before the WhatsApp message is built. Messages use `encodeURIComponent()` and the canonical configured domain.

## Catalogue photographs

Product and category imagery uses curated Unsplash plywood sheets, stacked boards and woodgrain material references. Known image attributions are recorded in `assets/images/CREDITS.md`; product image URLs are in the catalogue data. These are visual references rather than photographs of the named sample SKU. The storefront uses plywood photography in its banners; room-design and non-plywood product sections have been removed.

## Plywood storefront

The product listings cover the category tree supplied by the business. Customers can search by product name, filter by category, brand and thickness where listed, and select product options and quantity on detailed product pages. The category directory also includes the broader range supplied by the business; replace illustrative entries with verified inventory, specifications, availability and imagery before launch. Mobile filters expand from the Filter plywood control. All prices remain on request. No purchasing or checkout flow is implied.

# sabooplywood.com
