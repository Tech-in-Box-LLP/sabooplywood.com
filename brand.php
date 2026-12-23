<?php
require 'functions/helpers.php';
$entry=findBy($brands,'slug',is_string($_GET['slug']??null)?$_GET['slug']:'');
if(!$entry)notFound('Brand');
$offered=categoriesOfBrand($entry);
$offeredCount=0;foreach($offered as $o)$offeredCount+=count($o['items']);
if(!$offered)$GLOBALS['noindex']=true; // nothing to show yet: an enquiry page, kept out of search results

// Banner slides: one for each different photo among the brand's categories.
$slides=[];
foreach($offered as $o)foreach($o['items'] as $c){
    $slides[strtok($c['image'],'?')]??=['image'=>$c['image'],'alt'=>$c['image_alt'],'name'=>$c['name'],'note'=>$o['group']['name'],'icon'=>$o['group']['icon']];
}
$slides=array_values($slides)?:[['image'=>'https://images.unsplash.com/photo-1681752972950-6229ca099fbc?auto=format&fit=crop&w=1800&q=80','alt'=>'Stacks of sawn timber and boards','name'=>$entry['name'],'note'=>'Ask for availability','icon'=>'layers']];
$slideTotal=count($slides);
// Stock photos are requested wider here, because the banner spans the whole page.
$wide=fn($src)=>str_contains($src,'fit=fill')?preg_replace(['/([?&])w=\d+&h=\d+/','/([?&])pad=\d+/'],['${1}w=1800&h=625','${1}pad=50'],$src) // cut-out doors: keep the whole door in the frame
    :(str_starts_with($src,'https://images.unsplash.com/')?preg_replace('/([?&])w=\d+/','${1}w=1800',$src):$src);

// Card widths on a 12-column grid, so every row is full whatever the count (filters.js does the same after filtering).
$rowSpans=function(int $count,int $perRow): array {
    $spans=[];
    for($rows=(int)ceil($count/$perRow);$rows>0;$rows--){
        $size=(int)ceil(($count-count($spans))/$rows);
        array_push($spans,...array_fill(0,$size,intdiv(12,$size)));
    }
    return $spans;
};

$waSubject=$entry['name'];
// Structured data: the brand, with its logo, so search engines can connect it to this page.
jsonLd(['@type'=>'Brand','@id'=>$site['url'].'/brand.php?slug='.rawurlencode($entry['slug']).'#brand','name'=>$entry['name'],'url'=>$site['url'].'/brand.php?slug='.rawurlencode($entry['slug']),'description'=>$entry['meta_description']?:$entry['description'],'logo'=>$entry['logo']?absoluteUrl(strtok($entry['logo'],'?')):null]);
pageStart($entry['meta_title']?:$entry['name'].' – Categories & Range',$entry['meta_description']?:'See which categories we offer from '.$entry['name'].' at Saboo Plywood and ask for a quote.','?slug='.rawurlencode($entry['slug']),$offered[0]['items'][0]['image']??'');
?>
<div class="container cg-top">
  <div class="cg-crumb"><?php $crumbs=['Brands'=>'brands.php',$entry['name']=>''];include 'includes/breadcrumb.php';?></div>

  <div class="cg-banner" data-hero-slider data-autoplay role="region" aria-roledescription="carousel" aria-label="<?=e($entry['name'])?> range photos">
    <div class="hs-track">
    <?php foreach($slides as $n=>$slide):?>
      <div class="cg-slide hs-slide<?=$n?'':' is-active'?>" role="group" aria-roledescription="slide" aria-label="<?=$n+1?> of <?=$slideTotal?>"<?=$n?' aria-hidden="true"':''?>>
        <img src="<?=e($wide($slide['image']))?>" alt="<?=e($slide['alt'])?>" width="1800" height="640" <?=$n?'loading="lazy" fetchpriority="low" decoding="async"':'fetchpriority="high"'?>>
        <span class="sheet-tag"><?=icon($slide['icon'])?><strong><?=e($slide['name'])?><small><?=e($slide['note'])?></small></strong></span>
      </div>
    <?php endforeach;?>
    </div>
    <?php if($slideTotal>1):?>
    <div class="hs-ctrl"><button type="button" class="hs-arrow" data-hs-prev aria-label="Previous slide"><?=icon('chevron-left')?></button><span class="hs-dots"><?php for($n=0;$n<$slideTotal;$n++):?><button type="button" class="hs-dot<?=$n?'':' is-active'?>" data-hs-dot="<?=$n?>" aria-label="Go to slide <?=$n+1?>"></button><?php endfor;?></span><button type="button" class="hs-arrow" data-hs-next aria-label="Next slide"><?=icon('chevron-right')?></button></div>
    <?php endif;?>
  </div>

  <header class="cg-intro">
    <div class="cg-intro-head">
      <div class="bp-name">
        <?php if($entry['logo']):?><?=brandMark($entry,'bp-logo')?><?php endif;?>
        <div><span class="eyebrow">BRAND</span><h1><?=e($entry['name'])?></h1></div>
      </div>
      <?php if($offered):?><ul class="cg-stats">
        <?php if($offeredCount===1):$n=count(array_filter(productsIn($offered[0]['items'][0]),fn($p)=>$p['brand_id']==$entry['id']));?>
        <li><strong><?=$n?></strong> <?=$n===1?'product':'products'?></li>
        <?php else:?>
        <li><strong><?=$offeredCount?></strong> <?=$offeredCount===1?'category':'categories'?></li>
        <li><strong><?=count($offered)?></strong> <?=count($offered)===1?'range':'ranges'?></li>
        <?php endif;?>
      </ul><?php endif;?>
    </div>
    <p><?=e($entry['description']?:'Ask us about the '.$entry['name'].' range, current pricing and availability.')?></p>
  </header>
</div>

<?php // A brand with one category needs no card to click through: all its products are listed right here.
$own=$offeredCount===1?array_values(array_filter(productsIn($offered[0]['items'][0]),fn($p)=>$p['brand_id']==$entry['id'])):[];
usort($own,fn($a,$b)=>strnatcasecmp($a['name'],$b['name']));
if($own):$only=$offered[0]['items'][0];?>
<section id="offers" class="container bp-section bp-range" aria-labelledby="bp-offers-title">
    <div class="bp-head">
        <h2 id="bp-offers-title"><?=e($only['name'])?> from <?=e($entry['name'])?></h2>
        <?php if($only['description']):?><p><?=e($only['description'])?></p><?php endif;?>
    </div>
    <div class="product-grid"><?php $hideWish=true;foreach($own as $product)include 'includes/product-card.php';unset($hideWish);?></div>
</section>
<?php elseif($offered):$lg=$rowSpans($offeredCount,4);$md=$rowSpans($offeredCount,2);$i=0;?>
<section id="offers" class="container bp-section" aria-labelledby="bp-offers-title">
    <div class="bp-head">
        <h2 id="bp-offers-title">What <?=e($entry['name'])?> offers</h2>
        <?php if(count($offered)>1&&$offeredCount>4):?>
        <div class="bp-chips" role="group" aria-label="Show one range">
            <button type="button" class="bf-chip is-on" data-type="" aria-pressed="true">All <small><?=$offeredCount?></small></button>
            <?php foreach($offered as $o):?><button type="button" class="bf-chip" data-type="<?=e($o['group']['slug'])?>" aria-pressed="false"><?=e($o['group']['name'])?> <small><?=count($o['items'])?></small></button><?php endforeach;?>
        </div>
        <?php endif;?>
    </div>
    <div class="bp-grid">
    <?php foreach($offered as $o):foreach($o['items'] as $c):$href='category.php?slug='.rawurlencode($c['slug']).'&brand='.rawurlencode($entry['slug']);?>
        <div class="bp-cell" data-type="<?=e($o['group']['slug'])?>" style="--lg:<?=$lg[$i]?>;--md:<?=$md[$i]?>">
            <article class="bp-card">
                <a class="bp-img" href="<?=e($href)?>" tabindex="-1" aria-hidden="true"><img src="<?=e($c['image'])?>" alt="" width="640" height="400" loading="lazy"></a>
                <div class="bp-body">
                    <span class="bp-type"><?=e($o['group']['name'])?></span>
                    <h3><a href="<?=e($href)?>"><?=e($c['name'])?></a></h3>
                    <a class="bc-view" href="<?=e($href)?>">Show more <?=icon('arrow-right')?></a>
                </div>
            </article>
        </div>
    <?php $i++;endforeach;endforeach;?>
    </div>
</section>
<?php endif;?>

<?php if(!$offered):?>
<section class="container bp-section"><?php whatsappButton('Ask about '.$entry['name'],'Hello Saboo Plywood, please share the '.$entry['name'].' range, pricing and availability.','btn-wa cg-btn');?></section>
<?php endif;?>

<?php $otherBrands=array_slice(array_values(array_filter($brands,fn($b)=>$b['id']!==$entry['id'])),0,6);if($otherBrands):?>
<section class="container bp-section bp-last" aria-labelledby="bp-more-title">
    <div class="cg-head"><h2 id="bp-more-title">Other brands</h2><a class="cg-more" href="brands.php">All brands <?=icon('arrow-right')?></a></div>
    <div class="bp-others"><?php foreach($otherBrands as $other):?><a class="cg-brand" href="brand.php?slug=<?=e($other['slug'])?>" aria-label="<?=e($other['name'])?> brand page"><?=brandMark($other)?></a><?php endforeach;?></div>
</section>
<?php endif;?>
<?php pageEnd();?>
