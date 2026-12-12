<?php
// Called once under the existing migration lock, including on sites with an existing archive.
function import_portfolio_boards(PDO $db, bool $mysql): void {
    $catalog = require __DIR__.'/portfolio-boards.php';
    $hasMedia = $db->prepare('SELECT id FROM media WHERE path=?');
    $media = $db->prepare("INSERT INTO media (label,path,mime) VALUES (?,?,'image/webp')");
    $hasProject = $db->prepare("SELECT id FROM entries WHERE kind='projects' AND image=?");
    $insert = $db->prepare("INSERT INTO entries (kind,title,category,description,image,url,position,published) VALUES ('projects',?,?,?,?,'',0,1)");
    if ($mysql) $db->beginTransaction();
    try {
        foreach ($catalog as $key=>$item) {
            $image = '/assets/work/portfolio/'.$key.'.webp';
            foreach ([$key=>'Campaign cover'] + $item['plates'] as $file=>$label) {
                $path = '/assets/work/portfolio/'.$file.'.webp';
                $hasMedia->execute([$path]);
                if (!$hasMedia->fetchColumn()) $media->execute([$item['title'].' · '.$label,$path]);
            }
            $hasProject->execute([$image]);
            if (!$hasProject->fetchColumn()) {
                $insert->execute([$item['title'],$item['category'],$item['description'],$image]);
                assign_slug((int)$db->lastInsertId(), $item['title']);
            }
        }
        if ($mysql) $db->commit();
    } catch (Throwable $e) {
        if ($mysql && $db->inTransaction()) $db->rollBack();
        throw $e;
    }
}
