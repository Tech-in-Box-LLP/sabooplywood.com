<?php
require 'functions/helpers.php';
$entry=findBy($categories,'slug',is_string($_GET['slug']??null)?$_GET['slug']:'');
if(!$entry)notFound('Category');
// Main categories have their own page.
if(!$entry['parent_id']){header('Location: '.categoryUrl($entry),true,302);exit;}
$parent=mainCategoryOf($entry);
$items=productsIn($entry);
usort($items,fn($a,$b)=>(int)preg_replace('/\D/','',$a['name'])<=>(int)preg_replace('/\D/','',$b['name']));
$catBrands=brandsIn($entry);
$isPlywood=str_contains($parent['slug'],'plywood');
$name=$entry['name'];

// ── Options a customer can pick (thickness, size…), taken from the products in this category ──
$optionGroups=[];
foreach($items as $p)foreach($p['variants'] as $variant)foreach($variant as $key=>$value)$optionGroups[$key][]=$value;
foreach($optionGroups as $key=>$values){
    $optionGroups[$key]=array_values(array_unique($values)); // keeps the products' own order (thickness ascending, 8 × 4 ft first)
}
$optionLabel=fn(string $key):string=>($key==='Size'&&$isPlywood)?'Sheet size':$key;
$matchProduct=function(array $selected)use($items):?array{
    foreach($items as $p)foreach($p['variants'] as $variant)if(!array_diff_assoc($selected,$variant))return $p;
    $first=array_key_first($selected);
    if($first!==null)foreach($items as $p)foreach($p['variants'] as $variant)if(($variant[$first]??null)===$selected[$first])return $p;
    return $items[0]??null;
};
$selected=[];foreach($optionGroups as $key=>$values)$selected[$key]=$values[0];
$current=$items?$matchProduct($selected):null;

// ── Price range across the options ──
$low=$high=null;$units=[];
foreach($items as $p){
    if($b=priceBounds($p['price_text'])){$low=$low===null?$b[0]:min($low,$b[0]);$high=$high===null?$b[1]:max($high,$b[1]);}
    $units[$p['unit']]=true;
}
$range=$low!==null?'₹'.number_format($low).' – ₹'.number_format($high):'';
$unit=count($units)===1?array_key_first($units):'';
$perUnit=$unit?'per '.strtolower(preg_replace('/s$/i','',$unit)):'';
$price=$current['price_text']??'';$price=$price?:($range?:'Price on request');

// ── Gallery: the category photo, then product photos ──
$gallery=[['src'=>$entry['image'],'alt'=>$entry['image_alt']?:$name]];
foreach($items as $p)foreach(($p['images']?:[$p['image']]) as $img)if($img&&!in_array($img,array_column($gallery,'src'),true))$gallery[]=['src'=>$img,'alt'=>$p['name']];
$gallery=array_slice($gallery,0,5);

// ── Overview content ──
$about=array_values(array_filter(array_map('trim',preg_split('/\R{2,}/',(string)$entry['long_description']))));
if(!$about)$about=[$entry['description']?:'Ask us about '.$name.' and we will confirm brands, options and availability.'];
$unique=function(string $field,int $limit)use($items):array{$out=[];foreach($items as $p)foreach($p[$field] as $v)if(!in_array($v,$out,true))$out[]=$v;return array_slice($out,0,$limit);};
$highlights=$unique('features',6);
$uses=$unique('applications',10);

// ── Quick facts ──
$facts=['Category'=>$parent['name'],'Brands'=>$catBrands?implode(', ',array_slice(array_column($catBrands,'name'),0,3)).(count($catBrands)>3?' +'.(count($catBrands)-3).' more':''):'On request'];
foreach($optionGroups as $key=>$values)$facts[$optionLabel($key)]=implode(', ',$values);
if($items){
    $skip='/thickness|size|product type/i';
    foreach($items[0]['specifications'] as $key=>$value){
        if(preg_match($skip,$key))continue;
        $same=true;foreach($items as $p)if(($p['specifications'][$key]??null)!==$value){$same=false;break;}
        if($same)$facts[$key]=$value;
    }
    if($unit)$facts['Sold by']=$unit;
}
$facts=array_slice($facts,0,9,true);
$showFacts=count($facts)>2;

// ── FAQs (built from this category's own data) ──
$brandNames=array_column($catBrands,'name');
$optionText=[];foreach($optionGroups as $key=>$values)$optionText[]=strtolower($optionLabel($key)).': '.implode(', ',$values);
$faqs=[
    'Which brands offer '.$name.'?'=>$catBrands
        ?'We can arrange '.$name.' from '.(count($brandNames)>1?implode(', ',array_slice($brandNames,0,-1)).' and '.end($brandNames):$brandNames[0]).'. Open a brand to see everything it covers, or message us and we will confirm current availability.'
        :'Tell us what you need and we will confirm which brands we can supply for '.$name.'.',
];
if($optionText)$faqs['Which options are listed for '.$name.'?']='Listed options – '.implode('; ',$optionText).'. Availability changes, so we confirm it with your quote.';
$faqs['How can I get a quote?']='Pick a brand'.($optionGroups?' and your options':'').' above, then send a WhatsApp quote request, or message us your requirement. We will confirm current pricing and availability.';
$faqs[$low!==null?'Is the price shown final?':'Why are prices not listed?']=$low!==null
    ?'The price shown is an approximate range. The final price depends on brand, grade, quantity and delivery location, and is confirmed in your quote.'
    :'Prices change with the brand, grade, thickness, quantity and delivery location, so we confirm them in your quote.';

$tabs=['category-overview'=>'Overview'];
if($showFacts)$tabs['category-facts']='Quick facts';
$tabs['brands']='Brands';
if($items)$tabs['category-options']='Options';
$tabs['category-faq']='FAQs';

$quoteMessage=function(string $brand,array $selected,string $url)use($name,$optionLabel):string{
    $lines='';foreach($selected as $key=>$value)$lines.=$optionLabel($key).': '.$value."\n";
    return "Hello Saboo Plywood,\n\nI would like a quote for ".($brand!==''?$brand.' ':'').$name.".\n\n".$lines.($lines?"\n":'')."Category link: ".$url."\n\nPlease share pricing and availability.\n\nThank you.";
};

pageStart($entry['meta_title']?:$name.' Products',$entry['meta_description']?:($entry['description']?:'Browse '.$name.' at Saboo Plywood.'),'?slug='.rawurlencode($entry['slug']),$entry['image']);
jsonLd(faqSchema($faqs));
jsonLd(['@type'=>'CollectionPage','name'=>$name,'description'=>$entry['description']?:$name,'url'=>$GLOBALS['canonical']]);
$waHref=whatsappReady()?whatsappUrl($quoteMessage('',$selected,$GLOBALS['canonical'])):'';
?>
<div class="container pd-crumbs"><?php $crumbs=['Categories'=>'categories.php',$parent['name']=>categoryUrl($parent),$name=>''];include 'includes/breadcrumb.php';?></div>

<section class="container pd-hero" aria-label="<?=e($name)?> selection">
    <div class="pd-gallery">
        <?php if(count($gallery)>1):?><div class="pd-thumbs" aria-label="<?=e($name)?> photographs"><?php foreach($gallery as $i=>$g):?><button type="button" class="pd-thumb <?=$i===0?'active':''?>" data-image="<?=e($g['src'])?>" aria-label="View image <?=$i+1?>" aria-pressed="<?=$i===0?'true':'false'?>"><img src="<?=e($g['src'])?>" alt="<?=e($g['alt'].' view '.($i+1))?>" width="120" height="100" loading="lazy"></button><?php endforeach;?></div><?php endif;?>
        <div class="pd-stage">
            <button type="button" class="pd-main" aria-label="Zoom image"><img id="cp-main-image" src="<?=e($gallery[0]['src'])?>" alt="<?=e($gallery[0]['alt'])?>" width="1200" height="1000" fetchpriority="high"><span class="pd-zoom"><?=icon('expand')?> Zoom</span></button>
        </div>
    </div>

    <div class="pd-buy">
        <div class="pd-kicker">Category: <a href="<?=e(categoryUrl($parent))?>"><?=e($parent['name'])?></a><?php if($catBrands):?><span aria-hidden="true">|</span><a href="#brands"><?=plural(count($catBrands),'brand')?></a><?php endif;?></div>
        <h1><?=e($name)?></h1>
        <p class="pd-lead"><?=e($entry['description']?:'See which brands we offer, then ask for a quote.')?></p>

        <?php if($low!==null):?>
        <div class="pd-priceline">
            <span class="pd-badge"><?=$low!==null?'Approx.':'Pricing'?></span>
            <strong id="cp-price"><?=e($price)?></strong>
            <small id="cp-unit"><?=$low!==null?e($perUnit):''?></small>
            <p>Depends on brand, grade and options. Final price &amp; availability confirmed on your quote.</p>
        </div>
        <?php endif;?>

        <form id="category-options-form" class="pd-form" onsubmit="return false">
            <?php if($catBrands):?>
            <div class="pd-field" data-option="__brand"><label class="pd-legend" for="cp-brand">Brand</label><div class="pd-choices"><span class="cp-select"><select id="cp-brand" name="Brand"><option value="">Any brand</option><?php foreach($catBrands as $brand):?><option value="<?=e($brand['name'])?>"><?=e($brand['name'])?></option><?php endforeach;?></select><?=icon('chevron-down')?></span></div></div>
            <?php endif;?>
            <?php foreach($optionGroups as $key=>$values):$gid='opt-'.preg_replace('/\W+/','-',strtolower($key));?>
            <div class="pd-field" role="radiogroup" aria-labelledby="<?=e($gid)?>" data-option="<?=e($key)?>"><span class="pd-legend" id="<?=e($gid)?>"><?=e($optionLabel($key))?></span><div class="pd-choices"><?php foreach($values as $i=>$value):?><label class="pd-choice"><input type="radio" name="<?=e($key)?>" value="<?=e($value)?>" <?=$i===0?'checked':''?>><span><b><?=e($value)?></b></span></label><?php endforeach;?></div></div>
            <?php endforeach;?>

            <div class="pd-actions">
                <div class="pd-btns">
                    <?php if(whatsappReady()):?><a class="btn btn-wa pd-cta" id="cp-wa" target="_blank" rel="noopener" href="<?=e($waHref)?>"><?=waIcon()?><span class="wa-label">WhatsApp quote</span></a><?php else:?><button type="button" class="btn btn-wa pd-cta" disabled><?=waIcon()?><span class="wa-label">WhatsApp quote</span></button><?php endif;?>
                    <?php if($current):?><a class="btn btn-outline pd-cta-alt" id="cp-view" href="product.php?slug=<?=e($current['slug'])?>">View details <?=icon('arrow-right')?></a><?php else:?><a class="btn btn-outline pd-cta-alt" href="#brands">See brands <?=icon('arrow-down')?></a><?php endif;?>
                </div>
                <?php if($catBrands||$optionGroups):?><p class="pd-selection">Selected: <strong id="cp-summary" aria-live="polite"><?=e(implode(' · ',array_merge($catBrands?['Any brand']:[],array_values($selected))?:['All options']))?></strong></p><?php endif;?>
                <?php if(!whatsappReady()):?><p class="pd-note">WhatsApp enquiries are unavailable until the business number is configured.</p><?php endif;?>
            </div>
        </form>

        <ul class="pd-trust">
            <li><?=icon('shield-check')?><span>Grade &amp; brand guidance</span></li>
            <li class="is-wa"><?=waIcon()?><span>Quote on WhatsApp</span></li>
            <li><?=icon('receipt')?><span>Pay only after quote</span></li>
        </ul>
        <div class="pd-help"><?php if($site['phone']):?><a href="tel:<?=e(preg_replace('/[^+0-9]/','',$site['phone']))?>"><?=icon('phone')?> Call <?=e($site['phone'])?></a><?php else:?><a href="contact.php"><?=icon('headphones')?> Need help? Contact us</a><?php endif;?><a href="<?=$showFacts?'#category-facts':'#brands'?>"><?=$showFacts?'Quick facts':'See brands'?> <?=icon('arrow-down')?></a></div>
    </div>
</section>

<nav class="pd-tabs" aria-label="Category information"><div class="container"><?php foreach($tabs as $id=>$label):?><a href="#<?=e($id)?>"><?=e($label)?></a><?php endforeach;?></div></nav>

<section class="container pd-section pd-details<?=$showFacts?'':' pd-details-solo'?>">
    <div class="pd-about" id="category-overview">
        <h2>About <?=e(mb_strtolower($name))?></h2>
        <div class="pd-prose"><?php foreach($about as $paragraph):?><p><?=nl2br(e($paragraph))?></p><?php endforeach;?></div>
        <?php if($highlights):?><h3>Highlights</h3><ul class="pd-bullets"><?php foreach($highlights as $feature):?><li><?=icon('circle-check')?><span><?=e($feature)?></span></li><?php endforeach;?></ul><?php endif;?>
        <?php if($uses):?><h3>Best suited for</h3><div class="pd-chips"><?php foreach($uses as $use):?><span><?=e($use)?></span><?php endforeach;?></div><?php endif;?>
    </div>
    <?php if($showFacts):?><aside class="pd-specs" id="category-facts">
        <h2>Quick facts</h2>
        <dl class="pd-spec-table"><?php foreach($facts as $key=>$value):?><div><dt><?=e($key)?></dt><dd><?=e($value)?></dd></div><?php endforeach;?></dl>
        <p class="pd-fine"><?=icon('info')?>Typical values; may vary by brand and batch.</p>
        <div class="pd-ask"><span>Not sure which one fits?</span><?php whatsappButton('Ask us','Hello Saboo Plywood, I need help choosing '.$name.'.','pd-ask-btn');?></div>
    </aside><?php endif;?>
</section>

<section id="brands" class="container pd-section cp-brands" aria-labelledby="bc-title">
    <div class="bc-head">
        <div><h2 id="bc-title">Brands for <?=e($name)?></h2><p><?=$catBrands?'Tap a brand to see everything it offers. Many of these brands also cover other categories.':'We can source this category on request. Tell us what you need and we will confirm the brands and availability.'?></p></div>
        <?php if($catBrands):?><span class="bc-count"><strong><?=count($catBrands)?></strong> <?=count($catBrands)===1?'brand':'brands'?></span><?php endif;?>
    </div>
    <?php if($catBrands):?>
    <div class="bs" data-slider data-autoplay>
        <button type="button" class="bs-btn bs-prev" aria-label="Previous brands" disabled><?=icon('chevron-left')?></button>
        <div class="bs-track">
            <?php foreach($catBrands as $brand):?>
            <a class="bs-item" href="brand.php?slug=<?=e($brand['slug'])?>" title="<?=e($brand['name'])?>" aria-label="<?=e($brand['name'])?> – view brand"><?=brandMark($brand)?></a>
            <?php endforeach;?>
        </div>
        <button type="button" class="bs-btn bs-next" aria-label="Next brands"><?=icon('chevron-right')?></button>
    </div>
    <?php else:?>
    <div class="bc-empty"><?=icon('message-circle')?><div><strong>Brands for <?=e($name)?> on request</strong><span>Message us your requirement and we will confirm which brands we can supply.</span></div><?php whatsappButton('Ask on WhatsApp','Hello Saboo Plywood, which brands do you have for '.$name.'?','btn btn-wa');?></div>
    <?php endif;?>
</section>

<?php if($items):?>
<section class="container pd-section pd-compare-wrap" id="category-options">
    <h2><?=e($name)?> options</h2>
    <ul class="pd-compare">
        <?php foreach($items as $p):
            $thick=array_values(array_unique(array_column($p['variants'],'Thickness')));
            $label=(count($items)>1&&count($thick)===1)?$thick[0]:$p['name'];
            $sub=$label!==$p['name']?$p['name']:plural(count($p['variants']),'option');
        ?>
        <li><div class="pd-compare-name"><strong><?=e($label)?></strong><span><?=e($sub)?></span></div><div class="pd-compare-price"><span>Approx. price</span><strong><?=e($p['price_text']?:'On request')?></strong></div><a class="pd-link" href="product.php?slug=<?=e($p['slug'])?>">View <?=icon('arrow-right')?></a></li>
        <?php endforeach;?>
    </ul>
</section>
<?php endif;?>

<section class="container pd-section pd-faq" id="category-faq">
    <h2>Frequently asked questions</h2>
    <div class="pd-faq-list"><?php foreach($faqs as $question=>$answer):?><details><summary><?=e($question)?><span><?=icon('plus')?></span></summary><p><?=e($answer)?></p></details><?php endforeach;?></div>
</section>

<?php $siblings=array_values(array_filter($parent['items'],fn($item)=>$item['id']!==$entry['id']));if($siblings):?><section id="related-categories" class="container pd-related"><?php sectionHead('KEEP EXPLORING','More '.$parent['name'].' categories','categories.php','All categories');?><div class="material-category-grid"><?php foreach(array_slice($siblings,0,3) as $category)include 'includes/category-card.php';?></div></section><?php endif;?>

<dialog class="zoom-dialog" aria-label="Enlarged image"><button class="icon-button zoom-close" aria-label="Close image zoom"><?=icon('x')?></button><img src="<?=e($gallery[0]['src'])?>" alt="Enlarged image of <?=e($name)?>"></dialog>
<script id="category-data" type="application/json"><?=json_encode(['name'=>$name,'url'=>$GLOBALS['canonical'],'whatsapp'=>whatsappReady()?$site['whatsapp']:'','range'=>$range,'perUnit'=>$perUnit,'labels'=>array_combine(array_keys($optionGroups)?:[],array_map($optionLabel,array_keys($optionGroups))?:[]),'products'=>array_map(fn($p)=>['slug'=>$p['slug'],'price'=>$p['price_text'],'variants'=>$p['variants']],$items)],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?></script>
<script src="<?=e(asset('assets/js/category.js'))?>" defer></script>
<?php pageEnd();?>
