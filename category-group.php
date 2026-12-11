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
<section class="cg-hero">
  <div class="container">
    <div class="cg-crumb"><?php $crumbs=['Categories'=>'categories.php',$groupName=>''];include 'includes/breadcrumb.php';?></div>
    <div class="cg-hero-grid">
      <figure class="cg-hero-media"><img src="<?=e($group['image'])?>" alt="<?=e($group['image_alt'])?>" width="840" height="630" fetchpriority="high"></figure>
      <div class="cg-hero-copy">
        <span class="eyebrow">PRODUCT CATEGORY</span>
        <h1><?=e($groupName)?></h1>
        <p><?=e($intro)?></p>
        <ul class="cg-stats">
          <?php if($typeTotal):?><li><strong><?=$typeTotal?></strong> <?=$typeTotal===1?'type':'types'?></li><?php endif;?>
          <?php if($groupBrands):?><li><strong><?=count($groupBrands)?></strong> <?=count($groupBrands)===1?'brand':'brands'?></li><?php endif;?>
        </ul>
        <div class="cg-actions">
          <?php whatsappButton('Get a quote on WhatsApp','Hello Saboo Plywood, I would like a quote for '.$groupName.'. '.$GLOBALS['canonical'],'btn-wa cg-btn');?>
          <?php if($groupBrands):?><a class="cg-ghost" href="#cg-brands">See brands <?=icon('arrow-down')?></a><?php endif;?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if($typeTotal):?>
<section class="container cg-section" aria-labelledby="cg-types">
  <div class="cg-head"><h2 id="cg-types">Browse <?=e($groupName)?> by type</h2></div>
  <div class="cg-grid">
  <?php foreach($group['items'] as $item):$n=count($item['brand_ids']??[]);?>
    <a class="cg-card" href="<?=e(categoryUrl($item))?>">
      <span class="cg-card-img"><img src="<?=e($item['image'])?>" alt="<?=e($item['image_alt'])?>" width="800" height="500" loading="lazy"></span>
      <span class="cg-card-body"><strong><?=e($item['name'])?></strong><small><?=$n?plural($n,'brand'):'On request'?> <?=icon('arrow-right')?></small></span>
    </a>
  <?php endforeach;?>
  </div>
</section>
<?php endif;?>

<?php if($groupBrands):?>
<section class="container cg-section" aria-labelledby="cg-brands">
  <div class="cg-head"><h2 id="cg-brands">Brands for <?=e($groupName)?></h2><a class="cg-more" href="brands.php?group=<?=e($group['slug'])?>">All brands <?=icon('arrow-right')?></a></div>
  <div class="cg-brands"><?php foreach($groupBrands as $brand):?><a class="cg-brand" href="brand.php?slug=<?=e($brand['slug'])?>" aria-label="<?=e($brand['name'])?> brand page"><?=brandMark($brand)?></a><?php endforeach;?></div>
</section>
<?php endif;?>

<section class="container cg-section" aria-labelledby="cg-about">
  <div class="cg-about">
    <div class="cg-prose"><h2 id="cg-about">About <?=e($groupName)?></h2><?php foreach($about as $para):?><p><?=e($para)?></p><?php endforeach;?></div>
    <aside class="cg-help">
      <span class="cg-help-ico"><?=waIcon()?></span>
      <strong>Need help choosing?</strong>
      <p>Tell us where you will use it and we will suggest the right option.</p>
      <?php whatsappButton('Chat on WhatsApp','Hello Saboo Plywood, I need help choosing '.$groupName.'.','btn-wa cg-btn');?>
    </aside>
  </div>
</section>

<section class="container cg-section cg-last" aria-labelledby="cg-faq">
  <div class="cg-head"><h2 id="cg-faq">FAQs</h2></div>
  <div class="cg-faq">
  <?php foreach($faqs as $question=>$answer):?>
    <details><summary><span><?=e($question)?></span><i class="cg-plus" aria-hidden="true"></i></summary><p><?=e($answer)?></p></details>
  <?php endforeach;?>
  </div>
</section>
<?php pageEnd();?>
