<?php
require 'functions/helpers.php';
$entry=findBy($brands,'slug',is_string($_GET['slug']??null)?$_GET['slug']:'');
if(!$entry)notFound('Brand');
$items=array_values(array_filter($products,fn($p)=>$p['brand_id']===$entry['id']));
$offered=categoriesOfBrand($entry);
$offeredCount=0;foreach($offered as $o)$offeredCount+=count($o['items']);
$itemCategoryIds=array_column($items,'category_id');
if(!$items&&!$offered)$GLOBALS['noindex']=true; // nothing to show yet: an enquiry page, kept out of search results
pageStart($entry['meta_title']?:$entry['name'].' – Categories & Range',$entry['meta_description']?:'See which categories we offer from '.$entry['name'].' at Saboo Plywood and ask for a quote.','?slug='.rawurlencode($entry['slug']),$items[0]['image']??($offered[0]['items'][0]['image']??''));
$brandQuote='Hello Saboo Plywood, please share the '.$entry['name'].' range, pricing and availability.';
?>
<section class="cg-hero">
  <div class="container">
    <div class="cg-crumb"><?php $crumbs=['Brands'=>'brands.php',$entry['name']=>''];include 'includes/breadcrumb.php';?></div>
    <div class="cg-hero-grid">
      <figure class="cg-hero-media cg-brand-plate"><?=brandMark($entry,'cg-brand-logo')?></figure>
      <div class="cg-hero-copy">
        <span class="eyebrow">BRAND</span>
        <h1><?=e($entry['name'])?></h1>
        <p><?=e($entry['description']?:'Ask us about the '.$entry['name'].' range, current pricing and availability.')?></p>
        <?php if($offered):?><ul class="cg-stats"><li><strong><?=$offeredCount?></strong> <?=$offeredCount===1?'category':'categories'?></li><li><strong><?=count($offered)?></strong> <?=count($offered)===1?'range':'ranges'?></li></ul><?php endif;?>
        <div class="cg-actions">
          <?php whatsappButton('Ask about '.$entry['name'],$brandQuote,'btn-wa cg-btn');?>
          <?php if($offered):?><a class="cg-ghost" href="#offers">See categories <?=icon('arrow-down')?></a><?php else:?><a class="cg-ghost" href="brands.php">All brands <?=icon('arrow-right')?></a><?php endif;?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if($offered):?>
<section id="offers" class="container bo-section" aria-labelledby="bo-title">
    <div class="cg-head"><h2 id="bo-title">What <?=e($entry['name'])?> offers</h2><a class="cg-more" href="categories.php">All categories <?=icon('arrow-right')?></a></div>
    <?php foreach($offered as $o):$g=$o['group'];?>
    <div class="bo-group">
        <h3 class="bo-group-title"><a href="<?=e(categoryUrl($g))?>"><?=e($g['name'])?></a><span><?=plural(count($o['items']),'type')?></span></h3>
        <div class="bo-grid">
        <?php foreach($o['items'] as $c):?>
            <article class="bo-card">
                <a class="bo-img" href="category.php?slug=<?=e($c['slug'])?>#brands" aria-label="<?=e($c['name'])?>: compare brands"><img src="<?=e($c['image'])?>" alt="<?=e($c['image_alt'])?>" width="640" height="400" loading="lazy"></a>
                <div class="bo-body">
                    <h4><a href="category.php?slug=<?=e($c['slug'])?>#brands"><?=e($c['name'])?></a></h4>
                    <?php whatsappButton('Get quote','Hello Saboo Plywood, I would like a quote for '.$entry['name'].' '.$c['name'].'.','btn-wa bc-wa','Get a quote for '.$entry['name'].' '.$c['name'].' on WhatsApp');?>
                    <a class="bc-view" href="category.php?slug=<?=e($c['slug'])?>#brands">Compare brands <?=icon('arrow-right')?></a>
                </div>
            </article>
        <?php endforeach;?>
        </div>
    </div>
    <?php endforeach;?>
</section>
<?php endif;?>

<?php if($items):?>
<section class="container collection-shortcuts brand-type-shortcuts"><div><span class="eyebrow">PRODUCTS</span><h2><?=e($entry['name'])?> products</h2></div><nav aria-label="Filter brand collection by type"><a class="<?=empty($_GET['category'])?'selected':''?>" href="brand.php?slug=<?=e($entry['slug'])?>#catalogue">All types</a><?php foreach($categories as $c):if(in_array($c['id'],$itemCategoryIds,true)):?><a class="<?=((int)($_GET['category']??0)===$c['id'])?'selected':''?>" href="brand.php?<?=e(http_build_query(['slug'=>$entry['slug'],'category'=>$c['id']]))?>#catalogue"><?=e($c['name'])?></a><?php endif;endforeach;?></nav></section>
<section class="container collection-product-section"><?php catalogue($items,['slug'=>$entry['slug'],'scope'=>'brand']);?></section>
<?php endif;?>

<section class="container support-ribbon"><div class="support-ribbon-icon"><?=icon('message-circle')?></div><div><h2>Looking for a specific <?=e($entry['name'])?> product?</h2><p>Share the category, thickness, size and quantity and we will confirm availability.</p></div><a class="btn btn-outline" href="contact.php">Ask about a product <?=icon('arrow-up-right')?></a></section>
<?php $otherBrands=array_slice(array_values(array_filter($brands,fn($b)=>$b['id']!==$entry['id'])),0,6);if($otherBrands):?><section class="container related-brand-section"><?php sectionHead('EXPLORE MORE OPTIONS','Other brands','brands.php','All brands');?><div class="collection-brand-links"><?php foreach($otherBrands as $otherBrand):?><a href="brand.php?slug=<?=e($otherBrand['slug'])?>"><?=brandMark($otherBrand)?><span>View brand <?=icon('arrow-right')?></span></a><?php endforeach;?></div></section><?php endif;?>
<?php pageEnd();?>
