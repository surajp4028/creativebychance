<?php
function install_design_edition(): void {
    if (query("SELECT value FROM settings WHERE setting_key='design_edition'")->fetchColumn()) return;
    $formats = require ROOT . '/app/format-services.php';
    $work = [
        ['Studio presentation','Identity','The closing artwork from the supplied Creative by Chance presentation. The four-point mark and violet field carry the identity through to the final slide.','/assets/work/studio-presentation.webp',''],
        ['Printed Matter','Print','A studio concept showing the identity on stationery, a bound booklet and framed wall art. The accompanying camera study explores the printed surfaces.','/assets/print-suite.webp','/assets/films/printed-matter.mp4'],
        ['After Image','Social','A self-initiated social motion study. Portrait cropping, oversized lettering and a repeating image movement turn the poster into a short campaign loop.','/assets/films/after-image.webp','/assets/films/after-image.mp4'],
    ];
    $pos=(int)query("SELECT MAX(position) FROM entries WHERE kind='services'")->fetchColumn();
    foreach ($formats as $group=>$rows) foreach ($rows as [$title,$body,$items]) {
        if (query("SELECT id FROM entries WHERE kind='services' AND title=?",[$title])->fetchColumn()) continue;
        query("INSERT INTO entries (kind,title,category,description,deliverables,image,url,position,published) VALUES ('services',?,?,?,?,'','',?,1)",[$title,$group,$body,str_replace(';',"\n",$items),++$pos]);
    }
    foreach ($work as $i=>[$title,$category,$body,$image,$video]) {
        foreach ([$image,$video] as $path) {
            if (!$path || query('SELECT id FROM media WHERE path=?',[$path])->fetchColumn()) continue;
            query('INSERT INTO media (label,path,mime) VALUES (?,?,?)',[$title . ($path===$video?' film':' artwork'),$path,mime_content_type(PUBLIC_ROOT.$path)]);
        }
        query("INSERT INTO entries (kind,title,category,description,image,video,url,position,published) VALUES ('projects',?,?,?,?,?,'',?,1)",[$title,$category,$body,$image,$video,$i+1]);
    }
    query("INSERT INTO settings (setting_key,value) VALUES ('design_edition','1')");
}
