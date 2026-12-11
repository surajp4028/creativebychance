<?php
function slug_text(string $text): string {
    $text = mb_strtolower($text);
    $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text);
    return rtrim(mb_substr(trim($text, '-'), 0, 150), '-') ?: 'entry';
}
function assign_slug(int $id, string $title): void {
    $base = slug_text($title);
    for ($n=1; ;$n++) {
        $slug = $n===1 ? $base : "$base-$n";
        try {
            query('UPDATE entries SET slug=? WHERE id=? AND slug IS NULL', [$slug,$id]);
            return;
        } catch (PDOException $e) {
            if ((string)$e->getCode() !== '23000') throw $e;
        }
    }
}
function backfill_slugs(): void {
    foreach(query("SELECT id,title FROM entries WHERE kind IN ('services','projects') AND slug IS NULL ORDER BY id")->fetchAll() as $p) assign_slug((int)$p['id'],$p['title']);
}
function entry_url(array $entry,string $kind): string {
    return ($kind==='services'?'/services/':'/work/').rawurlencode($entry['slug']);
}
function site_origin(): string {
    $origin = getenv('CBC_SITE_URL');
    if ($origin) return rtrim($origin,'/');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[a-z0-9.\-]+(:\d{1,5})?$/iD',$host)) $host='localhost';
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off'?'https://':'http://').$host;
}
function public_pages(): array { return ['services'=>'services','work'=>'work','studio'=>'studio','contact'=>'contact','motion'=>'motion','toolkit'=>'toolkit','lab'=>'lab','search'=>'search']; }
function request_path(): string { return explode('?',$_SERVER['REQUEST_URI'] ?? '/',2)[0]; }
function permanent_redirect(string $url): never { header('Location: '.$url,true,301);exit; }
function legacy_url(): void {
    if (PHP_SAPI==='cli' || !in_array($_SERVER['REQUEST_METHOD'] ?? 'GET',['GET','HEAD'],true)) return;
    $path = request_path();
    if ($path==='/index.php') permanent_redirect('/');
    if (in_array($path,['/service.php','/project.php'],true)) {
        $kind=$path==='/service.php'?'services':'projects';
        $p=query('SELECT slug FROM entries WHERE kind=? AND published=1 AND id=?',[$kind,(int)($_GET['id'] ?? 0)])->fetch();
        if ($p) permanent_redirect(entry_url($p,$kind));
    }
    foreach (public_pages() as $route=>$script) if ($path==="/$script.php") {
        $args=$_GET;
        if ($route==='contact' && is_string($args['service'] ?? null) && ctype_digit($args['service'])) {
            $slug=query("SELECT slug FROM entries WHERE kind='services' AND id=? AND published=1",[(int)$args['service']])->fetchColumn();
            if ($slug) $args['service']=$slug;
        }
        permanent_redirect('/'.$route.($args?'?'.http_build_query($args):''));
    }
}
function dispatch_public_route(): void {
    $path=request_path();
    if ($path==='/') return;
    $route=trim($path,'/');
    if (str_ends_with($path,'/') && $route!=='') permanent_redirect('/'.$route.(!empty($_SERVER['QUERY_STRING'])?'?'.$_SERVER['QUERY_STRING']:''));
    if (isset(public_pages()[$route])) {
        require PUBLIC_ROOT.'/'.public_pages()[$route].'.php';
        exit;
    }
    if (preg_match('~^/(services|work)/([^/]+)$~D',$path,$m)) {
        $kind=$m[1]==='services'?'services':'projects';
        $routeEntry=query('SELECT * FROM entries WHERE kind=? AND slug=? AND published=1',[$kind,rawurldecode($m[2])])->fetch();
        if ($routeEntry && $path !== entry_url($routeEntry,$kind)) permanent_redirect(entry_url($routeEntry,$kind));
        require PUBLIC_ROOT.'/'.($kind==='services'?'service.php':'project.php');
        exit;
    }
    http_response_code(404);
    require_once ROOT.'/app/layout.php';
    $s=settings();
    page_start($s,'Page unavailable');
    echo '<main id="main">';
    missing_page('Page unavailable');
    echo '</main>';
    page_end($s);
    exit;
}
