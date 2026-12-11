<?php
function install_agency_content(): void {
    if (query("SELECT value FROM settings WHERE setting_key='agency_content_version'")->fetchColumn()) return;
    $index=0;
    $process=[
        ['Discover','We start with the audience, the brief and the places the work needs to live. A shared direction keeps the project focused.'],
        ['Design','We explore concepts, test them against the brief and develop the chosen direction into a working visual system.'],
        ['Produce','We build pages, prepare print artwork or cut motion assets, then review the work at its final size and format.'],
        ['Launch & refine','We hand over the files, publish the approved assets and use feedback to inform the next release.'],
    ];
    $faqs=[
        ['Can one brief cover print, web and social?','Yes. Tell us where the brand will appear and which channels matter first. We can build one identity and adapt it to each format.'],
        ['How do you choose between WordPress and Shopify?','We look at the catalogue, checkout, editorial content and who will maintain the site. Those needs shape the platform choice.'],
        ['Can you work with an existing identity?','Yes. Share your logo files, brand guidelines and examples already in use. We can extend those assets or agree which parts need a refresh.'],
        ['What should I include in a project enquiry?','A short description of the business, audience, deliverables and target date is enough to start. Include an existing website or campaign link if you have one.'],
        ['What files do I receive?','We agree on the handover at the start. It can include editable brand assets, printer-ready artwork, website editor access or video masters and channel-specific exports.'],
    ];
    foreach (require ROOT . '/app/capabilities.php' as $practice=>$items) foreach ($items as [$title,$detail,$outputs]) {
        $position = ++$index; $outputs=str_replace(';',"\n",$outputs);
        $existing=query("SELECT id FROM entries WHERE kind='services' AND title=?",[$title])->fetchColumn();
        if ($existing) query('UPDATE entries SET category=?, position=?, deliverables=? WHERE id=?',[$practice,$position,$outputs,$existing]);
        else query("INSERT INTO entries (kind,title,category,description,deliverables,image,url,position,published) VALUES ('services',?,?,?,?,'','',?,1)",[$title,$practice,$detail,$outputs,$position]);
    }
    foreach (['process'=>$process,'faqs'=>$faqs] as $kind=>$items) foreach ($items as $i=>[$title,$body])
        query("INSERT INTO entries (kind,title,description,category,image,url,position,published) VALUES (?,?,?,'','','',?,1)",[$kind,$title,$body,$i+1]);
    query("INSERT INTO settings (setting_key,value) VALUES ('agency_content_version','1')");
}
