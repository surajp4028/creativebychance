<?php
require_once __DIR__ . '/../app/bootstrap.php';
dispatch_public_route();
require ROOT . '/app/layout.php';
require ROOT . '/app/screening.php';
require ROOT . '/app/exhibition.php';
start_session();
$s = settings();
$services = collection('services');
$practices = group_services($services);
$projects = collection('projects');
$creative = array_values(array_filter($projects,'creative_project'));
// Keep the studio's own identity together after the campaign and print work.
$studioIdentity = static fn($project) => in_array($project['image'], [
    '/assets/work/studio-identity.webp', '/assets/work/studio-presentation.webp'
], true);
$creative = array_merge(array_filter($creative, static fn($p) => !$studioIdentity($p)), array_filter($creative, $studioIdentity));
$heroArt = array_slice(array_filter($creative, static fn($p) => !empty($p['image'])), 0, 3);
$byTitle = array_column($services,null,'title');
$skills = require ROOT . '/app/studio-tools.php';
$quotes = collection('testimonials');
$clientQuotes = array_filter($quotes, fn($quote) => $quote['title'] !== SAMPLE_TESTIMONIAL_NAME);
$steps = collection('process');
$faqs = collection('faqs');
require ROOT . '/app/enquiry.php';
page_start($s,'Brand, digital & production agency'); ?>
<main id="main" class="agency">
<section class="cinema-hero" aria-labelledby="cinema-title">
<div class="wrap cinema-body">
<div class="cinema-copy">
<div class="light-stage" aria-hidden="true"><div class="light-tiles"><?php for ($tile=0;$tile<20;$tile++): ?><i></i><?php endfor ?></div><div class="light-pool"></div><div class="studio-seal"><span><img src="/assets/brand/mark.png" alt=""></span></div></div>
<h1 id="cinema-title">Graphic design.<br>For brands in print and on screen.</h1>
<p>Brand identities, campaigns and moving images from Creative by Chance.<br>One studio, from the first sketch to the final frame.</p>
<form class="hero-enquiry" method="post" action="/contact#contact"><?=csrf_input()?><input type="hidden" name="intent" value="prepare-brief"><input type="email" aria-label="Your email address" name="email" placeholder="Your email address" maxlength="254" autocomplete="email" required><button type="submit">Let’s talk <?=icon('arrow-right')?></button></form>
<div class="hero-jumps"><a class="hero-portfolio" href="<?=$creative?'#work':'/work'?>">Explore design work <?=icon('arrow-down')?></a><?php if ($quotes): ?><a href="#reviews">Reviews <?=icon('arrow-down')?></a><?php endif ?></div>
</div></div>
<?php if ($heroArt): ?><nav class="hero-contact-sheet wrap" aria-label="Featured projects">
<?php foreach ($heroArt as $piece) artwork_link($piece['image'],$piece['title'],$piece['category'],entry_url($piece,'projects'),'(max-width:680px) 75vw, 27vw'); ?>
</nav><?php endif ?></section>
<div class="brief-strip"><nav class="wrap" aria-label="Popular design services"><strong>Design services</strong><?php foreach(['Display ad banners'=>'Banners','Instagram feed posts'=>'Social posts','Carousel posts'=>'Carousels','Flex banners & hoardings'=>'Flex & hoardings','Reels & short-form edits'=>'Reel editing','Logo design'=>'Logos'] as $title=>$label): if(isset($byTitle[$title])): ?><a href="<?=entry_url($byTitle[$title],'services')?>"><?=h($label)?></a><?php endif;endforeach ?><a class="brief-tools" href="#tools">Studio toolkit <?=icon('arrow-down')?></a></nav></div>
<?php exhibition($creative,$s); ?>
<section class="film-exhibit" aria-label="Studio films"><figure class="hero-film-card"><div class="cinema-stage"><video id="hero-film" aria-label="Studio film preview" muted loop playsinline preload="none" poster="/assets/agency-hero.webp" data-src="/assets/films/identity-in-light.mp4"></video></div>
<figcaption class="film-console"><div><span class="film-signal" aria-hidden="true"></span><strong id="film-title">Identity in Light</strong></div><div class="film-choices" role="group" aria-label="Select a hero film">
<?php foreach ([['Identity in Light','identity-in-light','/assets/agency-hero.webp'],['Paper in Motion','paper-in-motion','/assets/films/paper-in-motion.webp'],['Printed Matter','printed-matter','/assets/films/printed-matter.webp']] as $i=>[$title,$slug,$poster]): ?><button type="button" data-title="<?=h($title)?>" data-film="/assets/films/<?=h($slug)?>.mp4" data-poster="<?=h($poster)?>" aria-pressed="<?=$i===0?'true':'false'?>"><?=h($title)?></button><?php endforeach ?>
</div><button id="film-toggle" type="button" aria-label="Play artwork animation">Play</button></figcaption></figure></section>
<?php if ($quotes) studio_marquee(array_values($clientQuotes ?: $quotes), $clientQuotes ? 'Client testimonials' : 'Sample testimonials'); ?>
<?php tool_library($byTitle); ?>
<?php if ($practices): ?><section id="services" class="practice-section"><div class="wrap"><div class="eyebrow"><?=icon('spark')?> Capabilities</div><div class="section-line"><h2>What we <em>do.</em></h2><a class="outline" href="/services">All services <span><?=count($services)?></span></a></div>
<div class="format-finder"><nav class="format-switch" aria-label="Service groups"><?php $list=$practices; if(isset($list['Social & content'])) $list=['Social & content'=>$list['Social & content']]+$list; foreach ($list as $label=>$group): ?><a href="<?=practice_url($label)?>" data-practice="<?=h($label)?>"><?=icon(practice_icon($label))?> <?=h($label)?><small><?=count($group)?></small></a><?php endforeach ?></nav>
<div class="format-panels"><?php foreach ($list as $label=>$group): ?><article class="format-panel" data-panel="<?=h($label)?>"><div class="format-art"><img loading="lazy" src="<?=practice_art($label)?>" alt=""><div><h3><?=h($label)?></h3><p><?=h(practice_summary($label))?></p></div></div><div class="format-links"><?php foreach (practice_picks($label,$group,count($group)) as $v): ?><a href="<?=entry_url($v,'services')?>"><?=h($v['title'])?></a><?php endforeach ?></div></article><?php endforeach ?></div></div></div></section><?php endif ?>
<?php campaign_planner($byTitle); ?><section class="print-feature"><div class="print-photo"><img loading="lazy" src="/assets/print-suite.webp" alt="Creative by Chance print concept with framed artwork, a foil-stamped booklet and stationery"></div>
<div class="print-copy"><div class="eyebrow"><?=icon('print')?> Print & production</div><h2>Beyond<br><em>the screen.</em></h2><p>Paper, scale and finish change how a design feels. We prepare identities for the physical places your customers encounter them.</p><ul class="spec-list"><li>Framed art & signage</li><li>Packaging & labels</li><li>Brochures & stationery</li></ul><a class="outline" href="<?=practice_url('Print & packaging')?>">Explore print services</a></div></section>
<section class="section wrap editions"><div class="eyebrow"><?=icon('pen')?> Studio editions</div><div class="section-line"><h2>Graphic <em>studies.</em></h2><a class="outline" href="/lab">Open design lab</a></div><div class="poster-wall"><?php foreach (['fold'=>'Fold Form','after'=>'After Image','flux'=>'In Motion'] as $slug=>$editionTitle): ?><a href="/lab?edition=<?=$slug?>"><div><img loading="lazy" src="/assets/art/poster-<?=$slug?>.webp" alt="<?=h($editionTitle)?> typographic poster"></div><h3><?=h($editionTitle)?></h3></a><?php endforeach ?></div></section>
<section class="screening-home section"><div class="wrap"><div class="eyebrow"><?=icon('motion')?> Film & motion</div><div class="section-line"><h2>The screening <em>room.</em></h2><a class="outline" href="/motion">All films</a></div><?php screening_grid(array_slice(studio_films(),1,3)); ?></div></section>
<section class="section wrap skills-home"><div class="eyebrow"><?=icon('pen')?> Studio practice</div><div class="section-line"><h2>The <em>toolkit.</em></h2><a href="/toolkit" class="outline">Skills & production notes</a></div><div class="tool-shelf"><?php foreach ($skills as $i=>[$skill,$tool,$body,$target,$art]): ?><details name="tool-detail" <?=$i===0?'open':''?>><summary><span><?=h($skill)?></span><b><?=h($tool)?></b><?=icon('chevron-down')?></summary><div><img src="/assets/art/<?=h($art)?>.webp" loading="lazy" alt=""><p><?=h($body)?></p></div></details><?php endforeach ?></div></section>
<?php $web = array_values(array_filter($projects,static fn($p)=>in_array($p['category'],['Web','Shopify'],true))); if ($web): ?><section class="web-stage section"><div class="wrap"><div class="eyebrow"><?=icon('web')?> Digital portfolio</div><div class="section-line"><h2>Sites in <em>focus.</em></h2><div class="deck-nav"><a class="outline" href="/work?collection=web">Website archive</a><button class="round" type="button" data-prev aria-label="Previous project">‹</button><button class="round" type="button" data-next aria-label="Next project">›</button></div></div>
<div class="project-deck" tabindex="0" aria-label="Featured website projects"><?php foreach (array_slice($web,0,6) as $p): ?><article class="deck-slide"><div class="browser-mock"><div class="browser-chrome"><i></i><i></i><i></i><span><?=h(parse_url($p['url'],PHP_URL_HOST))?></span></div><img loading="lazy" src="<?=h($p['image'])?>" alt="<?=h($p['title'])?> website"></div><div><span class="eyebrow"><?=h($p['category'])?></span><h3><?=h($p['title'])?></h3><p><?=h($p['description'])?></p><a class="outline" href="<?=entry_url($p,'projects')?>">View project</a></div></article><?php endforeach ?></div></div></section><?php endif ?>
<section id="studio" class="studio"><div class="wrap studio-inner"><div class="eyebrow"><?=icon('spark')?> Agency approach</div><div><h2>One identity.<br><em>Every medium.</em></h2><p>Our work connects the identity on a business card with the experience of a website and the rhythm of a campaign. The details change with the medium. The brand stays recognisable.</p><a class="outline" href="/studio">Inside the agency</a></div></div></section>
<?php if ($steps): ?><section id="process" class="section wrap"><div class="eyebrow"><?=icon('pen')?> Our process</div><h2>From brief <em>to launch.</em></h2><div class="process-grid"><?php foreach ($steps as $i=>$step): ?><article><span class="step-num"><?=str_pad((string)($i+1),2,'0',STR_PAD_LEFT)?></span><h3><?=h($step['title'])?></h3><p><?=h($step['description'])?></p></article><?php endforeach ?></div></section><?php endif ?>
<?php milestone_section(); studio_marquee(studio_notes()); ?>
<?php if ($faqs): ?><section class="faq-section"><div class="wrap split"><div><div class="eyebrow"><?=icon('chat')?> Project planning</div><h2>Common <em>questions.</em></h2></div><div class="service-list"><?php foreach ($faqs as $q): ?><details><summary><?=h($q['title'])?><span class="plus" aria-hidden="true"></span></summary><p><?=h($q['description'])?></p></details><?php endforeach ?></div></div></section><?php endif ?>
<?php require ROOT . '/app/brief.php'; ?></main>
<?php page_end($s); ?>
