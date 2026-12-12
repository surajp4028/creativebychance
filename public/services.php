<?php
require_once __DIR__ . '/../app/bootstrap.php';
require ROOT . '/app/layout.php';
$s = settings();
$practices = studio_practices();
$selected = $_GET['practice'] ?? '';
if (!is_string($selected) || !isset($practices[$selected])) $selected = '';
$search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '';
$matches = [];
$count = 0;
foreach ($practices as $label => $services) {
    if ($selected && $selected !== $label) continue;
    foreach (practice_picks($label, $services, count($services)) as $service) {
        $text = implode(' ', [$label, $service['title'], $service['description'], $service['deliverables']]);
        if ($search !== '' && mb_stripos($text, $search) === false) continue;
        $matches[$label][] = $service;
        $count++;
    }
}
page_start($s, $selected ?: 'Creative services'); ?>
<main id="main"><section class="inside-intro catalogue-intro"><div class="wrap"><div>
<div class="eyebrow"><?=icon('spark')?> Service directory</div><h1><?=$selected ? h($selected) : 'Creative <em>services.</em>'?></h1>
<p><?=h($selected ? practice_summary($selected) : 'Find the exact piece you need, from a single festival post or printed menu to a complete launch campaign. Open a service to see the scope and handover files.')?></p>
</div><div class="catalogue-search"><form action="/services" method="get" class="service-lookup" role="search">
<?php if ($selected): ?><input type="hidden" name="practice" value="<?=h($selected)?>"><?php endif ?>
<input aria-label="Search design services" type="search" name="q" maxlength="100" placeholder="Search banners, social posts, print…" value="<?=h($search)?>"><button type="submit">Search</button></form>
<nav aria-label="Common service searches" class="service-examples"><?php foreach (['Banner design'=>'banner','Carousel posts'=>'carousel','Reel editing'=>'reel','Wall graphics'=>'wall','Packaging'=>'packaging'] as $name=>$term): ?><a href="/services?q=<?=rawurlencode($term)?>"><?=h($name)?></a><?php endforeach ?></nav></div></div></section>
<section class="section wrap service-directory"><nav aria-label="Practice areas" class="directory-nav"><h2>Practices</h2><a href="/services" <?=!$selected?'aria-current="page"':''?>>All services</a><?php foreach ($practices as $label=>$group): ?><a href="<?=practice_url($label)?>" <?=$selected===$label?'aria-current="page"':''?>><?=h($label)?><small><?=count($group)?></small></a><?php endforeach ?></nav>
<div><?php if ($search !== ''): ?><p class="lookup-count"><?=$count?> <?=$count===1?'service':'services'?> for “<?=h($search)?>” · <a class="text-link" href="<?=$selected ? practice_url($selected) : '/services'?>">Clear search</a></p><?php endif ?>
<?php foreach ($matches as $label=>$group): ?><section class="directory-group"><div class="directory-art"><img loading="lazy" src="<?=practice_art($label)?>" alt=""></div><h2 class="eyebrow"><?=icon(practice_icon($label))?> <?=h($label)?></h2>
<?php foreach ($group as $item): ?><a class="service-entry" href="<?=entry_url($item,'services')?>"><div><h3><?=h($item['title'])?></h3><p><?=h($item['description'])?></p></div><span><?=icon('enlarge')?></span></a><?php endforeach ?></section><?php endforeach ?>
<?php if (!$matches): ?><p>Try a shorter term or browse a practice from the directory.</p><?php endif ?></div></section></main><?php page_end($s); ?>
