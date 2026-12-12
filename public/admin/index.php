<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
require ROOT . '/app/admin-actions.php';
start_session();
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
$sections=['overview'=>'Overview','projects'=>'Projects','services'=>'Services','testimonials'=>'Testimonials','process'=>'Process','faqs'=>'FAQs','media'=>'Media library','enquiries'=>'Enquiries','settings'=>'Site settings'];
$section=$_GET['section'] ?? 'overview'; if (!is_string($section) || !isset($sections[$section])) $section='overview';
$admin=query('SELECT * FROM admins WHERE id=1')->fetch();
$authed=$admin && ($_SESSION['admin'] ?? null) === 1;
$setup=!$admin && local_setup();
$error=''; $edit=(int)($_GET['edit'] ?? 0); $editing=isset($_GET['edit']); $s=settings();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) { $error='The upload exceeded the server limit. Choose a smaller file.'; }
    else {
        csrf_check();
        $action=$_POST['action'] ?? '';
        try {
            if ($action === 'setup' && $setup) {
                $username=field('username',100); $password=$_POST['password'] ?? '';
                if (!is_string($password) || strlen($password)<12 || strlen($password)>72) throw new DomainException('Use a password between 12 and 72 bytes.');
                query('INSERT INTO admins (id,username,hash) VALUES (1,?,?)',[$username,password_hash($password,PASSWORD_DEFAULT)]);
                session_regenerate_id(true); $_SESSION['admin']=1; redirect('/admin/');
            }
            if (!$authed) {
                if ($action !== 'login' || !$admin || !hash_equals($admin['username'],field('username',100)) || !password_verify($_POST['password'] ?? '',$admin['hash'])) {
                    usleep(350000); throw new DomainException('Check the username and password and try again.');
                }
                session_regenerate_id(true); $_SESSION['admin']=1; redirect('/admin/');
            }
            if ($action==='logout') { $_SESSION=[];session_destroy();redirect('/admin/'); }
            handle_admin($section,$action);
            $_SESSION['admin_flash']=match($action){'delete'=>'Item removed.','upload'=>'File added to the library.',default=>'Changes saved.'};
            redirect('/admin/?section='.$section);
        } catch (DomainException $e) { $error=$e->getMessage(); }
    }
}
$flash=$_SESSION['admin_flash'] ?? '';unset($_SESSION['admin_flash']);
function admin_url(string $section): string { return '/admin/?section=' . rawurlencode($section); }
function admin_input(string $label,string $name,string $value='',string $type='text',bool $required=true): void { ?>
<label><?=h($label)?><input type="<?=h($type)?>" name="<?=h($name)?>" value="<?=h($value)?>" <?=$required?'required':''?>></label>
<?php }
function form_action(string $action,int $id=0): void { echo csrf_input(); ?>
<input type="hidden" name="action" value="<?=h($action)?>"><input type="hidden" name="id" value="<?=$id?>">
<?php }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
<?php studio_favicons($s); studio_font_faces(); ?><title><?=h($sections[$section])?> · Studio admin</title><link rel="stylesheet" href="/assets/palette.css?v=<?=filemtime(PUBLIC_ROOT.'/assets/palette.css')?>"><link rel="stylesheet" href="/assets/admin.css?v=<?=filemtime(PUBLIC_ROOT.'/assets/admin.css')?>"></head><body>
<?php if (!$authed): ?><main class="auth"><div class="login-card"><?php if (!empty($s['logo_light'])): ?><img class="admin-wordmark" src="<?=h($s['logo_light'])?>" alt="<?=h($s['site_name'])?>"><?php endif ?><span class="kicker">Studio admin</span><h1><?=$setup?'Set up your studio':'Welcome back.'?></h1>
<?php if (!$admin && !$setup): ?><p>Open the admin on localhost to create the first account.</p><?php else: ?>
<p><?=$setup?'Choose your username and password to manage the studio.':'Sign in to manage your portfolio and enquiries.'?></p>
<?php if ($error): ?><p class="alert" role="alert"><?=h($error)?></p><?php endif ?>
<form method="post"><?php form_action($setup?'setup':'login'); ?><label>Username<input required name="username" maxlength="100" autocomplete="username"></label>
<label>Password<input required name="password" type="password" <?= $setup?'minlength="12" maxlength="72"':'' ?> autocomplete="<?=$setup?'new-password':'current-password'?>"></label>
<?php if ($setup): ?><small>Use at least 12 characters.</small><?php endif ?><button class="primary"><?=$setup?'Create admin account':'Sign in'?></button></form><?php endif ?><a class="view" href="/">View website</a></div></main>
<?php else: ?>
<div class="shell"><aside><a class="side-brand" href="/admin/"><?=h($s['site_name'])?><small>Studio admin</small></a><button type="button" id="workspace-toggle" aria-controls="workspace-links" aria-expanded="false" hidden>Workspace menu</button><nav id="workspace-links" aria-label="Admin sections"><?php foreach ($sections as $key=>$label): ?><a href="<?=admin_url($key)?>" <?=$key===$section?'aria-current="page"':''?>><?=h($label)?></a><?php endforeach ?></nav><div class="aside-foot"><a href="/" target="_blank" rel="noopener">Open website</a><form method="post"><?php form_action('logout'); ?><button>Sign out</button></form></div></aside>
<main class="panel"><div class="top"><span class="kicker">Studio workspace</span><span><?=h($admin['username'])?></span></div><header class="heading"><h1><?=h($sections[$section])?></h1>
<?php if (in_array($section,['projects','services','testimonials','process','faqs'],true) && !$editing): ?><a class="primary" href="<?=admin_url($section)?>&amp;edit=0">Add <?=h(['process'=>'step','faqs'=>'FAQ'][$section] ?? rtrim($section,'s'))?></a><?php endif ?></header>
<?php if ($flash): ?><div class="success" role="status"><?=h($flash)?></div><?php endif ?><?php if ($error): ?><div class="alert" role="alert"><?=h($error)?></div><?php endif ?>
<?php if ($section==='overview'): ?><div class="admin-feature"><div><span class="kicker">Agency website</span><h2><?=h($s['site_name'])?></h2><a href="/" target="_blank" rel="noopener">Open live preview</a></div></div><div class="stats"><?php foreach (['projects','services','media','enquiries'] as $key): $count=in_array($key,['projects','services'],true)?query('SELECT COUNT(*) FROM entries WHERE kind=?',[$key])->fetchColumn():query('SELECT COUNT(*) FROM '.$key)->fetchColumn(); ?><a href="<?=admin_url($key)?>"><span><?=h($sections[$key])?></span><strong><?=(int)$count?></strong></a><?php endforeach ?></div>
<h2>Recent enquiries</h2><?php $leads=query('SELECT * FROM enquiries ORDER BY id DESC LIMIT 5')->fetchAll(); ?>
<?php elseif ($section==='enquiries'): $leads=query('SELECT * FROM enquiries ORDER BY id DESC')->fetchAll(); ?>
<?php elseif ($section==='settings'): ?>
<form class="sheet" method="post"><?php form_action('save'); ?><h2>Studio identity</h2>
<?php admin_input('Site name','site_name',$_POST['site_name'] ?? $s['site_name']); ?>
<div class="row"><?php admin_input('Contact email','email',$_POST['email'] ?? $s['email'],'email',false);admin_input('Phone number','phone',$_POST['phone'] ?? $s['phone'],'tel',false); ?></div>
<?php admin_input('Behance profile','behance',$_POST['behance'] ?? $s['behance'],'url',false); ?><?php admin_input('WhatsApp number with country code','whatsapp',$_POST['whatsapp'] ?? ($s['whatsapp'] ?? ''),'tel',false); ?><h2>Brand assets</h2><p>Upload a replacement in the media library, then select it here.</p>
<?php foreach (['logo_dark'=>'Logo for dark backgrounds','logo_light'=>'Logo for light backgrounds','favicon'=>'Favicon'] as $key=>$label): ?><label><?=h($label)?><select name="<?=h($key)?>"><?=media_options($_POST[$key] ?? $s[$key])?></select></label><?php endforeach ?><button class="primary">Save settings</button></form>
<?php elseif ($section==='media'): ?>
<form class="sheet" method="post" enctype="multipart/form-data"><?php form_action('upload'); ?><h2>Upload media</h2><div class="row"><?php admin_input('Media name','label'); ?><label>Media file<input type="file" name="image" accept="image/png,image/jpeg,image/webp,image/gif,video/mp4,video/webm" required></label></div><small>PNG, JPEG, WebP or GIF up to 5 MB. MP4 or WebM up to 30 MB.</small><button class="primary">Upload media</button></form>
<div class="media-grid"><?php foreach (query('SELECT * FROM media ORDER BY id DESC') as $m): ?><article><a class="thumb" href="<?=h($m['path'])?>" target="_blank" rel="noopener"><?php if (str_starts_with($m['mime'],'video/')): ?><span>Play video</span><?php else: ?><img src="<?=h($m['path'])?>" loading="lazy" alt="<?=h($m['label'])?>"><?php endif ?></a><form method="post"><?=csrf_input()?><input type="hidden" name="id" value="<?=(int)$m['id']?>"><?php admin_input('Media name','label',$m['label']); ?><div class="tools"><button name="action" value="rename">Save name</button><button name="action" value="delete" class="danger" data-confirm="Remove this file from the library?">Remove</button></div></form></article><?php endforeach ?></div>
<?php elseif ($editing):
$row=$edit?query('SELECT * FROM entries WHERE id=? AND kind=?',[$edit,$section])->fetch():[];
if ($edit && !$row): ?><div class="empty">This item is no longer available.</div>
<?php else:
$row=array_merge(['title'=>'','category'=>'','description'=>'','position'=>10,'deliverables'=>'','image'=>'','video'=>'','url'=>'','published'=>1],$row ?: []);
if ($error && ($_POST['action'] ?? '')==='save') {$row=array_merge($row,$_POST);$row['published']=isset($_POST['published']);}
$quote=$section==='testimonials'; ?>
<form class="sheet" method="post"><?php form_action('save',$edit); ?><h2><?=$edit?'Edit':'New'?> <?=h(['process'=>'step','faqs'=>'FAQ'][$section] ?? rtrim($section,'s'))?></h2>
<?php admin_input($quote?'Client name':'Title','title',$row['title']);if ($section==='projects'): ?>
<label>Category<input name="category" required list="project-categories" value="<?=h($row['category'])?>"></label>
<datalist id="project-categories"><?php foreach (['Banners','Social posts','Print','Brand identity','Design','Web','Shopify'] as $option): ?><option value="<?=h($option)?>"></option><?php endforeach ?></datalist>
<?php else: admin_input($quote?'Role or company':'Category','category',$row['category'],'text',false); endif ?>
<label><?=$quote?'Client quote':'Description'?><textarea name="description" rows="5" maxlength="6000" required><?=h($row['description'])?></textarea></label>
<?php if ($section==='services'): ?><label>Deliverables (one per line)<textarea name="deliverables" rows="4" maxlength="2500"><?=h($row['deliverables'])?></textarea></label><?php endif ?>
<?php if ($section==='projects'): ?><label>Cover image<select name="image" required><?=media_options($row['image'],true)?></select></label><label>Project video (optional)<select name="video"><option value="">None</option><?php foreach (query("SELECT path,label FROM media WHERE mime LIKE 'video/%' ORDER BY id DESC") as $v): ?><option value="<?=h($v['path'])?>" <?=$row['video']===$v['path']?'selected':''?>><?=h($v['label'])?></option><?php endforeach ?></select></label><?php admin_input('Website or Behance project URL','url',$row['url'],'url',false);endif ?>
<div class="row"><label>Display order<input type="number" min="0" max="9999" name="position" value="<?=h($row['position'])?>" required></label><label class="check"><input type="checkbox" name="published" value="1" <?=$row['published']?'checked':''?>> Published on website</label></div>
<div class="tools"><button class="primary">Save changes</button><a href="<?=admin_url($section)?>">Cancel</a></div></form><?php endif ?>
<?php else: $rows=collection($section,false);
$term=is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']),0,100) : '';
$visibility=in_array($_GET['visibility'] ?? '', ['published','draft'],true) ? $_GET['visibility'] : '';
if ($term!=='' || $visibility!=='') {
    $rows=array_filter($rows,static function($row) use ($term,$visibility) {
        return ($visibility==='' || (bool)$row['published']===($visibility==='published'))
            && ($term==='' || mb_stripos($row['title'].' '.$row['category'],$term)!==false);
    });
} ?>
<form class="admin-finder" role="search" method="get" action="/admin/"><input type="hidden" name="section" value="<?=h($section)?>"><label>Find <?=h(strtolower($sections[$section]))?><input name="q" type="search" value="<?=h($term)?>" maxlength="100" placeholder="Title or category"></label><label>Visibility<select name="visibility"><option value="">All entries</option><option value="published" <?=$visibility==='published'?'selected':''?>>Published</option><option value="draft" <?=$visibility==='draft'?'selected':''?>>Draft</option></select></label><button>Filter</button><?php if($term!=='' || $visibility!==''): ?><a href="<?=admin_url($section)?>">Clear</a><?php endif ?></form>
<?php if (!$rows): ?><div class="empty"><?=$term!=='' || $visibility!=='' ? 'No entries match these filters.' : 'No entries yet. Add the first one above.'?></div><?php else: ?><div class="records"><?php foreach ($rows as $row): ?><article>
<?php if ($row['image']): ?><img class="mini" src="<?=h($row['image'])?>" alt=""><?php endif ?>
<div class="item-name"><strong><?=h($row['title'])?></strong><small><?=h($row['category'])?> · Order <?=(int)$row['position']?></small></div><span class="state"><?=$row['published']?'Published':'Draft'?></span><div class="tools"><?php if ($row['published'] && in_array($section,['services','projects'],true)): ?><a href="<?=entry_url($row,$section)?>" target="_blank" rel="noopener">View page</a><?php endif ?><a href="<?=admin_url($section)?>&amp;edit=<?=(int)$row['id']?>">Edit</a><form method="post"><?php form_action('delete',(int)$row['id']); ?><button class="danger" data-confirm="Remove this item from the studio?">Delete</button></form></div></article><?php endforeach ?></div><?php endif; endif ?>
<?php if (isset($leads)): ?><?php if (!$leads): ?><p class="empty">Project briefs sent through the website will appear here.</p><?php else: ?><div class="leads"><?php foreach ($leads as $l): ?><details><summary><b><?=h($l['name'])?></b><span><?=h($l['service'] ?: 'General enquiry')?> · <?=h($l['created_at'])?> UTC</span></summary><p><?=nl2br(h($l['message']))?></p><a href="mailto:<?=h($l['email'])?>"><?=h($l['email'])?></a></details><?php endforeach ?></div><?php endif;endif ?></main></div><?php endif ?>
<script>
const workspaceToggle = document.querySelector('#workspace-toggle');
if (workspaceToggle) {
    const small = matchMedia('(max-width:650px)');
    const links = document.querySelector('#workspace-links');
    const show = open => {
        workspaceToggle.hidden = !small.matches;
        workspaceToggle.setAttribute('aria-expanded',String(open));
        links.hidden = small.matches && !open;
    };
    show(false);
    small.addEventListener('change',()=>show(false));
    workspaceToggle.addEventListener('click',()=>show(workspaceToggle.getAttribute('aria-expanded')!=='true'));
    links.addEventListener('keydown',e=>{ if(e.key==='Escape' && small.matches){show(false);workspaceToggle.focus();} });
}
document.querySelectorAll('[data-confirm]').forEach(button=>button.addEventListener('click',event=>{if (!confirm(button.dataset.confirm)) event.preventDefault();}));</script></body></html>
