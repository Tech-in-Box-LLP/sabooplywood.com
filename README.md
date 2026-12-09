# Saboo Plywood

Plain PHP website (PHP 8.2+) with an admin panel in `admin/`. Products, categories, brands and blog
articles are managed in the admin and shown on the website straight away. Enquiries go to WhatsApp;
there is no cart or payment.

## Run on XAMPP

1. Start **Apache** and **MySQL**.
2. Database details live in one file, used by both sides: `admin/config/database.php`.
3. On a new database, first import `admin/database/migration.sql`.
4. Create the catalogue tables and starter content (safe to run again):

   ```
   C:\xampp\php\php.exe database\setup.php
   ```

5. Website: <http://localhost/sabo/> · Admin: <http://localhost/sabo/admin/>

Login details are in `admin/README.md` ("Log in"). Change the password after the first sign-in.

## Daily use (admin)

| Task | Where | What appears on the website |
|---|---|---|
| Add or edit a product | Catalogue → Products | Products, category, brand and product pages |
| Show a product on the homepage | Star icon in the product list | "Featured Products" (up to 8) |
| Hide a product | Click its "Published" badge | Removed immediately |
| Categories (main → sub) | Catalogue → Categories | Categories page, menus, homepage tiles |
| Brands | Catalogue → Brands | Brands pages and homepage |
| Blog article | Blog → Blog Posts | Blog page, homepage, article page |

- "Display order": lower numbers come first.
- "Sample listing": shows an "illustrative" notice. Untick it once the details are verified.
- A product needs a category. Products in a hidden category are hidden too.

## How it works

```
Admin panel  ──writes──▶  MySQL  ◀──reads──  Website
```

| File | Job |
|---|---|
| `functions/db.php` | Database connection and image addresses |
| `functions/catalogue-data.php` | Loads categories, brands and published products |
| `functions/blog-data.php` | Loads published articles |
| `functions/helpers.php` | Shared page functions |
| `assets/css/catalogue.css` | Styles for the database-driven sections (no build step) |
| `sitemap.php` | `/sitemap.xml`, generated from the database |
| `database/` | `schema.sql`, `setup.php` and the starter content in `seed/` |

Business details (phone, WhatsApp, address, domain) are still in `config/site.php`.
The main stylesheet is built from `resources/css/input.css` with `npm run build`.

## Going live

1. Upload the site including `admin/` and all hidden `.htaccess` files. Skip `node_modules`,
   `resources`, `database/backups` and `.git` folders.
2. Export the local database and import it on the server, then update `admin/config/database.php`.
3. Move uploaded images too: `admin/storage/uploads/` (this folder must be writable).
4. Set `'env' => 'production'` and `'debug' => false` in `admin/config/app.php`, use HTTPS,
   and change the admin password.
5. Set the real domain in `config/site.php` and `APP_ENV=production` for the website.

## Check

```
C:\xampp\php\php.exe scripts\check.php
```

The starter products and photographs are illustrative (see `assets/images/CREDITS.md`). Replace them
with verified products, specifications and your own photos before launch.
