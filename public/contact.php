<?php
require_once __DIR__ . '/../app/bootstrap.php';
require ROOT . '/app/layout.php';
start_session();
$s=settings();$services=collection('services');
if (isset($_GET['service'])) {
    foreach ($services as $v) if ($v['slug'] === $_GET['service']) $service=$v['title'];
}
$projectSlug=$_POST['project'] ?? $_GET['project'] ?? '';
$reference=is_string($projectSlug) && $projectSlug!=='' ? query("SELECT title,slug,image,category FROM entries WHERE kind='projects' AND published=1 AND slug=?",[$projectSlug])->fetch() : null;
require ROOT . '/app/enquiry.php';
page_start($s,'Start a project'); ?>
<main id="main" class="contact-page"><?php require ROOT . '/app/brief.php'; ?><section class="section wrap production-guide"><div><div class="eyebrow"><?=icon('pen')?> Brief preparation</div><h2>Before we <em>start.</em></h2></div><?php guide_accordion(['What if the scope is still open?'=>'Start with the audience, the change you want to make and where customers will see the work. We can map those goals to a set of deliverables.','What should I include for a relaunch?'=>'Link the existing identity, storefront or campaign. Note what must carry over, who will review the direction and the launch date you are working towards.','Can one enquiry cover several formats?'=>'Yes. Choose the main service in the form, then list the other pieces in your brief, such as a poster, carousel, reel and landing page.'],'contact-prep'); ?></section></main><?php page_end($s); ?>
