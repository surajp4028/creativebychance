<?php
declare(strict_types=1);

function valid_url(string $url): string {
    if ($url !== '' && (!filter_var($url,FILTER_VALIDATE_URL) || !in_array(parse_url($url,PHP_URL_SCHEME),['http','https'],true)))
        throw new DomainException('Enter a complete http or https link.');
    return $url;
}
function upload_media(): void {
    $file = $_FILES['image'] ?? [];
    if (($file['error'] ?? -1) !== UPLOAD_ERR_OK) throw new DomainException('Choose a file within the upload limit shown below.');
    $types = ['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp','image/gif'=>'gif','video/mp4'=>'mp4','video/webm'=>'webm'];
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($types[$mime])) throw new DomainException('Use a supported image, MP4 or WebM video.');
    $isImage = str_starts_with($mime, 'image/');
    if (($file['size'] ?? 0) > ($isImage ? 5 : 30)*1024*1024) throw new DomainException('Images can be up to 5 MB and videos up to 30 MB.');
    if ($isImage && (@getimagesize($file['tmp_name'])['mime'] ?? '') !== $mime) throw new DomainException('This file is not a readable image.');
    $label = field('label',200);
    $path = '/uploads/' . bin2hex(random_bytes(18)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], PUBLIC_ROOT . $path)) throw new RuntimeException('Upload directory is unavailable.');
    try { query('INSERT INTO media (label,path,mime) VALUES (?,?,?)',[$label,$path,$mime]); }
    catch (Throwable $e) { unlink(PUBLIC_ROOT . $path); throw $e; }
}
function handle_admin(string $section, string $action): void {
    if ($section === 'settings' && $action === 'save') {
        $email = field('email',254,false);
        if ($email && !filter_var($email,FILTER_VALIDATE_EMAIL)) throw new DomainException('Enter a valid contact email.');
        $whatsapp = preg_replace('/[ ()-]/','',field('whatsapp',40,false));
        if ($whatsapp !== '' && !preg_match('/^\+?[1-9][0-9]{6,14}$/D',$whatsapp)) throw new DomainException('Enter the WhatsApp number with its country code.');
        $values = ['whatsapp'=>$whatsapp,'site_name'=>field('site_name',100),'email'=>$email,'phone'=>field('phone',45,false),'behance'=>valid_url(field('behance',1000,false))];
        foreach (['logo_dark','logo_light','favicon'] as $key) $values[$key]=valid_media(field($key,255,false));
        db()->beginTransaction();
        try {
            foreach ($values as $key=>$v) query('UPDATE settings SET value=? WHERE setting_key=?',[$v,$key]);
            db()->commit();
        } catch (Throwable $e) { db()->rollBack(); throw $e; }
        return;
    }
    $id = (int)($_POST['id'] ?? 0);
    if (in_array($section,['projects','services','testimonials','process','faqs'],true)) {
        if ($id && !query('SELECT id FROM entries WHERE id=? AND kind=?',[$id,$section])->fetchColumn()) throw new DomainException('This item is no longer available.');
        if ($action === 'delete') {query('DELETE FROM entries WHERE id=? AND kind=?',[$id,$section]);return;}
        if ($action !== 'save') throw new DomainException('Unknown action.');
        $pos = filter_var($_POST['position'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>9999]]);
        if ($pos === false) throw new DomainException('Use a display order between 0 and 9999.');
        $video = $section === 'projects' ? field('video',255,false) : '';
        if ($video && !query("SELECT id FROM media WHERE path=? AND mime LIKE 'video/%'",[$video])->fetchColumn()) throw new DomainException('Select a video from the media library.');
        $values = [field('title',200),field('category',100,$section==='projects'),field('description',6000),$section==='services'?field('deliverables',2500,false):'',
            $section==='projects'?valid_media(field('image',255),true):'',
            $section==='projects'?valid_url(field('url',2000,false)):'',$video,$pos,isset($_POST['published'])?1:0];
        if ($id) query('UPDATE entries SET title=?,category=?,description=?,deliverables=?,image=?,url=?,video=?,position=?,published=? WHERE id=? AND kind=?',[...$values,$id,$section]);
        else {
            db()->beginTransaction();
            try {
                query('INSERT INTO entries (title,category,description,deliverables,image,url,video,position,published,kind) VALUES (?,?,?,?,?,?,?,?,?,?)',[...$values,$section]);
                if (in_array($section,['services','projects'],true)) assign_slug((int)db()->lastInsertId(),$values[0]);
                db()->commit();
            } catch (Throwable $e) { db()->rollBack(); throw $e; }
        }
        return;
    }
    if ($section === 'media') {
        if ($action === 'upload') {upload_media();return;}
        $m=query('SELECT * FROM media WHERE id=?',[$id])->fetch();
        if (!$m) throw new DomainException('This image is no longer available.');
        if ($action === 'rename') {query('UPDATE media SET label=? WHERE id=?',[field('label',200),$id]);return;}
        if ($action === 'delete') {
            if ($m['path']==='/assets/form-study.webp' || query('SELECT COUNT(*) FROM entries WHERE image=? OR video=?',[$m['path'],$m['path']])->fetchColumn() || query('SELECT COUNT(*) FROM settings WHERE value=?',[$m['path']])->fetchColumn())
                throw new DomainException('This file is in use. Replace it in the site before removing it from the library.');
            query('DELETE FROM media WHERE id=?',[$id]);
            if (str_starts_with($m['path'],'/uploads/') && is_file(PUBLIC_ROOT . $m['path'])) unlink(PUBLIC_ROOT . $m['path']);
            return;
        }
    }
    throw new DomainException('Unknown action.');
}
