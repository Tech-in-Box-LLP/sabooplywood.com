<?php
require 'functions/helpers.php';
$product=findBy($products,'slug',is_string($_GET['slug']??null)?$_GET['slug']:'');
if(!$product)notFound('Product');
$brand=findBy($brands,'id',$product['brand_id']);
$category=findBy($categories,'id',$product['category_id']);
$group=mainCategoryOf($category);
$parent=$category['parent_id']?$group:null;
$variants=$product['variants'];
$firstVariant=$variants[0]??[];
$optionKeys=array_keys($firstVariant);
$unit=$product['unit'];
$price=$product['price_text']?:'Price on request';
$sample=$product['is_illustrative'];
$isPlywood=str_contains($group['slug'],'plywood');
$related=array_values(array_filter(productsIn($group),fn($p)=>$p['id']!==$product['id']));
// Same sub-category first.
usort($related,fn($a,$b)=>(int)($b['category_id']===$category['id'])<=>(int)($a['category_id']===$category['id']));
$summary=$product['short_description']?:'Review the product overview and options below. Confirm the exact make, grade, dimensions, finish and suitability for your project before ordering.';
pageStart(
    $product['meta_title']?:$product['name'],
    $product['meta_description']?:($product['short_description']?:'Explore '.$product['name'].' details, options, applications and specifications. Request current availability and pricing from Saboo Plywood.'),
    '?slug='.rawurlencode($product['slug']),
    $product['image']
);
$crumbs=['Products'=>'products.php'];
if($parent)$crumbs[$parent['name']]=categoryUrl($parent);
$crumbs[$category['name']]=categoryUrl($category);
if($product['name']!==$category['name'])$crumbs[$product['name']]='';else $crumbs[$category['name']]='';
?>
<div class="container product-breadcrumb"><?php include 'includes/breadcrumb.php';?></div>
<section class="container product-detail product-purchase" aria-label="Product selection">
    <div class="gallery product-gallery">
        <div class="gallery-label"><span><?=icon('layers')?> PRODUCT DETAILS</span><?php if($sample):?><span>Representative image</span><?php endif;?></div>
        <button class="gallery-main" aria-label="Zoom product image"><img id="main-product-image" src="<?=e($product['image'])?>" alt="<?=e($product['image_alt'])?>" width="1200" height="1000" fetchpriority="high"><span><?=icon('expand')?> View larger</span></button>
        <div class="gallery-bottom"><div class="thumbnails" aria-label="Product photographs"><?php if(count($product['images'])>1): foreach($product['images'] as $i=>$im):?><button class="thumbnail <?=$i===0?'active':''?>" data-image="<?=e($im)?>" aria-label="View product image <?=$i+1?>" aria-pressed="<?=$i===0?'true':'false'?>"><img src="<?=e($im)?>" alt="<?=e($product['name'].' view '.($i+1))?>" width="120" height="100" loading="lazy"></button><?php endforeach; endif;?></div><?php if($sample):?><p><?=icon('info')?>Illustrative image.<br>Not an exact product photograph.</p><?php endif;?></div>
        <div class="gallery-assistance"><?=icon('headphones')?><div><strong>Need help choosing this product?</strong><p>Share the intended application and dimensions so we can confirm suitable options.</p></div><a href="contact.php">Ask us <?=icon('arrow-up-right')?></a></div>
    </div>
    <div class="product-info purchase-info">
        <div class="product-topline"><span class="product-brand-link"><?php if($brand):?><a href="brand.php?slug=<?=e($brand['slug'])?>"><?=e($brand['name'])?></a><?php else:?>Saboo Plywood<?php endif;?></span><?php if($sample):?><span class="product-sample-badge">Illustrative listing</span><?php endif;?></div>
        <h1><?=e($product['name'])?></h1><a class="purchase-category" href="<?=e(categoryUrl($category))?>"><?=e($category['name'])?> <?=icon('chevron-right')?></a>
        <p class="purchase-intro"><?=e($summary)?></p>
        <div class="product-highlights">
            <?php if($variants):?>
                <div><?=icon('layers')?><span><?=e($optionKeys[0])?><strong><?=e($firstVariant[$optionKeys[0]])?></strong></span></div>
                <div><?=icon('ruler')?><span>Combinations<strong><?=count($variants)?> listed</strong></span></div>
            <?php else:?>
                <div><?=icon('layers')?><span>Category<strong><?=e($category['name'])?></strong></span></div>
                <?php if($product['sku']!==''):?><div><?=icon('hash')?><span>Code<strong><?=e($product['sku'])?></strong></span></div><?php endif;?>
            <?php endif;?>
            <div><?=icon('package')?><span>Sold by<strong><?=e($unit)?></strong></span></div>
        </div>
        <form id="product-options" class="purchase-options">
            <?php foreach($optionKeys as $key):$values=array_values(array_unique(array_column($variants,$key)));?>
            <fieldset class="variant-fieldset" data-option="<?=e($key)?>"><legend><?=e($key==='Size'&&$isPlywood?'Choose sheet size':$key)?><span>Confirm current options</span></legend><div class="variant-options"><?php foreach($values as $i=>$value):?><label class="variant-choice"><input type="radio" name="<?=e($key)?>" value="<?=e($value)?>" <?=$i===0?'checked':''?> required><span><?=e($value)?><?=icon('check')?></span></label><?php endforeach;?></div></fieldset>
            <?php endforeach;?>
            <div class="quantity-price-row"><div><label for="quantity" class="quantity-heading">Quantity <span>(<?=e($unit)?>)</span></label><div class="quantity-control"><button type="button" data-quantity="-1" aria-label="Decrease quantity">−</button><input type="number" id="quantity" name="Quantity" min="1" max="100" step="1" value="1" required><button type="button" data-quantity="1" aria-label="Increase quantity">+</button></div><small>1–100 <?=e(strtolower($unit))?> per enquiry</small></div><div class="purchase-price"><span>Pricing</span><strong><?=e($price)?></strong><small>Confirm current pricing &amp; availability</small></div></div>
            <div class="quote-box"><div class="quote-selection"><span>Your selection</span><strong id="selection-summary" aria-live="polite"><?=e(implode(' · ',array_merge(array_values($firstVariant),['1 '.$unit])))?></strong></div><button type="submit" class="btn product-wa" <?=!whatsappReady()?'disabled aria-describedby="enquiry-status"':''?>><?=icon('message-circle')?> Request a WhatsApp quote <?=icon('arrow-right')?></button><p id="enquiry-status"><?php if(whatsappReady()):?>Your selection and quantity will be included in your message.<?php else:?>WhatsApp enquiries are unavailable until the business number is configured.<?php endif;?></p></div>
            <div class="purchase-secondary"><?php if($site['phone']):?><a href="tel:<?=e(preg_replace('/[^+0-9]/','',$site['phone']))?>"><?=icon('phone')?> Call about this product</a><?php else:?><a href="contact.php"><?=icon('headphones')?> Need help? Contact us</a><?php endif;?><a href="#product-specifications">View specifications <?=icon('arrow-down')?></a></div>
        </form>
        <?php if($sample):?><div class="product-verification"><?=icon('info')?><p>This is a sample listing. Confirm exact manufacturer specifications, brand, availability and suitability before purchase.</p></div><?php endif;?>
    </div>
</section>
<div class="container product-section-links"><nav aria-label="Product information"><a href="#product-overview">Overview</a><a href="#product-specifications">Specifications</a><?php if($product['applications']):?><a href="#product-applications">Applications</a><?php endif;?><?php if($related):?><a href="#related-products">Related products</a><?php endif;?></nav></div>
<section class="container product-details-panels">
    <article class="product-overview-panel" id="product-overview"><span class="eyebrow">PRODUCT OVERVIEW</span><h2>About <?=e($product['name'])?></h2>
        <div class="product-copy"><?php foreach(preg_split('/\R\s*\R/',trim($product['description']?:$summary)) as $paragraph):?><p><?=nl2br(e(trim($paragraph)))?></p><?php endforeach;?></div>
        <?php if($product['features']):?><h3>Product considerations</h3><ul class="feature-list"><?php foreach($product['features'] as $feature):?><li><?=icon('circle-check')?><?=e($feature)?></li><?php endforeach;?></ul><?php endif;?>
        <?php if($product['applications']):?><div id="product-applications" class="product-application-panel"><h3>Common applications to discuss</h3><p>Final suitability depends on the exact product and manufacturer guidance.</p><div class="application-tags"><?php foreach($product['applications'] as $app):?><span><?=icon('hammer')?><?=e($app)?></span><?php endforeach;?></div></div><?php endif;?>
        <div class="buying-note"><?=icon('clipboard-list')?><div><strong>Before you order</strong><p>Confirm the grade, exact dimensions, finish, installation requirements, warranty and any required certification with the seller.</p></div></div>
    </article>
    <article id="product-specifications" class="product-spec-panel"><span class="eyebrow">PRODUCT INFORMATION</span><h2>Specifications</h2><dl class="spec-table">
        <div><dt>Product</dt><dd><?=e($product['name'])?></dd></div>
        <div><dt>Category</dt><dd><?=e($category['name'])?></dd></div>
        <?php if($brand):?><div><dt>Brand</dt><dd><?=e($brand['name'])?></dd></div><?php endif;?>
        <?php if($product['sku']!==''):?><div><dt>Code</dt><dd><?=e($product['sku'])?></dd></div><?php endif;?>
        <?php foreach($product['specifications'] as $key=>$value):?><div><dt><?=e($key)?></dt><dd><?=e($value)?></dd></div><?php endforeach;?>
        <?php foreach($optionKeys as $key):?><div><dt><?=e($key)?> options</dt><dd><?=e(implode(', ',array_unique(array_column($variants,$key))))?></dd></div><?php endforeach;?>
        <div><dt>Quantity unit</dt><dd><?=e($unit)?></dd></div>
    </dl><p class="specification-note"><?=icon('info')?>Confirm values against current product documentation.</p></article>
</section>
<section class="container section product-faq"><div class="wire-section-heading"><span></span><h2>FAQs</h2><span></span></div><div class="faq-list"><?php foreach([
    'What should I confirm before ordering '.$product['name'].'?'=>'Confirm the exact product make, grade, dimensions, finish, intended use and current manufacturer data sheet with the seller.',
    'Are the options and photos exact?'=>$sample?'No. This is a sample listing with representative imagery. Confirm current product options and inspect a sample where appropriate.':'Options and finishes can change between batches. Confirm current availability and inspect a sample where appropriate.',
    'How can I get a quote?'=>'Choose your options, enter an approximate quantity and request a quote. We will confirm current availability and final specifications.',
] as $question=>$answer):?><details><summary><?=e($question)?><span><?=icon('plus')?></span></summary><p><?=e($answer)?></p></details><?php endforeach;?></div></section>
<?php if($related):?><section id="related-products" class="section container"><?php sectionHead('KEEP EXPLORING','More '.$group['name'].' products','categories.php','All categories');?><div class="product-grid"><?php renderProducts(array_slice($related,0,4));?></div></section><?php endif;?>
<dialog class="zoom-dialog" aria-label="Enlarged product image"><button class="icon-button zoom-close" aria-label="Close image zoom"><?=icon('x')?></button><img src="<?=e($product['image'])?>" alt="Enlarged image of <?=e($product['name'])?>"></dialog>
<script id="product-data" type="application/json"><?=json_encode(['name'=>$product['name'],'brand'=>$brand['name']??'To be confirmed','category'=>$category['name'],'variants'=>$variants,'unit'=>$unit,'price'=>$price,'url'=>$GLOBALS['canonical'],'whatsapp'=>$site['whatsapp']],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?></script>
<script src="<?=e(asset('assets/js/product.js'))?>" defer></script>
<?php pageEnd();?>
