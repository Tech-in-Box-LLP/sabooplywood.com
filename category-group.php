<?php
require 'functions/helpers.php';
$slug=is_string($_GET['slug']??null)?$_GET['slug']:'';
$group=findBy($categoryGroups,'slug',$slug);
if(!$group){
    // A sub-category address typed here goes to its own page.
    $child=findBy($categories,'slug',$slug);
    if($child){header('Location: '.categoryUrl($child),true,302);exit;}
    notFound('Category');
}
$groupName=$group['name'];
$typeTotal=count($group['items']);
$groupBrands=brandsIn($group);
$intro=$group['description']?:'Explore our '.$groupName.' range and enquire for current details.';

// Long description: paragraphs separated by a blank line.
$about=array_values(array_filter(array_map('trim',preg_split('/\R{2,}/',$group['long_description']))));
if(!$about){$about=[$intro,'Browse the types above, then tell us where you plan to use it and the quantity you need. We will suggest a suitable option and confirm current brands, pricing and availability.'];}

$faqs=[];
foreach($group['faqs'] as $f){if(!empty($f['question'])&&!empty($f['answer']))$faqs[$f['question']]=$f['answer'];}
if(!$faqs){$faqs=[
    'How do I find the right type in '.$groupName.'?'=>'Choose a type above to see the brands that offer it. Message us if you would like help choosing.',
    'Are all brands always in stock?'=>'Stock changes regularly. Message us for current brands and availability.',
    'How do I get a price?'=>'Tell us the brand, thickness, size and quantity you need, and we will confirm the price in your quote.',
];}

$waSubject=$groupName;
pageStart(
    $group['meta_title']?:$groupName.' Products',
    $group['meta_description']?:'Browse '.$groupName.' types, brands and product details at Saboo Plywood.',
    '?slug='.rawurlencode($group['slug']),
    $group['image']
);
jsonLd(faqSchema($faqs));
jsonLd(['@type'=>'CollectionPage','name'=>$groupName,'description'=>$intro,'url'=>$GLOBALS['canonical'],
    'mainEntity'=>['@type'=>'ItemList','itemListElement'=>array_map(fn($item,$i)=>['@type'=>'ListItem','position'=>$i+1,'name'=>$item['name'],'url'=>absoluteUrl(categoryUrl($item))],$group['items'],array_keys($group['items']))]]);
?>
<?php
// Banner slides: the category itself, then every one of its types, so new types appear on their own.
$slides=[];foreach(array_merge([$group],$group['items']) as $slide)$slides+=[$slide['image']=>$slide];$slides=array_values($slides); // one slide per photograph
$slideTotal=count($slides);
// Stock photos are requested wider here, because the banner spans the whole page.
$wide=fn($src)=>str_contains($src,'fit=fill')?preg_replace(['/([?&])w=\d+&h=\d+/','/([?&])pad=\d+/'],['${1}w=1800&h=625','${1}pad=50'],$src) // cut-out doors: keep the whole door in the frame
    :(str_starts_with($src,'https://images.unsplash.com/')?preg_replace('/([?&])w=\d+/','${1}w=1800',$src)
    :(str_starts_with($src,'https://images.pexels.com/')?preg_replace('/([?&])w=\d+&h=\d+/','${1}w=1800&h=900',$src):$src));
?>
<div class="container cg-top">
  <div class="cg-crumb"><?php $crumbs=['Categories'=>'categories.php',$groupName=>''];include 'includes/breadcrumb.php';?></div>

  <div class="cg-banner" data-hero-slider data-autoplay role="region" aria-roledescription="carousel" aria-label="<?=e($groupName)?> photos">
    <div class="hs-track">
    <?php foreach($slides as $n=>$slide):$brandCount=count($slide['brand_ids']??[]);?>
      <div class="cg-slide hs-slide<?=$n?'':' is-active'?>" role="group" aria-roledescription="slide" aria-label="<?=$n+1?> of <?=$slideTotal?>"<?=$n?' aria-hidden="true"':''?>>
        <img src="<?=e($wide($slide['image']))?>" alt="<?=e($slide['image_alt'])?>" width="1800" height="640" <?=$n?'loading="lazy" fetchpriority="low" decoding="async"':'fetchpriority="high"'?>>
        <span class="sheet-tag"><?=icon($group['icon'])?><strong><?=e($slide['name'])?><small><?=$brandCount?e(plural($brandCount,'brand')):'Ask for brands'?></small></strong></span>
      </div>
    <?php endforeach;?>
    </div>
    <?php if($slideTotal>1):?>
    <div class="hs-ctrl"><button type="button" class="hs-arrow" data-hs-prev aria-label="Previous slide"><?=icon('chevron-left')?></button><span class="hs-dots"><?php for($n=0;$n<$slideTotal;$n++):?><button type="button" class="hs-dot<?=$n?'':' is-active'?>" data-hs-dot="<?=$n?>" aria-label="Go to slide <?=$n+1?>"></button><?php endfor;?></span><button type="button" class="hs-arrow" data-hs-next aria-label="Next slide"><?=icon('chevron-right')?></button></div>
    <?php endif;?>
  </div>

  <header class="cg-intro">
    <div class="cg-intro-head">
      <div><span class="eyebrow">PRODUCT CATEGORY</span><h1><?=e($groupName)?></h1></div>
      <ul class="cg-stats">
        <?php if($typeTotal):?><li><strong><?=$typeTotal?></strong> <?=$typeTotal===1?'type':'types'?></li><?php endif;?>
        <?php if($groupBrands):?><li><strong><?=count($groupBrands)?></strong> <?=count($groupBrands)===1?'brand':'brands'?></li><?php endif;?>
      </ul>
    </div>
    <p><?=e($intro)?></p>
  </header>
</div>

<?php if($typeTotal):?>
<section class="container cg-section" aria-labelledby="cg-types">
  <div class="cg-head"><h2 id="cg-types"><?=$typeTotal===1?'What we offer in '.e($groupName):'Browse '.e($groupName).' by type'?></h2></div>
  <?php if($typeTotal<=2): // One or two types: a lone card looks unfinished, so each gets a wide panel with its details. ?>
  <div class="cg-spots cg-spots-<?=$typeTotal?>">
  <?php foreach($group['items'] as $item):
      $n=count($item['brand_ids']??[]);
      // Highlights, uses and thicknesses come from the type's products; anything missing is simply left out.
      $own=productsIn($item);
      $points=array_slice(array_values(array_unique(array_merge(...array_map(fn($p)=>$p['features']??[],$own)))),0,4);
      $uses=array_slice(array_values(array_unique(array_merge(...array_map(fn($p)=>$p['applications']??[],$own)))),0,4);
      $thickness=thicknessOptions($own);?>
    <article class="cg-spot">
      <a class="cg-spot-img" href="<?=e(categoryUrl($item))?>" tabindex="-1" aria-hidden="true"><img src="<?=e($item['image'])?>" alt="" width="900" height="640" loading="lazy"></a>
      <div class="cg-spot-body">
        <h3><a href="<?=e(categoryUrl($item))?>"><?=e($item['name'])?></a></h3>
        <?php if($item['description']):?><p><?=e($item['description'])?></p><?php endif;?>
        <?php if($points):?><ul class="cg-spot-points"><?php foreach($points as $point):?><li><?=icon('check')?><span><?=e($point)?></span></li><?php endforeach;?></ul><?php endif;?>
        <dl class="cg-spot-facts">
          <div><dt>Brands</dt><dd><?=$n?e(plural($n,'brand')):'On request'?></dd></div>
          <?php if($thickness):?><div><dt>Thickness</dt><dd><?=e(implode(', ',$thickness))?></dd></div><?php endif;?>
          <?php if($uses):?><div class="cg-spot-uses"><dt>Used for</dt><dd><?=e(implode(' · ',$uses))?></dd></div><?php endif;?>
        </dl>
        <div class="cg-spot-actions">
          <a class="btn" href="<?=e(categoryUrl($item))?>" aria-label="View details of <?=e($item['name'])?>">View details <?=icon('arrow-right')?></a>
          <?php whatsappButton('Ask for price','Hello Saboo Plywood, please share the options and price for '.$item['name'].'.','btn btn-wa');?>
        </div>
      </div>
    </article>
  <?php endforeach;?>
  </div>
  <?php else:?>
  <div class="cg-grid<?=$typeTotal===4?' cg-grid-4':''?>">
  <?php foreach($group['items'] as $item):$n=count($item['brand_ids']??[]);?>
    <a class="cg-card" href="<?=e(categoryUrl($item))?>">
      <span class="cg-card-img"><img src="<?=e($item['image'])?>" alt="<?=e($item['image_alt'])?>" width="800" height="500" loading="lazy"></span>
      <span class="cg-card-body"><strong><?=e($item['name'])?></strong><small><?=$n?plural($n,'brand'):'On request'?> <?=icon('arrow-right')?></small></span>
    </a>
  <?php endforeach;?>
  </div>
  <?php endif;?>
</section>
<?php endif;?>

<?php if($groupBrands): // Same logo ribbon as the homepage. ?>
<div class="band-white cg-ribbon">
  <section class="container section home-brands" aria-labelledby="cg-brands">
    <div class="wire-section-heading"><span></span><h2 id="cg-brands">Brands for <?=e($groupName)?></h2><span></span></div>
    <div class="bs" data-slider data-autoplay>
      <button type="button" class="bs-btn bs-prev" aria-label="Previous brands" disabled><?=icon('chevron-left')?></button>
      <div class="bs-track"><?php foreach($groupBrands as $brand):?><a class="bs-item" href="brand.php?slug=<?=e($brand['slug'])?>" title="<?=e($brand['name'])?>" aria-label="<?=e($brand['name'])?> – view brand"><?=brandMark($brand)?></a><?php endforeach;?></div>
      <button type="button" class="bs-btn bs-next" aria-label="Next brands"><?=icon('chevron-right')?></button>
    </div>
    <p class="hb-all"><a class="cg-more" href="brands.php?group=<?=e($group['slug'])?>">All brands <?=icon('arrow-right')?></a></p>
  </section>
</div>
<?php endif;?>

<?php // About beside FAQs: a longer text gets a wider column, so both sides come out about the same height.
$aboutLength=array_sum(array_map('mb_strlen',$about));
$splitSize=$aboutLength>1000?' cg-split-long':($aboutLength<600?' cg-split-short':'');?>
<div class="container cg-section cg-last cg-split<?=$splitSize?>">
  <section class="cg-prose" aria-labelledby="cg-about">
    <div class="cg-head"><h2 id="cg-about">About <?=e($groupName)?></h2></div>
    <div class="cg-prose-card"><?php foreach($about as $para):?><p><?=e($para)?></p><?php endforeach;?></div>
  </section>
  <section class="cg-split-faq" aria-labelledby="cg-faq">
    <div class="cg-head"><h2 id="cg-faq">FAQs</h2></div>
    <div class="cg-faq">
    <?php $faqOpen=true;foreach($faqs as $question=>$answer):?>
      <details name="cg-faq"<?=$faqOpen?' open':''?>><summary><span><?=e($question)?></span><i class="cg-plus" aria-hidden="true"></i></summary><p><?=e($answer)?></p></details>
    <?php $faqOpen=false;endforeach;?>
    </div>
  </section>
</div>
<?php pageEnd();?>
