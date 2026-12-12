<?php
function studio_milestones(): array {
    return [
        ['Direction', 'Approve the visual language', 'A reference board, type pairing and colour tests establish the look. Review one direction against the audience, the message and the places the work will appear.', 'Art direction board', 'identity'],
        ['Prototype', 'See the idea in context', 'Test the same design on a phone, in a printed proof or on a storefront. This is where scale, reading order and the smallest details get checked.', 'In-context proof', 'print'],
        ['Production', 'Sign off the master', 'Check final copy, crops, captions and layout before making the full set of sizes. A signed-off master keeps every adaptation recognisable.', 'Approved master', 'motion'],
        ['Handover', 'Put the work to use', 'Collect editable masters, channel exports and production notes. The handover shows which file to use, where it goes and how to update it.', 'Delivery library', 'commerce'],
    ];
}
function milestone_section(): void { ?>
<section id="milestones" class="milestone-section section"><div class="wrap milestone-layout"><div><div class="eyebrow"><?=icon('grid')?> Project milestones</div><h2>From concept<br>to <em>handover.</em></h2><p>Four decisions carry a project from the first direction to its final files.</p></div><div class="milestone-list"><?php foreach(studio_milestones() as $index=>[$phase,$title,$body,$output,$art]): ?><details name="project-milestones" <?=$index===0?'open':''?>><summary><small><?=sprintf('%02d',$index+1)?></small><span><?=h($phase)?></span><i aria-hidden="true"></i></summary><div class="milestone-detail"><img loading="lazy" src="/assets/art/<?=h($art)?>.webp" alt=""><div><h3><?=h($title)?></h3><p><?=h($body)?></p><strong><?=h($output)?></strong></div></div></details><?php endforeach ?></div></div></section>
<?php }
function studio_marquee(array $quotes, string $label='Studio notes'): void {
    if (!$quotes) return;
    $testimonials = $label !== 'Studio notes';
    // Each repeated strip must cover a wide screen even with a single published quote.
    $strip = $quotes;
    while (count($strip) < 4) $strip = array_merge($strip, $quotes);
    ?>
<section <?=$testimonials?'id="reviews"':''?> class="quote-marquee <?=$testimonials?'testimonial-rail':'studio-rail'?>" aria-label="<?=h($label)?>" data-marquee>
<div class="wrap marquee-head"><div><span class="eyebrow"><?=icon($testimonials?'chat':'pen')?> <?=h($label)?></span><?php if ($testimonials): ?><h2>Reviews</h2><?php endif ?></div><button type="button" class="rail-toggle" hidden aria-pressed="false">Pause scroll</button></div>
<div class="wrap"><div class="marquee-window" tabindex="0" aria-label="Scrollable quotes"><div class="quote-track"><?php for ($copy=0;$copy<2;$copy++): ?><div class="quote-set" <?=$copy?'aria-hidden="true"':''?>><?php foreach ($strip as $i=>$q): ?><figure <?=$i>=count($quotes)?'aria-hidden="true"':''?>><blockquote>“<?=h($q['description'])?>”</blockquote><figcaption><?=h(implode(' · ',array_filter([$q['title'],$q['category'] ?? ''])))?></figcaption></figure><?php endforeach ?></div><?php endfor ?></div></div></div></section>
<?php }
function studio_notes(): array {
    return [
        ['title'=>'Identity', 'description'=>'A good mark still reads on the corner of a business card.'],
        ['title'=>'Print', 'description'=>'The space around the type is part of the design.'],
        ['title'=>'Motion', 'description'=>'Give the eye a place to land before the next frame.'],
        ['title'=>'Editorial', 'description'=>'Design the opening slide and the last slide together.'],
    ];
}
function production_guides(): array {
    return [
        'Brand & design'=>['Share the brand name, the audience and three places the identity will appear.', 'Review the wordmark at a small size and the identity across a light and dark surface.', 'Agree on vector masters, logo variations and a short usage guide.'],
        'Print & packaging'=>['Bring the finished dimensions, print quantity and the printer’s template or material specification.', 'Check the artwork at its intended scale. Confirm trim, bleed, folds and safe areas with the production partner.', 'Supply the approved print file and a separate screen proof for checking copy and layout.'],
        'Social & content'=>['Share the channel, campaign objective, posting calendar, product images and approved offer.', 'Check reading order on a phone, carousel continuity and space for platform controls.', 'Collect the feed, story and cover exports with their captions and publishing order.'],
        'Motion & film'=>['Share the footage, brand kit, intended runtime, soundtrack requirements and destination screen.', 'Review the first cut for pacing, type legibility and caption timing before colour and final sound.', 'Confirm the landscape or portrait masters, thumbnail and caption files needed by the publishing team.'],
        'Digital growth'=>['Identify the campaign objective, audience, offer, landing page and intended ad placements.', 'Review the headline and call to action at the smallest placement, then approve the other crops.', 'Package the approved display assets, copy variants and a placement sheet for the media team.'],
        'Web experiences'=>['List the main visitor journeys, required pages, existing content and who will edit the site.', 'Review mobile navigation, forms and key pages with realistic content before launch.', 'Hand over editor access, reusable page sections and a guide to routine updates.'],
        'Commerce'=>['Share the product catalogue, collections, sales regions and the essential purchase journey.', 'Check product variants, collection navigation and the cart on a phone.', 'Deliver the storefront assets, product templates and instructions for updating the catalogue.'],
    ];
}
function guide_accordion(array $items,string $name): void { ?>
<div class="guide-accordion"><?php foreach ($items as $title=>$body): ?><details name="<?=h($name)?>"><summary><?=h($title)?><i aria-hidden="true"></i></summary><p><?=h($body)?></p></details><?php endforeach ?></div>
<?php }

function tool_library(array $services): void {
    require_once ROOT.'/app/technology-map.php';
    $families=require ROOT.'/app/tool-library.php'; ?>
<section id="tools" class="tool-library"><div class="wrap"><div class="library-heading"><div><div class="eyebrow"><?=icon('pen')?> Studio toolkit</div><h2>Tools of <em>the trade.</em></h2></div><a href="/toolkit#production-notes" class="outline">Production notes</a></div><?php technology_map($families,$services); ?><div class="tool-families"><?php foreach($families as $family=>$tools): ?><section><h3><?=h($family)?></h3><div class="tool-buttons"><?php foreach($tools as [$mark,$name,$description,$service,$colour]): ?><button type="button" id="tool-<?=h(slug_text($name))?>" data-tool="<?=h($description)?>" data-title="<?=h($name)?>" data-service="<?=h($service)?>" data-href="<?=isset($services[$service]) ? entry_url($services[$service],'services') : '/services'?>" aria-pressed="false"><i style="--swatch:<?=$colour?>"><?=h($mark)?></i><?=h($name)?></button><?php endforeach ?></div></section><?php endforeach ?></div><div class="tool-readout" aria-live="polite"><strong>Illustrator</strong><p>Draw scalable logos, icons and campaign lettering.</p><a href="<?=isset($services['Logo design']) ? entry_url($services['Logo design'],'services') : '/services'?>">Logo design</a></div></div></section>
<?php }


function campaign_planner(array $services): void {
    $briefs = [
        ['Open a new space','print','Coordinate the graphics people see on the way in, inside the space and on opening day.',['Frame & wall graphics','Menus & table tents','Instagram Stories & highlights']],
        ['Introduce a product','social','Build a launch around a recognisable hero image, a product story and a sequence for the feed.',['Campaign key visuals','Product launch posts','Reels & short-form edits']],
        ['Refresh an online store','commerce','Carry one visual direction from the landing banner through product discovery and into the campaign.',['E-commerce banners','Product retouching','Carousel posts']],
    ]; ?>
<section class="section wrap campaign-planner"><div class="eyebrow"><?=icon('grid')?> Planning a campaign</div><div class="section-line"><h2>Build a <em>launch kit.</em></h2><a class="outline" href="/contact">Discuss your launch</a></div><div class="campaign-kits"><?php foreach($briefs as [$title,$art,$intro,$items]): ?><article><img src="/assets/art/<?=h($art)?>.webp" loading="lazy" alt=""><div><h3><?=h($title)?></h3><p><?=h($intro)?></p></div><ul><?php foreach ($items as $item): if(!isset($services[$item])) continue; ?><li><a href="<?=entry_url($services[$item],'services')?>"><?=h($item)?><span aria-hidden="true"><?=icon('arrow-up-right')?></span></a></li><?php endforeach ?></ul></article><?php endforeach ?></div></section>
<?php }
