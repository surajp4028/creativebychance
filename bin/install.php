<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/../app/bootstrap.php';
require ROOT . '/app/agency-content.php';
require ROOT . '/app/design-edition.php';
if (query('SELECT COUNT(*) FROM settings')->fetchColumn()) {
    echo "Studio schema is up to date. Existing content preserved.\n";
    exit;
}
$projects = require ROOT . '/app/projects.php';
$assets = [
    '/assets/brand/logo-white.png'=>'Studio logo · white', '/assets/brand/logo-purple.png'=>'Studio logo · purple',
    '/assets/brand/mark.png'=>'Studio monogram', '/assets/form-study.webp'=>'Studio form study'
];
$services = [
    ['Brand identity', 'Design', 'Logos, typography and colour systems that give your brand a recognisable signature. Get a practical identity kit for everything from your storefront to your social feed.'],
    ['Print & frames', 'Print', 'Business cards, brochures, packaging, signage and custom framed artwork. We design for the paper, finish and size of the final piece.'],
    ['Websites & stores', 'Web', 'Custom websites, WordPress builds and Shopify storefronts, from the first page layout to the checkout experience.'],
    ['Social media', 'Social', 'Content calendars, campaign graphics and day-to-day channel management built around your brand voice.'],
    ['Video & motion', 'Motion', 'Reels, edits and motion graphics that bring a product, campaign or brand story to life on screen.']
];
db()->beginTransaction();
try {
    foreach (['whatsapp'=>'','site_name'=>'Creative by Chance','email'=>'','phone'=>'','logo_dark'=>'/assets/brand/logo-white.png','logo_light'=>'/assets/brand/logo-purple.png','favicon'=>'/assets/brand/mark.png','behance'=>'https://www.behance.net/aashuthedesigner'] as $key=>$value)
        query('INSERT INTO settings (setting_key,value) VALUES (?,?)',[$key,$value]);
    foreach ($projects as $i=>$p) {
        $assets[$p['image']] = $p['title'];
        query("INSERT INTO entries (kind,title,category,description,image,url,position,published) VALUES ('projects',?,?,?,?,?,?,1)",[$p['title'],$p['category'],$p['description'],$p['image'],$p['url'],$i+1]);
    }
    foreach ($assets as $path=>$label) {
        if (!is_file(PUBLIC_ROOT . $path)) throw new RuntimeException("Missing asset $path");
        query('INSERT INTO media (label,path,mime) VALUES (?,?,?)',[$label,$path,mime_content_type(PUBLIC_ROOT . $path)]);
    }
    foreach ($services as $i=>$row)
        query("INSERT INTO entries (kind,title,category,description,image,url,position,published) VALUES ('services',?,?,?,'','',?,1)", [...$row,$i+1]);
    install_agency_content();
    install_design_edition();
    backfill_slugs();
    db()->commit();
    echo "Studio database ready. Open /admin/ on localhost to create your account.\n";
} catch (Throwable $e) {if(db()->inTransaction()) db()->rollBack(); throw $e;}
