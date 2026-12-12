<?php
require_once __DIR__ . '/mega-menus.php';
function studio_practices(): array {
    static $practices;
    if ($practices === null) {
        $all = group_services(collection('services'));
        $order = ['Brand & design','Print & packaging','Social & content','Motion & film','Web experiences','Commerce','Digital growth'];
        $practices = array_replace(array_intersect_key(array_flip($order), $all), $all);
    }
    return $practices;
}
function practice_picks(string $group,array $services,int $limit): array {
    $priority=[
        'Social & content'=>['Instagram feed posts','Carousel posts','Festival & occasion creatives','Instagram Stories & highlights'],
        'Print & packaging'=>['Flex banners & hoardings','Flyers & leaflets','Frame & wall graphics','Packaging & labels'],
        'Brand & design'=>['Logo design','Campaign key visuals','Product retouching','Icons & vector illustrations'],
        'Motion & film'=>['Reels & short-form edits','Animated social posts','Logo animation','Reel covers & captions'],
        'Digital growth'=>['Display ad banners','Meta ad creatives','Responsive display ad assets','Social media marketing'],
        'Commerce'=>['Shopify development','E-commerce banners','Marketplace listing graphics'],
        'Web experiences'=>['Website design','WordPress development','Custom PHP websites'],
    ];
    $byTitle=array_column($services,null,'title'); $byId=[];
    foreach ($priority[$group] ?? [] as $title) if (isset($byTitle[$title])) $byId[$byTitle[$title]['id']]=$byTitle[$title];
    foreach ($services as $service) $byId[$service['id']]=$service;
    return array_slice(array_values($byId),0,$limit);
}
function creative_project(array $p): bool { return !in_array(strtolower(trim($p['category'])),['web','shopify','website','web design','web development'],true); }
function studio_brand(array $s,string $key,bool $switchOnScroll=false): void { ?>
<a class="brand" href="/" aria-label="<?=h($s['site_name'])?> home"><?php if ($switchOnScroll && !empty($s['logo_light'])): ?><img class="brand-on-paper" src="<?=h($s['logo_light'])?>" alt=""><?php endif ?><?php if ($s[$key]): ?><img class="brand-on-stage" src="<?=h($s[$key])?>" alt="<?=h($s['site_name'])?>"><?php else: ?><span class="brand-on-stage"><?=h($s['site_name'])?></span><?php endif ?></a>
<?php }
function studio_header(array $s): void {
    $groups=studio_practices();
    $phone = trim($s['phone'] ?? '') ?: trim($s['whatsapp'] ?? '');
    $dial = preg_replace('/[^0-9+]/','',$phone);
    if (preg_match('/^\+?91(\d{5})(\d{5})$/',$dial,$parts)) {
        $dial = '+91'.$parts[1].$parts[2];
        $phone = '+91 '.$parts[1].' '.$parts[2];
    }
    $whatsapp = preg_replace('/\D/','',$s['whatsapp'] ?? '');
?>
<div class="studio-topline"><div class="topline-inner"><nav aria-label="Studio channels">
<?php if ($whatsapp): ?><a href="https://wa.me/<?=h($whatsapp)?>" aria-label="WhatsApp the studio"><?=icon('whatsapp')?></a><?php endif ?>
<?php if ($s['email']): ?><a href="mailto:<?=h($s['email'])?>" aria-label="Email the studio"><?=icon('mail')?></a><?php endif ?>
<a href="/motion" aria-label="Studio films"><?=icon('play')?></a></nav>
<?php if ($dial): ?><a class="studio-number" href="tel:<?=h($dial)?>">Speak to the studio <strong><?=h($phone)?></strong></a><?php else: ?><a class="studio-number" href="/contact">Speak to the studio <?=icon('arrow-up-right')?></a><?php endif ?></div></div>
<header class="studio-mast"><div class="reading-progress" aria-hidden="true"></div><div class="nav-dock"><span class="nav-glider" aria-hidden="true"></span>
<?php studio_brand($s,'logo_dark',true); ?>
<div class="drawer-shade" hidden></div><nav class="dock-navigation" id="studio-nav" aria-label="Main navigation">
<div class="drawer-head"><?php studio_brand($s,'logo_dark'); ?><button class="drawer-close" type="button" aria-label="Close navigation"><i aria-hidden="true"></i></button></div>
<a class="dock-direct nav-home" href="/">Home</a>
<?php foreach (['work'=>'Work','services'=>'Services','studio'=>'Studio'] as $key=>$label): ?>
<div class="dock-item"><button type="button" class="dock-trigger" aria-expanded="false" aria-controls="mega-<?=$key?>"><span class="trigger-name"><?=$label?><small><?=h(['work'=>'Identity, print & digital portfolio','services'=>'Browse by design discipline','studio'=>'People, process & production tools'][$key])?></small></span><i class="nav-chevron" aria-hidden="true"></i></button>
<div id="mega-<?=$key?>" class="mega-panel mega-<?=$key?>" hidden>
<?php if ($key==='services') service_menu($groups); else editorial_menu($key==='work'); ?>
</div></div><?php endforeach ?><a class="dock-direct" href="/motion">Motion</a><a class="studio-search-link" href="/search" aria-label="Search the studio"><?=icon('search')?><span>Search the studio</span></a><div class="drawer-foot"><div class="drawer-shortcuts"><a href="/services?q=banner">Banners</a><a href="/services?q=carousel">Carousels</a><a href="/services?q=reel">Reels</a><a href="/toolkit">Tools</a></div><a class="drawer-film" href="/motion"><img loading="lazy" src="/assets/agency-hero.webp" alt=""><span>Studio screening room <?=icon('arrow-up-right')?></span></a><div class="drawer-editions"><a href="/work?category=Print"><img loading="lazy" src="/assets/films/printed-matter.webp" alt=""><span>Print portfolio</span></a><a href="/work?category=Social"><img loading="lazy" src="/assets/films/after-image.webp" alt=""><span>Social creatives</span></a></div><a class="drawer-brief" href="/contact">Send a project brief <span aria-hidden="true"><?=icon('arrow-up-right')?></span></a></div></nav>
<a class="dock-contact" href="/contact">Let’s talk</a><button type="button" class="dock-menu" aria-controls="studio-nav" aria-expanded="false" aria-label="Open menu"><span class="hamburger-lines" aria-hidden="true"></span></button></div><noscript><nav class="plain-nav" aria-label="Site directory"><a href="/work">Work</a><a href="/services">Services</a><a href="/studio">Studio</a><a href="/motion">Motion</a><a href="/search">Search</a></nav></noscript></header>
<?php }
function studio_footer(array $s): void {
    $groups = studio_practices();
    $featured = [];
    $creative = array_filter(collection('projects'), 'creative_project');
    foreach (['Print','Social','Design'] as $category) {
        foreach ($creative as $project) {
            if ($project['category'] === $category && $project['image']) {
                $featured[] = $project;
                break;
            }
        }
    }
    ?>
<footer id="footer" class="press-footer"><div class="wrap"><div class="footer-lead"><div><span class="nav-label"><?=h($s['site_name'])?></span><h2>Let’s make<br><em>something move.</em></h2><a class="dock-contact" href="/contact">Send a brief</a></div><a class="footer-film" href="/motion"><img loading="lazy" src="/assets/films/paper-in-motion.webp" alt="Three art posters from the studio motion collection"><span><?=icon('play')?> Explore the screening room</span></a></div>
<div class="footer-title"><h3>Service directory</h3><a href="/services">All services</a></div>
<div class="footer-index"><?php foreach ($groups as $group=>$items): ?><nav aria-label="<?=h($group)?> services"><h4><a href="<?=practice_url($group)?>"><?=h($group)?></a></h4><?php foreach (practice_picks($group,$items,4) as $item): ?><a href="<?=entry_url($item,'services')?>"><?=h($item['title'])?></a><?php endforeach ?></nav><?php endforeach ?>
<nav aria-label="Studio directory"><h4>Explore the studio</h4><a href="/work">Graphic portfolio</a><a href="/search">Search the studio</a><a href="/motion">Films & motion</a><a href="/toolkit">Skills & tools</a><a href="/lab">Design lab</a><a href="/studio">About the agency</a></nav></div>
<?php if ($featured): ?><div class="footer-portfolio"><div class="footer-title"><h3>From the portfolio</h3><a href="/work">All creative work</a></div>
<div class="footer-projects"><?php foreach ($featured as $p): ?><a href="<?=entry_url($p,'projects')?>"><img loading="lazy" src="<?=h($p['image'])?>" alt=""><div><small><?=h($p['category'])?></small><strong><?=h($p['title'])?></strong></div></a><?php endforeach ?></div></div><?php endif ?>
<div class="footer-signature"><?php studio_brand($s,'logo_dark'); ?><div><?php if ($s['email']): ?><a href="mailto:<?=h($s['email'])?>"><?=h($s['email'])?></a><?php endif ?><?php if ($s['phone']): ?><a href="tel:<?=h(preg_replace('/[^0-9+]/','',$s['phone']))?>"><?=h($s['phone'])?></a><?php endif ?><?php if ($s['behance']): ?><a href="<?=h($s['behance'])?>" target="_blank" rel="noopener">Behance portfolio</a><?php endif ?><a href="/contact">Contact the studio</a></div></div><div class="footer-legal"><span>© <?=date('Y')?> <?=h($s['site_name'])?></span><a href="#main">Back to top</a></div></div></footer>
<?php }
