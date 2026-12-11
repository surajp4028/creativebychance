<?php
require_once __DIR__.'/../app/bootstrap.php';
require ROOT.'/app/layout.php';
require ROOT.'/app/studio-index.php';
$q = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']),0,100) : '';
$scopes = ['All','Services','Projects','Tools'];
$scope = in_array($_GET['scope'] ?? '',$scopes,true) ? $_GET['scope'] : 'All';
if (($_GET['fragment'] ?? '')==='results') {
    header('X-Robots-Tag: noindex');
    studio_index_panel($q,$scope);
    exit;
}
$s=settings();
page_start($s,'Search the studio','Find graphic design services, published projects and production tools.'); ?>
<main id="main" class="studio-index"><div class="wrap"><div class="eyebrow"><?=icon('grid')?> Studio index</div><h1>Find it in <em>the studio.</em></h1>
<form class="index-form" action="/search" method="get" role="search"><div class="index-input"><?=icon('search')?><input type="search" aria-label="Search the studio" id="index-query" name="q" maxlength="100" value="<?=h($q)?>" placeholder="Search services, projects or tools"><button type="submit">Search</button></div>
<fieldset><legend>Search within</legend><?php foreach ($scopes as $option): ?><label><input type="radio" name="scope" value="<?=$option?>" <?=$option===$scope?'checked':''?>><span><?=$option?></span></label><?php endforeach ?></fieldset></form>
<div id="index-results"><?php studio_index_panel($q,$scope); ?></div></div></main><?php page_end($s); ?>
