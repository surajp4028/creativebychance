<?php
/* Positions use the same coordinate space for the links and the animated paths. */
function technology_map(array $families, array $services): void {
    $nodes = [
        ['PHP','php',8,27], ['Adobe Photoshop','photoshop',23,14],
        ['Canva','canva',38,29], ['Illustrator','illustrator',59,19],
        ['WooCommerce','woocommerce',76,14], ['Figma','figma',93,9],
        ['WordPress','wordpress',16,55], ['JavaScript','javascript',5,84],
        ['Node.js','nodejs',29,82], ['After Effects','aftereffects',41,74],
        ['Premiere Pro','premierepro',60,79], ['Shopify','shopify',75,66],
        ['Next.js','nextjs',93,50],
    ];
    $records = array_column(array_merge(...array_values($families)),null,1);
    ?>
    <div class="technology-map" role="group" aria-label="Explore services by technology">
        <svg viewBox="0 0 1000 400" preserveAspectRatio="none" aria-hidden="true">
        <?php foreach ($nodes as $i=>[$name,$asset,$x,$y]): ?>
            <line x1="500" y1="200" x2="<?=$x*10?>" y2="<?=$y*4?>" vector-effect="non-scaling-stroke"/>
            <circle class="map-pulse" cx="500" cy="200" r="2.4" style="--dx:<?=($x-50)*10?>px;--dy:<?=($y-50)*4?>px;animation-delay:-<?=($i*7)%39/10?>s"/>
        <?php endforeach ?>
        </svg>
        <span class="map-studio"><img src="/assets/brand/mark.png" alt="Creative by Chance"></span>
        <?php foreach ($nodes as [$name,$asset,$x,$y]):
            $service = $records[$name][3];
            $href = isset($services[$service]) ? entry_url($services[$service],'services') : '/services?q='.rawurlencode($service);
        ?>
            <a class="map-node node-<?=$asset?>" style="left:<?=$x?>%;top:<?=$y?>%" href="<?=h($href)?>" aria-label="<?=h($name.' — '.$service)?>">
                <img loading="lazy" src="/assets/tool-icons/<?=$asset?>.svg" alt=""><span><?=h($name)?></span>
            </a>
        <?php endforeach ?>
    </div>
<?php }
