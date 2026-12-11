<?php
function studio_films(): array {
    $films=[
        ['title'=>'Identity in Light','category'=>'Identity film','description'=>'A ten-second camera study of the studio mark in a violet-lit installation.','video'=>'/assets/films/identity-in-light.mp4','image'=>'/assets/agency-hero.webp'],
        ['title'=>'Paper in Motion','category'=>'Editorial animation','description'=>'Three studio poster editions in a continuous moving composition.','video'=>'/assets/films/paper-in-motion.mp4','image'=>'/assets/films/paper-in-motion.webp'],
    ];
    foreach (collection('projects') as $p) if ($p['video']) $films[]=$p;
    $films[]=['title'=>'Agency showreel','category'=>'Portfolio film','description'=>'A sequence of studio identity, print, web and motion work.','video'=>'/assets/studio-reel.mp4','image'=>'/assets/agency-hero.webp'];
    return $films;
}
function screening_grid(array $films): void { ?>
<div class="screen-grid"><?php foreach ($films as $film): ?><article class="screen-card"><video controls playsinline preload="none" poster="<?=h($film['image'])?>" aria-label="<?=h($film['title'])?>" src="<?=h($film['video'])?>"><?php if ($film['video']==='/assets/studio-reel.mp4'): ?><track kind="captions" src="/assets/reel.vtt" srclang="en" label="English"><?php endif ?></video><div class="screen-info"><span class="meta"><?=h($film['category'])?></span><h3><?=h($film['title'])?></h3><p><?=h($film['description'])?></p></div></article><?php endforeach ?></div>
<?php }
