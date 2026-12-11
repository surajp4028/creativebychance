<?php
declare(strict_types=1);

const STUDIO_WHATSAPP = '918076218696';
const SAMPLE_TESTIMONIAL_NAME = 'Example testimonial';

function seed_sample_testimonials(PDO $db): void {
    $hasReviews = $db->prepare("SELECT id FROM entries WHERE kind='testimonials' AND title <> ? LIMIT 1");
    $hasReviews->execute([SAMPLE_TESTIMONIAL_NAME]);
    if ($hasReviews->fetchColumn()) return;

    $examples = [
        'Print design' => 'Seeing the menu at its actual size helped us catch the small type before it went to print.',
        'Social campaigns' => 'The carousel and story templates made it easy for our team to carry the launch through the rest of the week.',
        'Brand identity' => 'We could see how the mark would read on both the shop sign and a tiny profile picture before choosing a direction.',
    ];
    $insert = $db->prepare("INSERT INTO entries (kind,title,category,description,image,url,position,published)
        SELECT 'testimonials',?,?,?,'','',?,1 WHERE NOT EXISTS
        (SELECT 1 FROM entries WHERE kind='testimonials' AND title=? AND category=?)");
    $position=0;
    foreach ($examples as $category=>$quote) {
        $insert->execute([SAMPLE_TESTIMONIAL_NAME,$category,$quote,++$position,SAMPLE_TESTIMONIAL_NAME,$category]);
    }
}

function update_studio_contact(PDO $db): void {
    $db->prepare("UPDATE settings SET value=? WHERE setting_key='whatsapp'")->execute([STUDIO_WHATSAPP]);
    $profile = $db->query("SELECT value FROM settings WHERE setting_key='behance'")->fetchColumn();
    if (preg_match('~^https?://(?:www\.)?behance\.net/aashuthedesigner/?$~i', trim((string)$profile))) {
        $db->exec("UPDATE settings SET value='' WHERE setting_key='behance'");
    }
    seed_sample_testimonials($db);
}
