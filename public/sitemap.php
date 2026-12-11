<?php
require_once __DIR__.'/../app/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$paths = ['/', ...array_map(static fn($page)=>'/'.$page,array_keys(public_pages()))];
foreach (['services','projects'] as $kind) foreach (collection($kind) as $entry) $paths[]=entry_url($entry,$kind);
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><?php foreach ($paths as $path): ?><url><loc><?=h(site_origin().$path)?></loc></url><?php endforeach ?></urlset>
