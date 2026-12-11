<?php
function studio_index_results(string $phrase, string $scope): array {
    $entries = [];
    foreach (['services'=>'Services','projects'=>'Projects'] as $kind=>$label) {
        if ($scope !== 'All' && $scope !== $label) continue;
        foreach (collection($kind) as $row) {
            $entries[] = ['title'=>$row['title'],'category'=>$row['category'],'group'=>$label,
                'description'=>$row['description'],'href'=>entry_url($row,$kind),
                'image'=>$kind==='projects' ? $row['image'] : practice_art($row['category'])];
        }
    }
    if ($scope==='Tools' || $scope==='All') {
        foreach (require ROOT.'/app/tool-library.php' as $category=>$tools) {
            foreach ($tools as [$mark,$title,$body]) {
                $entries[] = ['title'=>$title,'category'=>$category,'group'=>'Tools','description'=>$body,
                    'href'=>'/toolkit#tool-'.slug_text($title),'image'=>''];
            }
        }
    }
    $words = preg_split('/\s+/u', mb_strtolower(trim($phrase)), -1, PREG_SPLIT_NO_EMPTY);
    $matches = [];
    foreach ($entries as $entry) {
        $title=mb_strtolower($entry['title']);
        $category=mb_strtolower($entry['category']);
        $text=$title.' '.$category.' '.mb_strtolower($entry['description']);
        $score=0;
        foreach ($words as $word) {
            if (!str_contains($text,$word)) continue 2;
            $score += str_contains($title,$word) ? 4 : (str_contains($category,$word) ? 2 : 1);
        }
        $entry['score']=$score + ($title===mb_strtolower($phrase) ? 10 : 0);
        $matches[]=$entry;
    }
    if ($words) usort($matches,static fn($a,$b)=>$b['score']<=>$a['score']);
    return $matches;
}
function studio_index_panel(string $phrase,string $scope): void {
    if ($phrase==='' && $scope==='All'): ?>
<div class="index-editions"><?php foreach ([
    ['/work','/assets/work/form-and-frequency.webp','Graphic portfolio','Identities & studio editions'],
    ['/services?practice=Print%20%26%20packaging','/assets/print-suite.webp','Print & packaging','Frames, signage & paper'],
    ['/motion','/assets/agency-hero.webp','Screening room','Films & moving type']
] as [$url,$art,$title,$subtitle]): ?><a href="<?=h($url)?>"><img src="<?=h($art)?>" alt=""><div><small><?=h($subtitle)?></small><h2><?=h($title)?></h2></div></a><?php endforeach ?></div>
<?php return; endif;
    $matches=studio_index_results($phrase,$scope); ?>
<p class="index-count" role="status"><?=count($matches)?> <?=count($matches)===1?'result':'results'?><?=$phrase!==''?' for “'.h($phrase).'”':''?></p>
<?php if (!$matches): ?><p>Try a format such as <a href="/search?q=poster">poster</a>, a platform such as <a href="/search?q=Shopify">Shopify</a>, or a project name.</p><?php endif ?>
<div class="index-results"><?php foreach($matches as $r): ?><a href="<?=h($r['href'])?>"><?php if($r['image']): ?><?php cover_image($r['image'],'','74px'); ?><?php else: ?><span class="index-symbol" aria-hidden="true"><?=icon('pen')?></span><?php endif ?><div><small><?=h($r['group'].' / '.$r['category'])?></small><strong><?=h($r['title'])?></strong></div><span aria-hidden="true"><?=icon('arrow-up-right')?></span></a><?php endforeach ?></div>
<?php }
