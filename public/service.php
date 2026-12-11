<?php
require_once __DIR__ . '/../app/bootstrap.php';
require ROOT . '/app/layout.php';
$s=settings();
$item=isset($routeEntry) ? $routeEntry : query("SELECT * FROM entries WHERE kind='services' AND id=? AND published=1",[(int)($_GET['id'] ?? 0)])->fetch();
if (!$item) http_response_code(404);
page_start($s,$item['title'] ?? 'Service unavailable',$item['description'] ?? ''); ?>
<main id="main"><?php if (!$item): ?><?php missing_page('Service unavailable'); ?><?php else: ?>
<section class="inside-intro service-hero"><div class="wrap"><div><a class="crumb" href="<?=practice_url($item['category'])?>"><?=h($item['category'])?></a><h1><?=h($item['title'])?></h1><p><?=nl2br(h($item['description']))?></p><a class="button primary" href="/contact?service=<?=rawurlencode($item['slug'])?>">Discuss this service</a></div><img src="<?=practice_art($item['category'])?>" alt="" fetchpriority="high"></div></section>
<section class="section wrap service-brief"><div><div class="eyebrow"><?=icon('grid')?> Project scope</div><h2>What’s <em>included.</em></h2></div><div class="deliverables"><?php foreach (array_filter(explode("\n",(string)($item['deliverables'] ?? ''))) as $line): ?><div><?=icon('spark')?> <?=h($line)?></div><?php endforeach ?><p>We confirm the scope, formats and handover with you before production begins.</p></div></section>
<?php $guide = production_guides()[$item['category']] ?? null; if ($guide): ?><section class="production-band"><div class="wrap production-guide"><div><div class="eyebrow"><?=icon('pen')?> Production notes</div><h2>Planning <em>your brief.</em></h2><p><?=h($item['title'])?> · <?=h($item['category'])?></p></div><?php guide_accordion(array_combine(['What to share at kickoff','What to review before approval','What to agree at handover'],$guide),'service-production'); ?></div></section><?php endif ?>
<?php $related=query("SELECT * FROM entries WHERE kind='services' AND category=? AND published=1 AND id<>? ORDER BY position,id LIMIT 3",[$item['category'],$item['id']])->fetchAll(); if ($related): ?><section class="related-section"><div class="wrap"><h2>Related <em>services.</em></h2><div class="related-grid"><?php foreach ($related as $v): ?><a href="<?=entry_url($v,'services')?>"><h3><?=h($v['title'])?></h3><p><?=h($v['description'])?></p></a><?php endforeach ?></div></div></section><?php endif; endif ?></main><?php page_end($s); ?>
