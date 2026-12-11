<?php
require_once __DIR__ . '/studio-navigation.php';
require_once __DIR__ . '/studio-sections.php';
function icon(string $name): string {
    $shapes = [
        'play'=>'<path d="m8 4 13 8-13 8z" fill="currentColor" stroke="none"/>',
        'spark'=>'<path d="M12 1c1.4 7.1 3.8 9.5 11 11-7.2 1.5-9.6 3.9-11 11C10.5 15.9 8.1 13.5 1 12 8.1 10.5 10.5 8.1 12 1Z" fill="currentColor" stroke="none"/>',
        'grid'=>'<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'chat'=>'<path d="M4 4h16v12H9l-5 4z"/>',
        'pen'=>'<path d="m3 21 3-8L16 3l5 5-10 10-8 3Zm3-8 5 5M14 5l5 5"/>',
        'print'=>'<path d="M7 8V3h10v5M7 17H3V9h18v8h-4"/><path d="M7 14h10v7H7z"/>',
        'web'=>'<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20M5 6.5h1"/>',
        'social'=>'<rect x="5" y="2" width="14" height="20" rx="3"/><path d="M10 18h4"/>',
        'motion'=>'<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m10 8 6 4-6 4z"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'menu'=>'<path d="M3 8h18M3 16h18"/>',
        'enlarge'=>'<path d="M4 9V4h5m6 0h5v5m0 6v5h-5m-6 0H4v-5"/>',
    ];
    return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $shapes[$name] . '</svg>';
}
function group_services(array $services): array {
    $result = [];
    foreach ($services as $service) $result[$service['category'] ?: 'Agency services'][] = $service;
    return $result;
}
function practice_url(string $name): string { return '/services?practice=' . rawurlencode($name); }
function practice_icon(string $name): string { return ['Brand & design'=>'pen','Print & packaging'=>'print','Web experiences'=>'web','Commerce'=>'grid','Social & content'=>'social','Motion & film'=>'motion','Digital growth'=>'spark'][$name] ?? 'spark'; }
function practice_summary(string $name): string {
    return [
        'Brand & design'=>'Identity, art direction and the visual systems that tie a brand together.',
        'Print & packaging'=>'Design for paper, packaging, retail spaces and the hands that hold it.',
        'Web experiences'=>'Responsive websites and publishing tools built for the people using them.',
        'Commerce'=>'Shopify and WooCommerce stores designed around products and customers.',
        'Social & content'=>'Editorial planning, channel management and campaign creative.',
        'Motion & film'=>'Video editing, brand films and motion systems for every screen.',
        'Digital growth'=>'Campaign creative, search visibility and performance reporting.',
    ][$name] ?? 'Explore the services in this practice.';
}
function page_start(array $s, string $title, string $description='', string $socialImage=''): void {
    $pageDescriptions = [
        '/services'=>'Browse graphic design, print, social media, motion, website and commerce services. Each brief lists its deliverables and production notes.',
        '/work'=>'Explore brand identity, print, social creative and website projects from the '.$s['site_name'].' portfolio.',
        '/studio'=>'Meet the studio through its visual disciplines, project milestones and approach to print, digital and motion production.',
        '/contact'=>'Send the studio a creative brief with your chosen service, project goals, timeline and budget.',
        '/toolkit'=>'Explore the design, video and development tools used to prepare campaign artwork, films, websites and storefronts.',
        '/motion'=>'Watch the identity film, typographic poster animations, print study and studio portfolio reel.',
        '/lab'=>'Create a typographic poster from a studio edition, customise the lettering and export your design as a PNG.',
    ];
    $description = $description ?: ($pageDescriptions[request_path()] ?? $s['site_name'].' designs brand identities, printed matter, campaigns, websites and motion for brands across print and digital.');
    $shareTitle = $title.' · '.$s['site_name'];
    $shareDescription = mb_strimwidth(strip_tags($description),0,165,'…');
    $shareImage = site_origin().'/assets/brand/social-preview.png';
    $canonical = site_origin().request_path();
    $filters = array_intersect_key($_GET, array_flip(['practice','collection','category','page','edition']));
    if ($filters) $canonical .= '?'.http_build_query($filters);
    ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=h($title)?> · <?=h($s['site_name'])?></title><meta name="description" content="<?=h(mb_strimwidth(strip_tags($description),0,165,'…'))?>">
<?php if (!empty($_GET['q'])): ?><meta name="robots" content="noindex,follow"><?php endif ?>
<?php if (http_response_code() !== 404): ?><link rel="canonical" href="<?=h($canonical)?>"><meta property="og:url" content="<?=h($canonical)?>"><?php endif ?>
<meta property="og:type" content="website"><meta property="og:site_name" content="<?=h($s['site_name'])?>">
<meta property="og:title" content="<?=h($shareTitle)?>"><meta property="og:description" content="<?=h($shareDescription)?>">
<meta property="og:image" content="<?=h($shareImage)?>"><meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="Creative by Chance studio logo">
<?php if ($socialImage): ?><meta property="og:image" content="<?=h(site_origin().$socialImage)?>"><meta property="og:image:alt" content="<?=h($title)?>"><?php endif ?>
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="<?=h($shareTitle)?>">
<meta name="twitter:description" content="<?=h($shareDescription)?>"><meta name="twitter:image" content="<?=h($shareImage)?>"><meta name="twitter:image:alt" content="Creative by Chance studio logo">
<?php if (request_path()==='/'): ?><link rel="preload" as="image" href="/assets/agency-hero.webp" fetchpriority="high"><?php endif ?>
<?php if ($s['favicon']): ?><link rel="icon" href="<?=h($s['favicon'])?>"><?php endif ?>
<link rel="stylesheet" href="/assets/site.css"><link rel="stylesheet" href="/assets/agency.css"><link rel="stylesheet" href="/assets/graphic.css"><link rel="stylesheet" href="/assets/cinema.css"><script src="/assets/graphic.js" defer></script><script src="/assets/site.js" defer></script></head><body>
<div class="studio-intro" aria-hidden="true"><img src="<?=h($s['logo_dark'] ?: '/assets/brand/logo-white.png')?>" alt=""><i></i></div>
<a class="skip" href="#main">Skip to content</a>
<?php studio_header($s); }
function page_end(array $s): void {
    studio_footer($s);
    $wa = ltrim($s['whatsapp'] ?? '', '+');
    $message = $wa ? 'Hi '.$s['site_name'].', I would like to discuss a project.' : 'Take a look at '.$s['site_name'].' — graphic design, print and motion.';
    $publicOrigin = getenv('CBC_SITE_URL');
    if (!$wa && $publicOrigin) $message .= ' '.rtrim($publicOrigin,'/').'/';
    $label = $wa ? 'Chat with the studio on WhatsApp' : 'Share the studio on WhatsApp'; ?>
<a class="wa-float" href="https://wa.me/<?=h($wa)?>?text=<?=rawurlencode($message)?>" target="_blank" rel="noopener" aria-label="<?=h($label)?>"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.5 11.7a8.6 8.6 0 0 1-12.8 7.5l-4.3 1.2 1.2-4.2a8.6 8.6 0 1 1 15.9-4.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M8.3 7.2c.3-.3.9-.3 1.1.1l1 2c.2.3-.1.7-.6 1.2.6 1.4 1.7 2.4 3.2 3 .4-.5.8-1.2 1.3-1l1.8.9c.4.2.4.6.2 1-.5 1.2-1.6 1.7-3 1.3-2.9-.9-5.6-3.4-6.4-6.1-.3-1 0-1.8 1.4-2.4Z" fill="currentColor"/></svg><span><?=h($label)?></span></a>
</body></html>
<?php }
function behance_gallery(string $url): bool {
    return strtolower((string)parse_url($url,PHP_URL_SCHEME)) === 'https'
        && in_array(strtolower((string)parse_url($url,PHP_URL_HOST)), ['www.behance.net','behance.net'], true)
        && preg_match('~^/gallery/[0-9]+(?:/|$)~', (string)parse_url($url,PHP_URL_PATH));
}
function studio_study(array $p): bool {
    return in_array($p['image'], ['/assets/work/form-and-frequency.webp','/assets/print-suite.webp','/assets/films/after-image.webp'], true);
}
function cover_image(string $path,string $alt,string $sizes): void {
    static $dimensions;
    $dimensions ??= require ROOT.'/app/preview-sizes.php';
    $size=$dimensions[$path] ?? null;
    ?><img loading="lazy" decoding="async" src="<?=h($path)?>" alt="<?=h($alt)?>"<?php if($size): ?> width="<?=$size[0]?>" height="<?=$size[1]?>" srcset="<?=h('/assets/previews/'.substr($path,8))?> 480w, <?=h($path)?> <?=$size[0]?>w" sizes="<?=h($sizes)?>"<?php endif ?>><?php
}
function missing_page(string $title): void { ?>
<section class="missing-page"><div class="wrap"><div><div class="eyebrow">404</div><h1><?=h($title)?></h1><p>Find a service, artwork or tool in the studio index.</p><form class="index-input" role="search" action="/search"><input required maxlength="100" type="search" name="q" aria-label="Search the studio" placeholder="What were you looking for?"><button>Search</button></form><div class="actions"><a class="text-link" href="/work">Browse projects</a><a class="text-link" href="/services">Browse services</a></div></div><img src="/assets/work/form-and-frequency.webp" alt="Studio poster editions"></div></section>
<?php }
function project_card(array $p): void { ?>
<a class="work-card" href="<?=entry_url($p,'projects')?>"><div class="work-image"><?php cover_image($p['image'],$p['title'].' project preview','(max-width:650px) 91vw, (max-width:900px) 45vw, 30vw'); ?></div><div class="work-caption"><div><span class="meta"><?=h($p['category'])?><?=studio_study($p)?' · Studio study':''?></span><h3><?=h($p['title'])?></h3></div><span class="open-icon"><?=icon('enlarge')?></span></div></a>
<?php }
function practice_art(string $practice): string {
    $names=['Brand & design'=>'identity','Print & packaging'=>'print','Web experiences'=>'web','Commerce'=>'commerce','Social & content'=>'social','Motion & film'=>'motion','Digital growth'=>'growth'];
    return '/assets/art/' . ($names[$practice] ?? 'identity') . '.webp';
}
