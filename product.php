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
$isPlywood=str_contains($group['slug'],'plywood');
$related=array_values(array_filter(productsIn($group),fn($p)=>$p['id']!==$product['id']));
// Same sub-category first.
usort($related,fn($a,$b)=>(int)($b['category_id']===$category['id'])<=>(int)($a['category_id']===$category['id']));
$summary=$product['short_description']?:'Choose your size and quantity below, add it to your quote list and send a quote request. We will confirm pricing and availability with you.';
$specs=$product['specifications'];
$priceBounds=priceBounds($product['price_text']);
$sqft=function(string $v):string{return preg_match('/^(\d+(?:\.\d+)?)\s*[×x]\s*(\d+(?:\.\d+)?)\s*ft$/iu',$v,$m)?rtrim(rtrim(number_format($m[1]*$m[2],1),'0'),'.').' sq ft':'';};
$siblings=array_values(array_filter($products,fn($p)=>$p['category_id']===$product['category_id']));
usort($siblings,fn($a,$b)=>(int)preg_replace('/\D/','',$a['name'])<=>(int)preg_replace('/\D/','',$b['name']));
$thicknessOf=fn($p)=>$p['variants'][0]['Thickness']??($p['specifications']['Thickness']??$p['name']);
$tabs=['product-overview'=>'Overview','product-specifications'=>'Specifications'];
if(count($siblings)>1)$tabs['compare-options']='Compare options';
$tabs['product-faq']='FAQs';
$waSubject=$product['name'];
pageStart(
    $product['meta_title']?:$product['name'],
    $product['meta_description']?:($product['short_description']?:'Explore '.$product['name'].' details, options, applications and specifications. Request current availability and pricing from Saboo Plywood.'),
    '?slug='.rawurlencode($product['slug']),
    $product['image']
);
$crumbs=['Categories'=>'categories.php'];
if($parent)$crumbs[$parent['name']]=categoryUrl($parent);
$crumbs[$category['name']]=categoryUrl($category);
if($product['name']!==$category['name'])$crumbs[$product['name']]='';else $crumbs[$category['name']]='';
?>
<div class="container pd-crumbs"><?php include 'includes/breadcrumb.php';?></div>

<section class="container pd-hero" aria-label="Product selection">
    <div class="pd-gallery">
        <?php if(count($product['images'])>1):?><div class="pd-thumbs" aria-label="Product photographs"><?php foreach($product['images'] as $i=>$im):?><button type="button" class="pd-thumb <?=$i===0?'active':''?>" data-image="<?=e($im)?>" aria-label="View product image <?=$i+1?>" aria-pressed="<?=$i===0?'true':'false'?>"><img src="<?=e($im)?>" alt="<?=e($product['name'].' view '.($i+1))?>" width="120" height="100" loading="lazy"></button><?php endforeach;?></div><?php endif;?>
        <div class="pd-stage">
            <button type="button" class="pd-main" aria-label="Zoom product image"><img id="main-product-image" src="<?=e($product['image'])?>" alt="<?=e($product['image_alt'])?>" width="1200" height="1000" fetchpriority="high"><span class="pd-zoom"><?=icon('expand')?> Zoom</span></button>
            <button type="button" class="pd-wish" data-wish="<?=(int)$product['id']?>" aria-pressed="false" aria-label="Save <?=e($product['name'])?> to wishlist"><?=icon('heart')?></button>
        </div>
        <p class="pd-photo-note">Representative photograph. Actual shade, grain and design may differ.</p>
    </div>

    <div class="pd-buy">
        <div class="pd-kicker"><?php if($brand):?>Brand: <a href="brand.php?slug=<?=e($brand['slug'])?>"><?=e($brand['name'])?></a><span aria-hidden="true">|</span><?php endif;?><a href="<?=e(categoryUrl($category))?>"><?=e($category['name'])?></a></div>
        <h1><?=e($product['name'])?></h1>
        <p class="pd-lead"><?=e($summary)?></p>

        <div class="pd-priceline">
            <span class="pd-badge"><?=$product['price_text']?'Approx.':'Pricing'?></span>
            <strong><?=e($price)?></strong>
            <small><?=$product['price_text']?'per '.e(strtolower(preg_replace('/s$/i','',$unit))):''?></small>
            <p>Final price &amp; availability confirmed on your quote.</p>
        </div>

        <form id="product-options" class="pd-form">
            <?php foreach($optionKeys as $key):$values=array_values(array_unique(array_column($variants,$key)));?>
            <div class="pd-field" role="radiogroup" aria-labelledby="opt-<?=e(preg_replace('/\W+/','-',strtolower($key)))?>" data-option="<?=e($key)?>"><span class="pd-legend" id="opt-<?=e(preg_replace('/\W+/','-',strtolower($key)))?>"><?=e($key==='Size'&&$isPlywood?'Sheet size':$key)?></span><div class="pd-choices"><?php foreach($values as $i=>$value):?><label class="pd-choice"><input type="radio" name="<?=e($key)?>" value="<?=e($value)?>" <?=$i===0?'checked':''?> required><span><b><?=e($value)?></b><?php if($sub=$sqft($value)):?><small><?=e($sub)?></small><?php endif;?></span></label><?php endforeach;?></div></div>
            <?php endforeach;?>

            <div class="pd-actions">
                <div class="pd-qty-line">
                    <label for="quantity" class="pd-label">Qty <span>(<?=e($unit)?>)</span></label>
                    <div class="pd-stepper"><button type="button" data-quantity="-1" aria-label="Decrease quantity">−</button><input type="number" id="quantity" name="Quantity" min="1" max="100" step="1" value="1" required><button type="button" data-quantity="1" aria-label="Increase quantity">+</button></div>
                    <?php if($priceBounds):?><span class="pd-est">Est. total <b id="est-total"><?=e('₹'.number_format($priceBounds[0]).' – ₹'.number_format($priceBounds[1]))?></b></span><?php endif;?>
                </div>
                <div class="pd-btns">
                    <button type="button" class="btn btn-add-cart pd-cta"><?=icon('shopping-cart')?> Add to quote list</button>
                    <button type="submit" class="btn btn-outline pd-cta-alt" <?=!whatsappReady()?'disabled aria-describedby="enquiry-status"':''?>><?=waIcon()?><span class="wa-label">WhatsApp<span class="pd-hide-sm"> quote</span></span></button>
                </div>
                <p class="pd-selection">Selected: <strong id="selection-summary" aria-live="polite"><?=e(implode(' · ',array_merge(array_values($firstVariant),['1 '.$unit])))?></strong></p>
                <?php if(!whatsappReady()):?><p id="enquiry-status" class="pd-note">WhatsApp enquiries are unavailable until the business number is configured.</p><?php endif;?>
            </div>
        </form>

        <ul class="pd-trust">
            <li><?=icon('shield-check')?><span>Grade &amp; brand guidance</span></li>
            <li class="is-wa"><?=waIcon()?><span>Quote on WhatsApp</span></li>
            <li><?=icon('receipt')?><span>Pay only after quote</span></li>
        </ul>
        <div class="pd-help"><?php if($site['phone']):?><a href="tel:<?=e(preg_replace('/[^+0-9]/','',$site['phone']))?>"><?=icon('phone')?> Call <?=e($site['phone'])?></a><?php else:?><a href="contact.php"><?=icon('headphones')?> Need help? Contact us</a><?php endif;?><a href="#product-specifications">Full specifications <?=icon('arrow-down')?></a></div>
    </div>
</section>

<nav class="pd-tabs" aria-label="Product information"><div class="container"><?php foreach($tabs as $id=>$label):?><a href="#<?=e($id)?>"><?=e($label)?></a><?php endforeach;?></div></nav>

<section class="container pd-section pd-details">
    <div class="pd-about" id="product-overview">
        <h2>About this product</h2>
        <div class="pd-prose"><?php foreach(preg_split('/\R\s*\R/',trim($product['description']?:$summary)) as $paragraph):?><p><?=nl2br(e(trim($paragraph)))?></p><?php endforeach;?></div>
        <?php if($product['features']):?><h3>Highlights</h3><ul class="pd-bullets"><?php foreach($product['features'] as $feature):?><li><?=icon('circle-check')?><span><?=e($feature)?></span></li><?php endforeach;?></ul><?php endif;?>
        <?php if($product['applications']):?><h3 id="product-applications">Best suited for</h3><div class="pd-chips"><?php foreach($product['applications'] as $app):?><span><?=e($app)?></span><?php endforeach;?></div><?php endif;?>
    </div>
    <aside class="pd-specs" id="product-specifications">
        <h2>Specifications</h2>
        <dl class="pd-spec-table">
            <div><dt>Brand</dt><dd><?=e($brand['name']??'Ask us for available brands')?></dd></div>
            <div><dt>Category</dt><dd><?=e($category['name'])?></dd></div>
            <?php if($product['sku']!==''):?><div><dt>Code</dt><dd><?=e($product['sku'])?></dd></div><?php endif;?>
            <?php foreach($specs as $key=>$value):?><div><dt><?=e($key)?></dt><dd><?=e($value)?></dd></div><?php endforeach;?>
            <div><dt>Sold by</dt><dd><?=e($unit)?></dd></div>
        </dl>
        <p class="pd-fine"><?=icon('info')?>Typical values; may vary by brand and batch.</p>
        <div class="pd-ask"><span>Not sure which one fits?</span><?php whatsappButton('Ask us','Hello Saboo Plywood, I need help choosing '.$product['name'].'.','pd-ask-btn');?></div>
    </aside>
</section>

<?php if(count($siblings)>1):?>
<section class="container pd-section pd-compare-wrap" id="compare-options">
    <h2>Other <?=e(strtolower($category['name']))?> options</h2>
    <ul class="pd-compare">
        <?php foreach($siblings as $s):$cur=$s['id']===$product['id'];?>
        <li class="<?=$cur?'is-current':''?>"><div class="pd-compare-name"><strong><?=e($thicknessOf($s))?></strong><span><?=e($s['name'])?></span></div><div class="pd-compare-price"><span>Approx. price</span><strong><?=e($s['price_text']?:'On request')?></strong></div><?php if($cur):?><span class="pd-viewing"><?=icon('check')?> Viewing</span><?php else:?><a class="pd-link" href="product.php?slug=<?=e($s['slug'])?>">View <?=icon('arrow-right')?></a><?php endif;?></li>
        <?php endforeach;?>
    </ul>
</section>
<?php endif;?>

<?php
$faqs=[
    'What should I check before ordering '.$product['name'].'?'=>'Check the thickness, sheet size and finish you need, then ask us for the brand, grade and current availability. We are happy to help you choose the right option.',
    'Are the product photos exact?'=>'Photos are for reference. Finish, colour and grain can vary slightly between batches, so contact us if you need a specific look.',
    'How can I get a quote?'=>'Select your options, enter the quantity and add the product to your quote list, or request a quote on WhatsApp. We will confirm current pricing and availability.',
    'Is the price shown final?'=>'The price shown is an approximate range. The final price depends on brand, grade, quantity and delivery location, and is confirmed in your quote.',
];
$__pb=$priceBounds;
$__offer=$__pb?['@type'=>'AggregateOffer','priceCurrency'=>'INR','lowPrice'=>$__pb[0],'highPrice'=>$__pb[1],'offerCount'=>max(1,count($variants)),'url'=>$GLOBALS['canonical']]:null;
jsonLd(array_filter(['@type'=>'Product','name'=>$product['name'],'description'=>$product['short_description']?:$summary,'image'=>array_map('absoluteUrl',$product['images']?:[$product['image']]),'brand'=>$brand?['@type'=>'Brand','name'=>$brand['name']]:null,'category'=>$category['name'],'sku'=>$product['sku']?:null,'offers'=>$__offer]));
jsonLd(faqSchema($faqs));
?>
<section class="container pd-section pd-faq" id="product-faq">
    <h2>Frequently asked questions</h2>
    <div class="pd-faq-list"><?php foreach($faqs as $question=>$answer):?><details><summary><?=e($question)?><span><?=icon('plus')?></span></summary><p><?=e($answer)?></p></details><?php endforeach;?></div>
</section>

<?php if($related):?><section id="related-products" class="container pd-related"><?php sectionHead('KEEP EXPLORING','More '.$group['name'].' products','categories.php','All categories');?><div class="product-grid"><?php renderProducts(array_slice($related,0,4));?></div></section><?php endif;?>
<dialog class="zoom-dialog" aria-label="Enlarged product image"><button class="icon-button zoom-close" aria-label="Close image zoom"><?=icon('x')?></button><img src="<?=e($product['image'])?>" alt="Enlarged image of <?=e($product['name'])?>"></dialog>
<script id="product-data" type="application/json"><?=json_encode(['id'=>$product['id'],'csrf'=>csrfToken(),'name'=>$product['name'],'brand'=>$brand['name']??'Any brand','category'=>$category['name'],'variants'=>$variants,'unit'=>$unit,'price'=>$price,'priceMin'=>$priceBounds[0]??null,'priceMax'=>$priceBounds[1]??null,'url'=>$GLOBALS['canonical'],'whatsapp'=>$site['whatsapp']],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?></script>
<script src="<?=e(asset('assets/js/product.js'))?>" defer></script>
<?php pageEnd();?>
