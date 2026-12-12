<?php
function wall_category(array $project): string {
    $category = mb_strtolower(trim($project['category']));
    if (preg_match('/\b(banners?|mastheads?|display ads?)\b/u', $category)) return 'Banners';
    if (preg_match('/\b(social|instagram|carousels?|stories|posts?)\b/u', $category)) return 'Social posts';
    if (preg_match('/\b(print|posters?|packaging|brochures?|flyers?|signage|frames?)\b/u', $category)) return 'Print';
    if ($project['image']==='/assets/work/studio-identity.webp' || preg_match('/\b(identity|branding|logos?)\b/u',$category)) return 'Brand identity';
    return $project['category'] ?: 'Graphic design';
}
function exhibition(array $projects, array $settings): void {
    if (!$projects) return;
    $items = [];
    foreach ($projects as $p) {
        $group = wall_category($p);
        $brief = '/contact?project='.rawurlencode($p['slug']).'#contact';
        $credit = studio_study($p) ? 'Studio study' : '';
        if (str_starts_with($p['image'], '/assets/work/portfolio/')) $credit = 'Portfolio selection';
        if ($p['image']==='/assets/work/studio-identity.webp') {
            $items[] = ['group'=>'Brand identity','title'=>'Creative by Chance wordmark','image'=>'/assets/brand/logo-purple.png','href'=>entry_url($p,'projects'),'brief'=>$brief,'credit'=>'Supplied brand artwork','logo'=>true];
        }
        if ($p['image'] === '/assets/work/studio-identity.webp') $credit = 'Studio visualisation';
        if ($p['image'] === '/assets/work/studio-presentation.webp') $credit = 'Supplied presentation';
        $items[] = [
            'group'=>$group, 'title'=>$p['title'], 'image'=>$p['image'], 'href'=>entry_url($p,'projects'),
            'credit'=>$credit, 'brief'=>$brief, 'logo'=>false, 'source'=>behance_gallery($p['url'] ?? '') ? $p['url'] : ''
        ];
    }
    $counts=array_count_values(array_column($items,'group'));
    $groups=array_unique(array_merge(['Banners','Social posts','Print','Brand identity'],array_keys($counts)));
    $selected=is_string($_GET['wall'] ?? null) ? $_GET['wall'] : 'All';
    if (!isset($counts[$selected])) $selected='All';
    ?>
<section id="work" class="section wrap wall-gallery" aria-labelledby="wall-title">
<div class="eyebrow"><?=icon('grid')?> Graphic portfolio</div>
<div class="section-line"><h2 id="wall-title">The design <em>wall.</em></h2><div class="wall-destinations"><?php if ($settings['behance']): ?><a class="text-link" href="<?=h($settings['behance'])?>" target="_blank" rel="noopener">Behance <?=icon('arrow-up-right')?></a><?php endif ?><a class="outline" href="/work">Project archive</a></div></div>
<nav class="wall-filters" aria-label="Filter artwork by category">
<?php foreach(array_merge(['All'],$groups) as $group): if($group!=='All' && !isset($counts[$group])) continue; ?><a href="<?=$group==='All'?'/':'/?wall='.rawurlencode($group)?>#work" data-wall-filter="<?=h($group)?>" <?=$group===$selected?'aria-current="true"':''?>><?=h($group)?><small><?=$group==='All'?count($items):$counts[$group]?></small></a><?php endforeach ?>
</nav>
<div class="wall-track<?=($selected==='All'?count($items):$counts[$selected])===1?' single-piece':''?>" tabindex="0" role="region" aria-label="Artwork gallery. Scroll horizontally for more artwork.">
<?php foreach ($items as $item): ?><article class="wall-piece" data-wall-category="<?=h($item['group'])?>" <?=$selected!=='All' && $selected!==$item['group']?'hidden':''?>>
<a class="wall-art <?=$item['logo']?'wall-logo':''?>" href="<?=h($item['href'])?>" aria-label="View <?=h($item['title'])?>"<?php if ($item['image']): ?> data-preview-src="<?=h($item['image'])?>" data-brief="<?=h($item['brief'])?>"<?php endif ?>>
<?php if ($item['image']): cover_image($item['image'],$item['title'],'(max-width:700px) 85vw, 48vw'); ?><span class="wall-preview-tag" hidden><?=icon('enlarge')?> Quick view</span><?php else: ?><span><?=h($item['title'])?></span><?php endif ?></a>
<div class="wall-caption"><div><small><?=h($item['group'])?><?php if ($item['credit']): ?> · <?=h($item['credit'])?><?php endif ?></small><h3><a href="<?=h($item['href'])?>"><?=h($item['title'])?></a></h3><?php if (!empty($item['source'])): ?><a class="wall-source" href="<?=h($item['source'])?>" target="_blank" rel="noopener noreferrer">View on Behance <?=icon('arrow-up-right')?></a><?php endif ?></div><a class="wall-open" href="<?=h($item['href'])?>" aria-label="Open <?=h($item['title'])?>"><?=icon('arrow-up-right')?></a></div></article><?php endforeach ?>
</div><div class="wall-controls" hidden><span class="wall-position" aria-live="polite"></span><div><button type="button" data-wall-prev aria-label="Previous artwork"><?=icon('arrow-left')?></button><button type="button" data-wall-next aria-label="Next artwork"><?=icon('arrow-right')?></button></div></div>
<dialog class="wall-viewer" aria-labelledby="wall-view-title">
<div class="wall-view-head"><span class="wall-view-category"></span><button type="button" data-view-close autofocus>Close</button></div>
<div class="wall-view-stage"><img alt=""><p hidden>Artwork preview unavailable.</p></div>
<div class="wall-view-info"><div class="wall-view-details" aria-live="polite"><small class="wall-view-count"></small><h3 id="wall-view-title"></h3></div>
<div class="wall-view-nav"><button type="button" data-view-step="-1" aria-label="Previous preview"><?=icon('arrow-left')?></button><button type="button" data-view-step="1" aria-label="Next preview"><?=icon('arrow-right')?></button></div></div>
<div class="wall-view-links"><a data-view-project>View project <?=icon('arrow-up-right')?></a><a data-view-brief>Use in my brief <?=icon('arrow-right')?></a></div>
</dialog>
</section>
<?php }
