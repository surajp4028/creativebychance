<?php
require_once __DIR__ . '/studio-navigation.php';
require_once __DIR__ . '/studio-sections.php';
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
function layout_asset(string $file): string {
    $path = '/assets/'.$file;
    return $path.'?v='.filemtime(PUBLIC_ROOT.$path);
}
function page_start(array $s, string $title, string $description=''): void {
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
    $shareTitle = request_path()==='/' ? $s['site_name'].' · Graphic Design Studio' : $title.' · '.$s['site_name'];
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
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="<?=h($shareTitle)?>">
<meta name="twitter:description" content="<?=h($shareDescription)?>"><meta name="twitter:image" content="<?=h($shareImage)?>"><meta name="twitter:image:alt" content="Creative by Chance studio logo">
<?php if (request_path()==='/'): ?><link rel="preload" as="image" href="/assets/brand/mark.png" fetchpriority="high"><?php endif ?>
<?php studio_favicons($s); studio_font_faces(); ?>
<style>
.studio-splash[hidden]{display:none!important}
.studio-splash{position:fixed;inset:0;z-index:9999;display:grid;align-content:center;justify-items:center;gap:24px;background:radial-gradient(ellipse at 50% 35%,#6356EE,#1D128D 72%);pointer-events:none;color:#e7e6fc}
.studio-splash img{width:min(64vw,340px);height:64px;object-fit:contain}
.studio-splash small{font:500 11px/1.4 system-ui,sans-serif;letter-spacing:.16em;text-transform:uppercase}
.studio-splash i{width:min(42vw,180px);height:2px;background:#6356EE;overflow:hidden}
.studio-splash i::after{content:"";display:block;height:100%;background:#fff;transform-origin:left;animation:splash-line 1s ease-out both}
.studio-splash.is-ready{animation:splash-exit .28s ease forwards}
@keyframes splash-line{from{transform:scaleX(.06)}to{transform:scaleX(1)}}
@keyframes splash-exit{to{opacity:0;visibility:hidden}}
@media(prefers-reduced-motion:reduce){.studio-splash{display:none!important}}
</style>
<link rel="stylesheet" href="<?=h(layout_asset('palette.css'))?>"><link rel="stylesheet" href="<?=h(layout_asset('site.css'))?>"><link rel="stylesheet" href="<?=h(layout_asset('agency.css'))?>"><link rel="stylesheet" href="<?=h(layout_asset('graphic.css'))?>"><link rel="stylesheet" href="<?=h(layout_asset('cinema.css'))?>"><link rel="stylesheet" href="<?=h(layout_asset('studio-theme.css'))?>"><script src="<?=h(layout_asset('graphic.js'))?>" defer></script><script src="<?=h(layout_asset('site.js'))?>" defer></script></head><body>
<div class="studio-splash" hidden aria-hidden="true"><img src="<?=h($s['logo_dark'] ?: '/assets/brand/logo-white.png')?>" alt=""><i></i><small>Loading studio</small></div>
<script>
(() => {
    const splash = document.currentScript.previousElementSibling;
    if (matchMedia('(prefers-reduced-motion:reduce)').matches || getComputedStyle(splash).position !== 'fixed') return;
    const start = performance.now();
    splash.hidden = false;
    const finish = () => setTimeout(() => splash.classList.add('is-ready'), Math.max(0, 850 - (performance.now() - start)));
    window.addEventListener('load', finish, {once:true});
    splash.addEventListener('animationend', e => {if (e.animationName === 'splash-exit') splash.remove();});
    setTimeout(() => splash.remove(), 2300);
    window.addEventListener('pagehide', () => splash.remove(), {once:true});
})();
</script>
<a class="skip" href="#main">Skip to content</a>
<?php studio_header($s); }
function page_end(array $s): void {
    studio_footer($s);
    $wa = ltrim($s['whatsapp'] ?? '', '+');
    $message = $wa ? 'Hi '.$s['site_name'].', I would like to discuss a project.' : 'Take a look at '.$s['site_name'].' — graphic design, print and motion.';
    $publicOrigin = getenv('CBC_SITE_URL');
    if (!$wa && $publicOrigin) $message .= ' '.rtrim($publicOrigin,'/').'/';
    $label = $wa ? 'Chat with the studio on WhatsApp' : 'Share the studio on WhatsApp'; ?>
<a class="wa-float" href="https://wa.me/<?=h($wa)?>?text=<?=rawurlencode($message)?>" target="_blank" rel="noopener" aria-label="<?=h($label)?>"><?=icon('whatsapp')?><span><?=h($label)?></span></a>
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
    ?><img loading="lazy" decoding="async" src="<?=h($path)?>" alt="<?=h($alt)?>"<?php if($size): ?> width="<?=$size[0]?>" height="<?=$size[1]?>"<?php endif ?><?php if($size && $size[0]>480): ?> srcset="<?=h('/assets/previews/'.substr($path,8))?> 480w, <?=h($path)?> <?=$size[0]?>w" sizes="<?=h($sizes)?>"<?php endif ?>><?php
}
function missing_page(string $title): void { ?>
<section class="missing-page"><div class="wrap"><div><div class="eyebrow">404</div><h1><?=h($title)?></h1><p>Find a service, artwork or tool in the studio index.</p><form class="index-input" role="search" action="/search"><input required maxlength="100" type="search" name="q" aria-label="Search the studio" placeholder="What were you looking for?"><button>Search</button></form><div class="actions"><a class="text-link" href="/work">Browse projects</a><a class="text-link" href="/services">Browse services</a></div></div><img src="/assets/work/form-and-frequency.webp" alt="Studio poster editions"></div></section>
<?php }
function project_card(array $p): void { ?>
<a class="work-card" href="<?=entry_url($p,'projects')?>"><div class="work-image"><?php cover_image($p['image'],$p['title'].' project preview','(max-width:650px) 91vw, (max-width:900px) 45vw, 30vw'); ?></div><div class="work-caption"><div><span class="meta"><?=h($p['category'])?><?=studio_study($p)?' · Studio study':''?></span><h3><?=h($p['title'])?></h3></div><span class="open-icon"><?=icon('arrow-up-right')?></span></div></a>
<?php }
function practice_art(string $practice): string {
    $names=['Brand & design'=>'identity','Print & packaging'=>'print','Web experiences'=>'web','Commerce'=>'commerce','Social & content'=>'social','Motion & film'=>'motion','Digital growth'=>'growth'];
    return '/assets/art/' . ($names[$practice] ?? 'identity') . '.webp';
}

/** A linked artwork with its caption and destination kept together at every viewport. */
function artwork_link(string $image, string $title, string $label, string $href, string $sizes): void { ?>
<a class="artwork-link" href="<?=h($href)?>">
    <div class="artwork-window"><?php cover_image($image,'',$sizes); ?></div>
    <div class="artwork-label"><div><small><?=h($label)?></small><strong><?=h($title)?></strong></div><?=icon('arrow-up-right')?></div>
</a>
<?php }
