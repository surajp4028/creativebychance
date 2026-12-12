<?php
declare(strict_types=1);

function studio_favicons(array $settings): void {
    $icon = $settings['favicon'] ?? '';
    if ($icon && $icon !== '/assets/brand/mark.png') { ?>
<link rel="icon" href="<?=h($icon)?>">
<link rel="apple-touch-icon" href="<?=h($icon)?>">
<?php return; } ?>
<link rel="icon" href="/favicon.ico" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/brand/favicon-32.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/brand/apple-touch-icon.png">
<?php }
function icon(string $name): string {
    $shapes = [
        'arrow-up-right'=>'<path d="M6 18 18 6M6 6h12v12"/>',
        'arrow-down-right'=>'<path d="m6 6 12 12M6 18h12V6"/>',
        'arrow-right'=>'<path d="M4 12h16m-7-7 7 7-7 7"/>',
        'arrow-left'=>'<path d="M20 12H4m7 7-7-7 7-7"/>',
        'arrow-down'=>'<path d="M12 4v16m7-7-7 7-7-7"/>',
        'chevron-down'=>'<path d="m6 9 6 6 6-6"/>',
        'play'=>'<path d="m8 4 13 8-13 8z" fill="currentColor" stroke="none"/>',
        'spark'=>'<path d="M12 1c1.4 7.1 3.8 9.5 11 11-7.2 1.5-9.6 3.9-11 11C10.5 15.9 8.1 13.5 1 12 8.1 10.5 10.5 8.1 12 1Z" fill="currentColor" stroke="none"/>',
        'grid'=>'<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'mail'=>'<rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/>',
        'whatsapp'=>'<path d="M20.5 11.7a8.6 8.6 0 0 1-12.8 7.5l-4.3 1.2 1.2-4.2a8.6 8.6 0 1 1 15.9-4.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M8.3 7.2c.3-.3.9-.3 1.1.1l1 2c.2.3-.1.7-.6 1.2.6 1.4 1.7 2.4 3.2 3 .4-.5.8-1.2 1.3-1l1.8.9c.4.2.4.6.2 1-.5 1.2-1.6 1.7-3 1.3-2.9-.9-5.6-3.4-6.4-6.1-.3-1 0-1.8 1.4-2.4Z" fill="currentColor"/>',
        'chat'=>'<path d="M4 4h16v12H9l-5 4z"/>',
        'pen'=>'<path d="m3 21 3-8L16 3l5 5-10 10-8 3Zm3-8 5 5M14 5l5 5"/>',
        'print'=>'<path d="M7 8V3h10v5M7 17H3V9h18v8h-4"/><path d="M7 14h10v7H7z"/>',
        'web'=>'<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20M5 6.5h1"/>',
        'social'=>'<rect x="5" y="2" width="14" height="20" rx="3"/><path d="M10 18h4"/>',
        'motion'=>'<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m10 8 6 4-6 4z"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'menu'=>'<path d="M3 8h18M3 16h18"/>',
        'enlarge'=>'<path d="M4 9V4h5m6 0h5v5m0 6v5h-5m-6 0H4v-5"/>',
    ];
    return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $shapes[$name] . '</svg>';
}

/** Prefer supplied licensed webfonts on hosting. Demo faces are for the local preview. */
function studio_font_faces(): void {
    $demo = local_setup();
    $faces = [];
    foreach (['regular'=>400,'medium'=>500,'bold'=>700] as $name=>$weight) {
        $path = '/assets/fonts/roc-grotesk/'.$name.'.woff2';
        $format = 'woff2';
        if (!is_file(PUBLIC_ROOT.$path)) {
            $path = '/assets/fonts/roc-demo/'.$name.'.otf';
            if (!$demo || !is_file(PUBLIC_ROOT.$path)) continue;
            $format = 'opentype';
        }
        $faces[] = "@font-face{font-family:'Roc Grotesk';src:url('$path') format('$format');font-weight:$weight;font-style:normal;font-display:swap}";
    }
    if ($faces) echo '<style>'.implode("\n",$faces).'</style>';
}
