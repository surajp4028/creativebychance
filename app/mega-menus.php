<?php
function service_menu(array $groups): void {
    $count=array_sum(array_map('count',$groups));
?>
<div class="menu-heading"><div><span class="nav-label">Capabilities</span><h2>Services</h2></div><a href="/services">View all <?=$count?> <span aria-hidden="true"><?=icon('arrow-up-right')?></span></a></div>
<div class="practice-browser"><div class="practice-rail"><?php $n=0;foreach($groups as $group=>$items): ?><button type="button" data-menu-practice aria-controls="practice-menu-<?=$n?>" aria-pressed="<?=$n===0?'true':'false'?>"><?=icon(practice_icon($group))?><span><?=h($group)?></span><small><?=count($items)?></small><i aria-hidden="true"></i></button><?php $n++;endforeach ?></div>
<?php $n=0;foreach($groups as $group=>$items): ?><section class="practice-preview" id="practice-menu-<?=$n?>" <?=$n?'hidden':''?>><button class="practice-back" type="button"><?=icon('arrow-left')?> All practices</button><div class="practice-preview-head"><div><h3><?=h($group)?></h3><p><?=h(practice_summary($group))?></p></div><img loading="lazy" src="<?=practice_art($group)?>" alt=""></div><div class="menu-service-list"><?php foreach(practice_picks($group,$items,count($items)) as $item): ?><a href="<?=entry_url($item,'services')?>"><?=h($item['title'])?></a><?php endforeach ?></div><a class="menu-all" href="<?=practice_url($group)?>">Explore this practice <span aria-hidden="true"><?=icon('arrow-up-right')?></span></a></section><?php $n++;endforeach ?></div>
<?php }
function editorial_menu(bool $work): void {
    $groups=$work?[
        'Graphic portfolio'=>[['All creative work','Brand identity and studio editions','/work'],['Print & frames','Paper, packaging and wall graphics','/work?category=Print'],['Social creatives','Portrait layouts and campaign studies','/work?category=Social']],
        'Screen portfolio'=>[['Films & motion','Watch the studio screening room','/motion'],['Websites & stores','Explore the digital collection','/work?collection=web']]
    ]:[
        'The studio'=>[['About the agency','Disciplines, approach and process','/studio'],['Skills & tools','Design, editing and development','/toolkit'],['Project milestones','From direction to final files','/studio#milestones']],
        'Work with us'=>[['Project enquiries','Tell us what you need made','/contact'],['Poster workshop','Make and export a poster','/lab']]
    ]; ?>
<div class="editorial-browser"><a class="menu-cover" href="<?=$work?'/work':'/lab'?>"><img src="<?=$work?'/assets/print-suite.webp':'/assets/work/form-and-frequency.webp'?>" loading="lazy" alt=""><div><span class="nav-label"><?=$work?'Selected work':'Interactive studio'?></span><strong><?=$work?'The graphic portfolio':'The poster lab'?> <?=icon('arrow-up-right')?></strong></div></a>
<?php foreach($groups as $heading=>$links): ?><section><h2><?=h($heading)?></h2><?php foreach ($links as [$title,$desc,$url]): ?><a href="<?=h($url)?>"><strong><?=h($title)?></strong><small><?=h($desc)?></small></a><?php endforeach ?></section><?php endforeach ?></div>
<?php }
