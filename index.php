<?php
require 'functions/helpers.php';
pageStart('Plywood Dealer in Nagpur – Doors & Laminates','Saboo Plywood, Gandhibagh, Nagpur: marine, commercial and shuttering plywood, block board, doors, laminates, veneers, HDHMR, MDF and hardware since 1997.');
jsonLd(['@type'=>'WebSite','@id'=>$site['url'].'/#website','url'=>$site['url'],'name'=>$site['name'],'potentialAction'=>['@type'=>'SearchAction','target'=>$site['url'].'/search.php'.'?q={search_term_string}','query-input'=>'required name=search_term_string']]);
// Everything below comes from the admin: "Show on homepage".
$homeCategories=array_values(array_filter($categoryGroups,fn($c)=>$c['show_on_home']));
$homeBrands=array_values(array_filter($brands,fn($b)=>$b['show_on_home']));
$homeBlogs=latestPosts(3);

?>
<?php
// Hero slider: the intro slide plus one slide per main category (copy is generic, brand counts come from the mapping).
$heroSlides=[];
foreach([
    ['plywood-products','Plywood for<br>every job.','See which brands offer marine, commercial, shuttering, flexible and decorative plywood, plus block board.','Explore plywood','commercial-plywood'],
    ['doors','Doors for<br>every room.','Flush, laminated, veneer, CNC, decorative, WPC and teak doors. Pick a type and see the brands.','Explore doors',null],
    ['laminates','Surfaces with<br>the right look.','Decorative laminates in woodgrain, solid and textured finishes for wardrobes, kitchens and tables.','Explore laminates',null],
] as [$hsSlug,$hsTitle,$hsText,$hsCta,$hsImage]){
    $hsGroup=findBy($categoryGroups,'slug',$hsSlug);
    if($hsGroup)$heroSlides[]=['group'=>$hsGroup,'title'=>$hsTitle,'text'=>$hsText,'cta'=>$hsCta,'photo'=>findBy($categories,'slug',$hsImage)?:$hsGroup];
}
$heroTotal=1+count($heroSlides);
$heroCtrl=function() use($heroTotal){ ?><div class="hs-ctrl"><button type="button" class="hs-arrow" data-hs-prev aria-label="Previous slide"><?=icon('chevron-left')?></button><span class="hs-dots"><?php for($n=0;$n<$heroTotal;$n++):?><button type="button" class="hs-dot<?=$n===0?' is-active':''?>" data-hs-dot="<?=$n?>" aria-label="Go to slide <?=$n+1?>"></button><?php endfor;?></span><button type="button" class="hs-arrow" data-hs-next aria-label="Next slide"><?=icon('chevron-right')?></button></div><?php };
?>
<section class="container store-intro home-intro">
    <aside class="shop-departments"><div class="department-heading"><?=icon('layers')?> Categories</div><?php foreach($categoryGroups as $group):?><a href="category-group.php?slug=<?=e($group['slug'])?>"><?=e($group['name'])?> <?=icon('chevron-right')?></a><?php endforeach;?><div class="department-help"><span>Looking for something specific?</span><a href="contact.php">Ask about a product <?=icon('arrow-right')?></a></div></aside>
    <div class="hs" data-hero-slider data-autoplay role="region" aria-roledescription="carousel" aria-label="Featured categories">
    <div class="hs-track">
    <div class="store-banner hs-slide is-active" role="group" aria-roledescription="slide" aria-label="1 of <?=$heroTotal?>"><div class="store-banner-copy"><span class="eyebrow">PLYWOOD DEALER IN NAGPUR · SINCE 1997</span><h1>Materials for <br>every space.</h1><p>From marine plywood and flush doors to laminates, veneers and kitchen hardware — everything for your furniture and interiors, from our shop in Gandhibagh. Choose a category, see the brands, then get a quote on WhatsApp.</p><a href="categories.php" class="btn">Explore Categories <?=icon('arrow-right')?></a></div><div class="store-banner-image"><img src="https://images.pexels.com/photos/7479035/pexels-photo-7479035.jpeg?auto=compress&cs=tinysrgb&w=1200&h=1000&fit=crop" alt="Plywood panels standing on edge, showing their layers" width="1000" height="850" fetchpriority="high"><span class="sheet-tag"><?=icon('layers')?><strong>Find your material.<small>Sheets, doors, laminates &amp; more.</small></strong></span><?php $heroCtrl();?></div></div>
    <?php foreach($heroSlides as $n=>$sl):$g=$sl['group'];$gb=count($g['brand_ids']??[]);?>
    <div class="store-banner hs-slide" role="group" aria-roledescription="slide" aria-label="<?=$n+2?> of <?=$heroTotal?>" aria-hidden="true"><div class="store-banner-copy"><span class="eyebrow"><?=e(mb_strtoupper($g['name']))?></span><h2><?=$sl['title']?></h2><p><?=e($sl['text'])?></p><a href="<?=e(categoryUrl($g))?>" class="btn"><?=e($sl['cta'])?> <?=icon('arrow-right')?></a><span class="banner-footnote">Get a free quote on WhatsApp.</span></div><div class="store-banner-image"><img src="<?=e($sl['photo']['image'])?>" alt="<?=e($sl['photo']['image_alt'])?>" width="1000" height="850" loading="lazy"><span class="sheet-tag"><?=icon($g['icon'])?><strong><?=e($g['name'])?><small><?=$gb?e(plural($gb,'brand')):'Ask for brands'?></small></strong></span><?php $heroCtrl();?></div></div>
    <?php endforeach;?>
    </div>
    </div>
</section>
<div class="trust-strip" aria-label="Catalogue at a glance"><div><?=icon('layers')?><p><strong><?=count($categoryGroups)?></strong><span>Material categories</span></p></div><?php if($hasProducts):?><div><?=icon('package')?><p><strong><?=count($products)?></strong><span>Products listed</span></p></div><?php else:?><div><?=icon('layout-grid')?><p><strong><?=count(leafCategories())?></strong><span>Types to choose from</span></p></div><?php endif;?><?php if($brands):?><div><?=icon('badge-check')?><p><strong><?=count($brands)?></strong><span>Brands available</span></p></div><?php endif;?><div><?=icon('calendar-check')?><p><strong><?=max(1,(int)date('Y')-(int)$site['established'])?> years</strong><span>in Gandhibagh</span></p></div></div>
<?php if($homeCategories):?><section class="container section home-category-icons"><div class="wire-section-heading"><span></span><h2>Shop by Category</h2><span></span></div>
<div class="bs cs" data-slider data-autoplay>
    <button type="button" class="bs-btn bs-prev" aria-label="Previous categories" disabled><?=icon('chevron-left')?></button>
    <div class="bs-track"><?php foreach($homeCategories as $group):$gb=count($group['brand_ids']??[]);?><a class="bs-item cs-tile" href="<?=e(categoryUrl($group))?>" aria-label="<?=e($group['name'])?> – view categories and brands"><img src="<?=e($group['image'])?>" alt="<?=e($group['image_alt'])?>" width="600" height="450" loading="lazy"><span class="cs-meta"><?=icon($group['icon'])?><strong><?=e($group['name'])?></strong><small><?=$gb?e(plural($gb,'brand')):'Ask for brands'?></small></span></a><?php endforeach;?></div>
    <button type="button" class="bs-btn bs-next" aria-label="Next categories"><?=icon('chevron-right')?></button>
</div>
</section><?php endif;?>
<?php if($homeBrands):?><div class="band-white"><section class="container section home-brands"><div class="wire-section-heading"><span></span><h2>Our Brands</h2><span></span></div>
<div class="bs" data-slider data-autoplay>
    <button type="button" class="bs-btn bs-prev" aria-label="Previous brands" disabled><?=icon('chevron-left')?></button>
    <div class="bs-track"><?php foreach(array_slice($homeBrands,0,18) as $brand):?><a class="bs-item" href="brand.php?slug=<?=e($brand['slug'])?>" title="<?=e($brand['name'])?>" aria-label="<?=e($brand['name'])?> – view brand"><?=brandMark($brand)?></a><?php endforeach;?></div>
    <button type="button" class="bs-btn bs-next" aria-label="Next brands"><?=icon('chevron-right')?></button>
</div>
</section></div><?php endif;?>
<?php // Director's Talk: text and photo are set in config/director.php.
$director=require 'config/director.php';
if($director['message']):$dtPhoto=$director['photo']!==''&&is_file(__DIR__.'/'.$director['photo'])?$director['photo']:'';?>
<section class="band band-dark dt" aria-labelledby="dt-title"><div class="container dt-in">
    <figure class="dt-photo">
        <?php if($dtPhoto):?><img src="<?=e(asset($dtPhoto))?>" alt="<?=e($director['name']?:$director['designation'])?>" width="800" height="1000" loading="lazy"><?php else:?><span class="dt-mark" aria-hidden="true">S<span>／</span></span><?php endif;?>
    </figure>
    <div class="dt-copy">
        <span class="band-eyebrow">Director’s Talk</span>
        <h2 id="dt-title"><?=e($director['heading'])?></h2>
        <blockquote><?php foreach($director['message'] as $paragraph):?><p><?=e($paragraph)?></p><?php endforeach;?></blockquote>
        <p class="dt-sign"><?php if($director['name']!==''):?><strong><?=e($director['name'])?></strong><?php endif;?><span><?=e($director['designation'])?></span></p>
    </div>
</div></section>
<?php endif;?>
<?php // Featured products: everything marked "Featured" in the admin (e.g. doors made to a customer's requirement). Products only, no categories.
require_once __DIR__.'/functions/featured.php';
$hpItems=featuredProducts($products);$hpText=featuredSettings();$hpSlide=count($hpItems)>4; // 5 or more: a slowly sliding carousel on every screen; on phones it always slides, one card at a time
if($hpItems):
    jsonLd(['@type'=>'ItemList','@id'=>$site['url'].'/#featured-products','name'=>'Featured materials at Saboo Plywood, Nagpur','itemListElement'=>array_map(fn($hp,$i)=>['@type'=>'ListItem','position'=>$i+1,'name'=>$hp['name'],'url'=>absoluteUrl('product.php?slug='.rawurlencode($hp['slug'])),'image'=>absoluteUrl($hp['image'])],$hpItems,array_keys($hpItems))]);
?>
<section class="container section hp" aria-labelledby="hp-title">
    <div class="pj-head hp-head">
        <div>
            <span class="eyebrow"><?=e($hpText['eyebrow'])?></span>
            <h2 id="hp-title"><?=e($hpText['heading'])?></h2>
            <?php if(trim($hpText['intro'])!==''):?><p><?=e($hpText['intro'])?></p><?php endif;?>
        </div>
        <a class="gd-all" href="products.php">View all materials <?=icon('arrow-right')?></a>
    </div>
    <div class="hp-slider hp-n<?=min(count($hpItems),4)?><?=$hpSlide?' hp-many':''?>" data-hp-slider data-speed="<?=(int)$hpText['speed']?>" role="region" aria-roledescription="carousel" aria-label="<?=e($hpText['heading'])?>">
        <ul class="product-grid hp-grid hp-track">
            <?php $hideWish=true;foreach($hpItems as $product):?>
            <li class="hp-item"><span class="hp-flag"><?=icon('sparkles')?> Featured</span><?php include 'includes/product-card.php';?></li>
            <?php endforeach;unset($hideWish);?>
        </ul>
        <div class="hp-dots" role="group" aria-label="Choose which materials to show"></div>
    </div>
</section>
<?php endif;?>
<?php // Completed client projects, typed into config/projects.php.
$workList=array_slice(completedProjects(),0,3);
if($workList):?>
<section class="container section pj" aria-labelledby="pj-title">
    <div class="pj-head">
        <div>
            <span class="eyebrow">OUR WORK</span>
            <h2 id="pj-title">Projects we’ve completed</h2>
            <p>Where we have worked and who we worked for: the client, the location and the materials supplied on each project.</p>
        </div>
        <a class="gd-all" href="projects.php">All projects <?=icon('arrow-right')?></a>
    </div>
    <?php include 'includes/project-features.php';?>
</section>
<?php endif;?>
<?php if($homeBlogs):?><section class="container section gd" aria-labelledby="gd-title">
    <div class="gd-head">
        <div><span class="eyebrow">GUIDES &amp; ADVICE</span><h2 id="gd-title">Plywood buying guides</h2></div>
        <a class="gd-all" href="blog.php">View all articles <?=icon('arrow-right')?></a>
    </div>
    <div class="gd-grid">
    <?php foreach($homeBlogs as $post):$href='blog-post.php?slug='.rawurlencode($post['slug']);?>
        <article class="gd-card">
            <div class="gd-media"><img src="<?=e($post['image'])?>" alt="<?=e($post['image_alt'])?>" width="640" height="400" loading="lazy"></div>
            <div class="gd-body">
                <?php if(($post['topic']??'')!==''):?><span class="gd-tag"><?=e($post['topic'])?></span><?php endif;?>
                <h3><a href="<?=e($href)?>"><?=e($post['title'])?></a></h3>
                <?php if(($post['excerpt']??'')!==''):?><p><?=e($post['excerpt'])?></p><?php endif;?>
                <div class="gd-foot"><span><?=e($post['date']??'')?><?=!empty($post['reading'])?' · '.e($post['reading']):''?></span><span class="gd-read">Read article <?=icon('arrow-right')?></span></div>
            </div>
        </article>
    <?php endforeach;?>
    </div>
</section><?php endif;?>
<?php include 'includes/google-reviews.php';?>
<?php $homeFaqs=[
    'Is everything listed in stock?'=>'Listings show what we can supply and discuss. Stock changes, so we confirm brand, specification and availability with you before you order.',
    'How do I get a price?'=>$hasProducts?'Open any product, pick your size and quantity, and send the request on WhatsApp — or contact us with the product name, quantity and delivery location.':'Pick a category and brand, then message us on WhatsApp or use the contact form with the thickness, size, quantity and delivery location. We confirm the price in your quote.',
    'Where is Saboo Plywood located?'=>'Our shop is at '.$site['address'].'.',
    'Why are prices not shown?'=>'Plywood and board rates change often and depend on brand, thickness, size and quantity, so we confirm the current price in your quote.',
    'Which brands do you offer?'=>'We list plywood, laminates, MDF and furniture hardware from brands such as CenturyPly, Greenply, Kitply, Greenlam and Hettich. Ask us on WhatsApp about the range and availability of a specific brand.',
    'What should I include in a quote request?'=>'The product type, thickness, sheet size, quantity and your delivery location. A photo or drawing of the job helps us suggest the right option.',
    'Can I order on the website?'=>$hasProducts?'You can add products to your quote list and send it as a quote request. We then confirm availability and price with you on WhatsApp or by phone. There is no online payment on the site.':'Pick a category and brand, then send your requirement on WhatsApp or the contact form. We confirm brands, availability and price with you, then share a quote. There is no online payment on the site.',
    'What sizes and thicknesses are available?'=>$hasProducts?'Most plywood is sold as 8×4 ft sheets in a range of thicknesses. Each product page shows the sizes and thicknesses listed, and we confirm exact availability with you.':'Most plywood is sold as 8×4 ft sheets in a range of thicknesses. Tell us what you need and we confirm the sizes, thicknesses and availability for the brand you choose.',
    'Which plywood suits kitchens and bathrooms?'=>'Marine plywood is made to handle moisture better, so it is often chosen for kitchens, bathrooms and damp areas. Commercial plywood suits general indoor furniture, and shuttering plywood is for construction formwork.',
    'Do you have laminates, doors and hardware too?'=>'Yes. Along with plywood we list doors, laminates, veneers, MDF boards and furniture hardware. Browse the categories, or ask us on WhatsApp if you cannot find something.',
    'Can you help me choose?'=>'Yes. Share where the material will be used, plus dimensions and finish. We’ll suggest suitable options; for structural or load-bearing use, also confirm with the manufacturer or a qualified professional.',
];
if(array_filter($products,fn($p)=>!empty($p['price_text'])))unset($homeFaqs['Why are prices not shown?']); // only true while no product carries a price
jsonLd(faqSchema($homeFaqs));
$hqCols=array_chunk($homeFaqs,(int)ceil(count($homeFaqs)/2),true);?>
<section class="container section hq" aria-labelledby="hq-title">
    <div class="hq-top">
        <div>
            <span class="eyebrow">HELP WITH YOUR ENQUIRY</span>
            <h2 id="hq-title">Questions before you order?</h2>
            <p>Quick answers on stock, pricing, sizes and choosing the right board. Still unsure? Message us and we will help.</p>
        </div>
    </div>
    <ul class="hq-facts" aria-label="At a glance">
        <li><?=icon('message-circle')?> Quotes on WhatsApp or phone</li>
        <li><?=icon('badge-check')?> Availability confirmed before you order</li>
        <li><?=icon('headphones')?> Help choosing the right board</li>
    </ul>
    <div class="hq-cols">
    <?php foreach($hqCols as $col):?>
        <div class="faq-list hq-list"><?php foreach($col as $q=>$a):?><details><summary><?=e($q)?><span><?=icon('plus')?></span></summary><p><?=e($a)?></p></details><?php endforeach;?></div>
    <?php endforeach;?>
    </div>
</section>
<?php pageEnd();?>
