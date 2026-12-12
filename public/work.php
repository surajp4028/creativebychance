<?php
require_once __DIR__ . '/../app/bootstrap.php';
require ROOT . '/app/layout.php';
$s = settings();
$all = collection('projects');
$allCategories = array_unique(array_column($all, 'category'));
$category = $_GET['category'] ?? '';
if (!in_array($category,$allCategories,true)) $category='';
$collection = is_string($_GET['collection'] ?? null) ? $_GET['collection'] : 'creative';
if (!in_array($collection,['creative','web','all'],true)) $collection='creative';
if ($category !== '') $collection = creative_project(['category'=>$category]) ? 'creative' : 'web';
$search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']),0,100) : '';
if ($search !== '' && !isset($_GET['collection']) && !$category) $collection='all';
$all = array_values(array_filter($all,static fn($p)=>$collection==='all' || creative_project($p)===($collection==='creative')));
$categories = array_unique(array_column($all, 'category'));
$matches = array_values(array_filter($all, static function (array $project) use ($category, $search): bool {
    return ($category === '' || $project['category'] === $category)
        && ($search === '' || mb_stripos($project['title'] . ' ' . $project['description'], $search) !== false);
}));
$featured = null;
foreach ($matches as $project) {
    if ($project['image']) { $featured=$project; break; }
}
$pages = max(1, (int)ceil(count($matches) / 12));
$page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
function archive_url(string $collection, string $category, string $search, int $page = 1): string {
    $args = array_filter(['collection'=>$collection,'category'=>$category, 'q'=>$search, 'page'=>$page > 1 ? $page : ''], static fn($v) => $v !== '');
    return '/work' . ($args ? '?' . http_build_query($args) : '');
}
page_start($s,'Project archive'); ?>
<main id="main"><section class="inside-intro archive-hero"><div class="wrap"><div><div class="eyebrow"><?=icon('grid')?> Portfolio</div><h1>Project <em>archive.</em></h1><p>Brand identities, studio editions and digital experiences. Explore the work by discipline.</p></div><?php if ($featured) artwork_link($featured['image'],$featured['title'],$featured['category'],entry_url($featured,'projects'),'(max-width:760px) 84vw, 40vw'); ?></div></section><section class="section wrap archive">
<nav class="collection-tabs" aria-label="Portfolio collections"><?php foreach (['creative'=>'Graphic, print & social','web'=>'Websites & stores','all'=>'All projects'] as $key=>$name): ?><a href="/work?collection=<?=$key?>" <?=$key===$collection?'aria-current="page"':''?>><?=h($name)?></a><?php endforeach ?></nav><div class="archive-tools"><nav aria-label="Project categories" class="filters">
<?php foreach (['',...$categories] as $item): ?><a href="<?=h(archive_url($collection,$item,$search))?>" <?=$category===$item?'aria-current="page"':''?>><?=h($item ?: 'All categories')?></a><?php endforeach ?></nav>
<form class="archive-search" method="get"><input type="hidden" name="collection" value="<?=h($collection)?>"><?php if ($category): ?><input type="hidden" name="category" value="<?=h($category)?>"><?php endif ?><input type="search" name="q" maxlength="100" value="<?=h($search)?>" aria-label="Search projects" placeholder="Search projects"><button>Search</button></form></div>
<?php if ($matches): ?><div class="archive-status"><span><?=count($matches)?> <?=count($matches)===1?'project':'projects'?></span>
<?php if ($category || $search!==''): ?><a href="<?=h(archive_url($collection,'',''))?>">Clear filters <?=icon('arrow-right')?></a><?php endif ?></div><?php endif ?>
<div class="work-grid"><?php foreach (array_slice($matches, ($page-1)*12, 12) as $project) project_card($project); ?></div>
<?php if (!$matches): ?><p>No projects found. <a class="text-link" href="/work?collection=all">See all work</a></p><?php endif ?>
<?php if ($pages>1): ?><nav class="pagination" aria-label="Project archive pages"><?php if ($page>1): ?><a class="outline" href="<?=h(archive_url($collection,$category,$search,$page-1))?>">Previous</a><?php endif ?><span>Page <?=$page?> of <?=$pages?></span><?php if ($page<$pages): ?><a class="outline" href="<?=h(archive_url($collection,$category,$search,$page+1))?>">Next</a><?php endif ?></nav><?php endif ?></section></main>
<?php page_end($s); ?>
