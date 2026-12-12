# Creative by Chance

Plain PHP 8.2, HTML, CSS and JavaScript. The local installation uses SQLite through PDO. The included fonts and portfolio images are served locally.

## Local preview

Run these commands from the project directory.

```sh
php bin/install.php
php -S 127.0.0.1:8911 -t public
```

Open [the website](http://127.0.0.1:8911/) or [the admin](http://127.0.0.1:8911/admin/). The first admin visit on localhost lets the owner choose a username and password. Subsequent visits require sign-in. Serve only the `public` directory.

## Editing

- **Site settings** controls the site name, public contact details, dark-background and light-background logos, favicon and Behance profile. Blank contact fields are hidden.
- **Media library** accepts PNG, JPEG, WebP and GIF images plus MP4 and WebM videos. Upload an image here before selecting it as a cover or logo. Select a video in the project editor to play it on the project page. Rename images or remove unused ones.
- **Projects, Services, Testimonials, Process and FAQs** support adding, editing, ordering, publishing and deleting entries. The homepage shows published creative projects in display order, with category filters and a swipeable artwork gallery. Website and store projects appear in a separate collection. The design lab includes three original editable poster editions. The archive opens on graphic work and has tabs for websites and the entire collection. Project pages support paper, slate and ink viewing backgrounds, and their enquiry links carry the project reference to the studio inbox.
- **Enquiries** holds briefs submitted through the contact form. Each brief includes the sender's reply email. Delivery to the dashboard works locally.
- **Storage** uses `storage/studio.sqlite` and `public/uploads/`. Back up both to retain content and uploaded files. Running the installer again preserves the existing installation.

## Agency pages

The studio index at `/search` searches published projects, services and the tool library. Press Ctrl+K or Command+K to open it.

The homepage links to the capabilities directory, individual service pages, project case studies, agency profile, design lab and enquiry form. Services are grouped by their editable category. Each service has its own brief and deliverables. Selecting “Discuss this service” carries the service into the enquiry form.

Project pages include a full-screen preview, a detail crop and the next project. The design lab renders editable posters locally and exports PNG files. The screening room includes a ten-second identity film, three eight-second studio films and the 18-second silent portfolio montage. The montage has English captions. The toolkit includes production notes and source links.

The agency installation and print suite are original visualisations produced for this website. The website portfolio covers are captures of sites in the supplied Gaurav Kumar portfolio.

## Shared hosting with MySQL or MariaDB

1. Choose PHP 8.2 or later with PDO MySQL, mbstring and fileinfo. Create a database and grant its user access to read and edit rows and to create tables, columns and indexes.
2. Extract the hosting ZIP in the domain folder that **contains** `public_html`. Check that `public_html/index.php` and `app/bootstrap.php` sit under that same domain folder. Only `public_html` should be web-accessible. Keep `public_html/uploads` writable by PHP. The Apache rewrite rules ship in `public_html/.htaccess`.
3. Copy `config/database.example.php` to `config/database.php` alongside the example. Enter the hosting panel's MySQL host, database name, database username and database password. PHP server environment variables `CBC_DSN`, `CBC_DB_USER` and `CBC_DB_PASSWORD` can also supply these settings.
4. In phpMyAdmin select the new, empty database and import `database/creative-by-chance.mysql.sql` once. It contains the current portfolio, settings, media paths and the admin password hash. The image and video files come with the hosting package. On a database already containing studio records the export skips its data inserts.
5. Open the home page and sign in at `/admin/` using the separately supplied studio admin credentials.

### Git deployment directly into public_html

If the hosting panel clones this repository into the domain’s existing `public_html`, keep the repository’s root `.htaccess` alongside `app/` and `public/`. On Apache-compatible hosting with rewrite support it serves the homepage from `public/index.php`, keeps normal project URLs and blocks HTTP access to private project directories. Keep the hosting database configuration in `config/database.php`. An existing installation can deploy this routing file independently.

### Later releases

Upload the updated application files, keeping the live `config/database.php` and `public_html/uploads/`. The first database request runs pending numbered schema migrations under a database lock. The ledger `cbc_schema_migrations` records each completed step. Later requests check the ledger. The upgrade path preserves existing CMS content and runs independently of the initial SQL import.

When introducing a schema change, add a numbered, retryable step in `app/schema.php` and update the fresh table definitions there. For existing rows, give new fields a compatible default or allow NULL. Back up the hosting database and uploads before a release. To generate a new first-install snapshot from the currently configured database, run `php bin/export-mysql.php > database/creative-by-chance.mysql.sql` locally.

## Public URLs and project briefs

Services use `/services/{slug}` and projects use `/work/{slug}`. The installer backfills existing records. New records receive permanent slugs and a title change preserves the published address. Legacy numeric project and service links send a permanent redirect. The XML sitemap is available at `/sitemap.php`. Set `CBC_SITE_URL` to the public HTTPS origin for production canonical and sharing links. Apache uses the rewrite file in `public/`. Other production servers should send non-file page requests to `public/index.php`.

Set the WhatsApp business number, including country code, in admin Site settings to open a direct chat. With an empty number the button opens WhatsApp sharing. The homepage shows three labelled example testimonials until a client testimonial with a client name is published in the admin. Original studio notes appear under their own label. The contact form saves optional company, timeline and budget details alongside the enquiry in the local inbox.

### Brand typography

The site and admin use Roc Grotesk when its webfonts are available. For hosting, put licensed WOFF2 files named `regular.woff2`, `medium.woff2` and `bold.woff2` in `public/assets/fonts/roc-grotesk/` (or `public_html/assets/fonts/roc-grotesk/` in the hosting bundle). These private files are excluded from Git. Without them the site uses the bundled Geist fallback. Localhost can preview the supplied personal-use OTF demo from `assets/fonts/roc-demo/`.
