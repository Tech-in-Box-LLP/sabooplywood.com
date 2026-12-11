<?php
require 'functions/helpers.php';
pageStart('Plywood, Doors, Laminates & Interior Boards','Saboo Plywood supplies marine and commercial plywood, block board, doors, laminates, veneers, HDHMR, MDF and kitchen hardware. Choose a category, see the brands and get a quote on WhatsApp.');
jsonLd(['@type'=>'WebSite','@id'=>$site['url'].'/#website','url'=>$site['url'],'name'=>$site['name'],'potentialAction'=>['@type'=>'SearchAction','target'=>$site['url'].($hasProducts?'/products.php':'/search.php').'?q={search_term_string}','query-input'=>'required name=search_term_string']]);
// Everything below comes from the admin: "Feature on homepage" and "Show on homepage".
$featured=array_slice(array_values(array_filter($products,fn($p)=>$p['is_featured'])),0,8) ?: array_slice($products,0,4);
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
    <div class="store-banner hs-slide is-active" role="group" aria-roledescription="slide" aria-label="1 of <?=$heroTotal?>"><div class="store-banner-copy"><span class="eyebrow">SABOO PLYWOOD</span><h1>Materials for<br>every space.</h1><p>From marine plywood and flush doors to laminates, veneers and kitchen hardware — everything for your furniture and interiors, in one place. Choose a category, see the brands, then get a quote on WhatsApp.</p><a href="categories.php" class="btn">Explore Categories <?=icon('arrow-right')?></a><span class="banner-footnote">Get a free quote on WhatsApp.</span></div><div class="store-banner-image"><img src="https://images.unsplash.com/photo-1690768162439-7ca7a1813038?auto=format&fit=crop&w=1000&q=90" alt="Stacked plywood sheet edges showing layered construction" width="1000" height="850" fetchpriority="high"><span class="sheet-tag"><?=icon('layers')?><strong>Find your material.<small>Sheets, doors, laminates &amp; more.</small></strong></span><?php $heroCtrl();?></div></div>
    <?php foreach($heroSlides as $n=>$sl):$g=$sl['group'];$gb=count($g['brand_ids']??[]);?>
    <div class="store-banner hs-slide" role="group" aria-roledescription="slide" aria-label="<?=$n+2?> of <?=$heroTotal?>" aria-hidden="true"><div class="store-banner-copy"><span class="eyebrow"><?=e(mb_strtoupper($g['name']))?></span><h2><?=$sl['title']?></h2><p><?=e($sl['text'])?></p><a href="<?=e(categoryUrl($g))?>" class="btn"><?=e($sl['cta'])?> <?=icon('arrow-right')?></a><span class="banner-footnote">Get a free quote on WhatsApp.</span></div><div class="store-banner-image"><img src="<?=e($sl['photo']['image'])?>" alt="<?=e($sl['photo']['image_alt'])?>" width="1000" height="850" loading="lazy"><span class="sheet-tag"><?=icon($g['icon'])?><strong><?=e($g['name'])?><small><?=$gb?e(plural($gb,'brand')):'Ask for brands'?></small></strong></span><?php $heroCtrl();?></div></div>
    <?php endforeach;?>
    </div>
    </div>
</section>
<div class="trust-strip" aria-label="Catalogue at a glance"><div><?=icon('layers')?><p><strong><?=count($categoryGroups)?></strong><span>Material categories</span></p></div><?php if($hasProducts):?><div><?=icon('package')?><p><strong><?=count($products)?></strong><span>Products listed</span></p></div><?php else:?><div><?=icon('layout-grid')?><p><strong><?=count(leafCategories())?></strong><span>Types to choose from</span></p></div><?php endif;?><div><?=icon('badge-check')?><p><strong><?=count($brands)?></strong><span>Brands available</span></p></div><div><?=icon('message-circle')?><p><strong>Quick</strong><span>Quotes on enquiry</span></p></div></div>
<?php if($homeCategories):?><section class="container section home-category-icons"><div class="wire-section-heading"><span></span><h2>Shop by Category</h2><span></span></div>
<div class="bs cs" data-slider data-autoplay>
    <button type="button" class="bs-btn bs-prev" aria-label="Previous categories" disabled><?=icon('chevron-left')?></button>
    <div class="bs-track"><?php foreach($homeCategories as $group):$gb=count($group['brand_ids']??[]);?><a class="bs-item cs-tile" href="<?=e(categoryUrl($group))?>" aria-label="<?=e($group['name'])?> – view categories and brands"><img src="<?=e($group['image'])?>" alt="<?=e($group['image_alt'])?>" width="600" height="450" loading="lazy"><span class="cs-meta"><?=icon($group['icon'])?><strong><?=e($group['name'])?></strong><small><?=$gb?e(plural($gb,'brand')):'Ask for brands'?></small></span></a><?php endforeach;?></div>
    <button type="button" class="bs-btn bs-next" aria-label="Next categories"><?=icon('chevron-right')?></button>
</div>
</section><?php endif;?>
<?php if($featured):?><section class="container section home-products"><div class="wire-section-heading"><span></span><h2>Featured Products</h2><span></span></div><div class="product-grid"><?php renderProducts($featured);?></div><div class="home-section-action"><a class="btn btn-outline" href="products.php">View all products <?=icon('arrow-right')?></a></div></section><?php endif;?>
<?php if($homeBrands):?><div class="band-white"><section class="container section home-brands"><div class="wire-section-heading"><span></span><h2>Our Brands</h2><span></span></div>
<div class="bs" data-slider data-autoplay>
    <button type="button" class="bs-btn bs-prev" aria-label="Previous brands" disabled><?=icon('chevron-left')?></button>
    <div class="bs-track"><?php foreach(array_slice($homeBrands,0,18) as $brand):?><a class="bs-item" href="brand.php?slug=<?=e($brand['slug'])?>" title="<?=e($brand['name'])?>" aria-label="<?=e($brand['name'])?> – view brand"><?=brandMark($brand)?></a><?php endforeach;?></div>
    <button type="button" class="bs-btn bs-next" aria-label="Next brands"><?=icon('chevron-right')?></button>
</div>
</section></div><?php endif;?>
<section class="band band-dark" aria-labelledby="band-quote-title"><div class="container band-in">
    <div class="band-copy"><span class="band-eyebrow">Get a quote</span><h2 id="band-quote-title">Know what you need? Send it on WhatsApp.</h2><p>Share the category, brand, thickness, size and quantity. We reply with current pricing and availability.</p></div>
    <div class="band-actions"><?php whatsappButton('Get a quote on WhatsApp','Hello Saboo Plywood, I would like a quote. Category, brand, thickness, size and quantity: ','sf-btn sf-btn-wa');?><a class="sf-btn sf-btn-ghost" href="contact.php"><?=icon('send')?> Use the enquiry form</a></div>
</div></section>
<?php $homeIdeas=projectIdeas();?>
<section class="container section pj" aria-labelledby="pj-title">
    <div class="pj-head">
        <div>
            <span class="eyebrow">PROJECT INSPIRATION</span>
            <h2 id="pj-title">Ideas for every space you’re building</h2>
            <p>See where plywood, laminates and fittings go, from wardrobes and kitchens to bathrooms and wall details. Pick an idea and compare the right materials.</p>
        </div>
        <a class="gd-all" href="projects.php">All project ideas <?=icon('arrow-right')?></a>
    </div>
    <div class="pj-grid">
    <?php foreach($homeIdeas as $idea):?>
        <a class="pj-card" href="<?=e($idea['link'])?>">
            <img src="<?=e($idea['image'])?>" alt="<?=e($idea['alt'])?>" width="1000" height="760" loading="lazy">
            <div class="pj-body">
                <ul class="pj-mats"><?php foreach($idea['materials'] as $m):?><li><?=e($m)?></li><?php endforeach;?></ul>
                <h3><?=e($idea['title'])?></h3>
                <p><?=e($idea['text'])?></p>
                <span class="pj-go">Explore materials <?=icon('arrow-right')?></span>
            </div>
        </a>
    <?php endforeach;?>
    </div>
    <div class="pj-cta">
        <div><strong>Have a project in mind?</strong><span>Share the application, sheet size and approximate quantity and we’ll suggest suitable materials.</span></div>
        <div class="pj-cta-actions">
            <?php whatsappButton('Ask on WhatsApp','Hello Saboo Plywood, I am planning a project and would like help choosing materials.','btn btn-wa');?>
            <a class="btn btn-outline" href="contact.php">Talk to us</a>
        </div>
    </div>
</section>
<?php $rv=loadReviews();if($rv['reviews']):?>
<section class="container section rv-section" aria-labelledby="rv-title">
    <div class="wire-section-heading"><span></span><h2 id="rv-title">What our customers say</h2><span></span></div>
    <div class="rv-summary">
        <strong class="rv-score"><?=e(number_format($rv['rating'],1))?></strong>
        <?=reviewStars($rv['rating'],'rv-stars rv-stars-lg')?>
        <?php $rvCount='Based on '.plural($rv['count'],$rv['source'].' review');?>
        <?php if($rv['profile_url']):?><a class="rv-count" href="<?=e($rv['profile_url'])?>" target="_blank" rel="noopener"><?=e($rvCount)?></a><?php else:?><span class="rv-count"><?=e($rvCount)?></span><?php endif;?>
        <?php if($rv['write_url']):?><a class="btn btn-outline rv-write" href="<?=e($rv['write_url'])?>" target="_blank" rel="noopener">Write a review</a><?php endif;?>
    </div>
    <div class="bs rv" data-slider>
        <button type="button" class="bs-btn bs-prev" aria-label="Previous reviews" disabled><?=icon('chevron-left')?></button>
        <div class="bs-track"><?php foreach($rv['reviews'] as $r):?>
            <article class="bs-item rv-card">
                <header class="rv-top">
                    <span class="rv-avatar" style="--h:<?=reviewHue($r['name'])?>" aria-hidden="true"><?=e(mb_strtoupper(mb_substr($r['name'],0,1)))?></span>
                    <div class="rv-who"><strong><?=e($r['name'])?></strong><?php if($age=reviewAge($r['date'])):?><small><?=e($age)?></small><?php endif;?></div>
                    <?php if($r['source']==='google'):?><span class="rv-g" title="Posted on Google"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6.1 29.3 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg><span class="sr-only">Posted on Google</span></span><?php endif;?>
                </header>
                <?=reviewStars($r['rating'])?>
                <p class="rv-text"><?=nl2br(e($r['text']))?></p>
                <button type="button" class="rv-more" hidden aria-expanded="false">Read more</button>
            </article>
        <?php endforeach;?></div>
        <button type="button" class="bs-btn bs-next" aria-label="Next reviews"><?=icon('chevron-right')?></button>
    </div>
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
<?php $bandPhone=!empty($site['phone'])?preg_replace('/[^+0-9]/','',$site['phone']):'';?>
<section class="band band-sand" aria-labelledby="band-help-title"><div class="container band-in">
    <div class="band-copy"><span class="band-eyebrow">Need a hand?</span><h2 id="band-help-title">Not sure which brand or category?</h2><p>Tell us the room, how it will be used and roughly how much you need. We will suggest a suitable category and the brands that offer it.</p></div>
    <div class="band-actions"><?php whatsappButton('Ask us on WhatsApp','Hello Saboo Plywood, I am not sure which brand or category to choose. My requirement: ','btn btn-wa');?><?php if($bandPhone):?><a class="btn btn-outline" href="tel:<?=e($bandPhone)?>"><?=icon('phone')?> Call <?=e($site['phone'])?></a><?php else:?><a class="btn btn-outline" href="contact.php"><?=icon('send')?> Send an enquiry</a><?php endif;?></div>
</div></section>
<?php $homeFaqs=[
    'Is everything listed in stock?'=>'Listings show what we can supply and discuss. Stock changes, so we confirm brand, specification and availability with you before you order.',
    'How do I get a price?'=>$hasProducts?'Open any product, pick your size and quantity, and send the request on WhatsApp — or contact us with the product name, quantity and delivery location.':'Pick a category and brand, then message us on WhatsApp or use the contact form with the thickness, size, quantity and delivery location. We confirm the price in your quote.',
    'Are the prices shown final?'=>$hasProducts?'Prices on the site are indicative ranges to help you compare. The final price depends on brand, thickness, size, quantity and current rates, and we confirm it in your quote.':'Prices depend on the brand, thickness, size, quantity and current rates, so we confirm them in your quote. Message us on WhatsApp for current pricing.',
    'Which brands do you offer?'=>'We list plywood, laminates, MDF and furniture hardware from brands such as CenturyPly, Greenply, Kitply, Greenlam and Hettich. Ask us on WhatsApp about the range and availability of a specific brand.',
    'What should I include in a quote request?'=>'The product type, thickness, sheet size, quantity and your delivery location. A photo or drawing of the job helps us suggest the right option.',
    'Can I order on the website?'=>$hasProducts?'You can add products to your cart and send it as a quote request. We then confirm availability and price with you on WhatsApp or by phone. There is no online payment on the site.':'Pick a category and brand, then send your requirement on WhatsApp or the contact form. We confirm brands, availability and price with you, then share a quote. There is no online payment on the site.',
    'What sizes and thicknesses are available?'=>$hasProducts?'Most plywood is sold as 8×4 ft sheets in a range of thicknesses. Each product page shows the sizes and thicknesses listed, and we confirm exact availability with you.':'Most plywood is sold as 8×4 ft sheets in a range of thicknesses. Tell us what you need and we confirm the sizes, thicknesses and availability for the brand you choose.',
    'Which plywood suits kitchens and bathrooms?'=>'Marine plywood is made to handle moisture better, so it is often chosen for kitchens, bathrooms and damp areas. Commercial plywood suits general indoor furniture, and shuttering plywood is for construction formwork.',
    'Do you have laminates, doors and hardware too?'=>'Yes. Along with plywood we list doors, laminates, veneers, MDF boards and furniture hardware. Browse the categories, or ask us on WhatsApp if you cannot find something.',
    'Can you help me choose?'=>'Yes. Share where the material will be used, plus dimensions and finish. We’ll suggest suitable options; for structural or load-bearing use, also confirm with the manufacturer or a qualified professional.',
];
if(!$hasProducts)unset($homeFaqs['Are the prices shown final?']); // no prices are listed, and "How do I get a price?" already covers it
jsonLd(faqSchema($homeFaqs));
$hqCols=array_chunk($homeFaqs,(int)ceil(count($homeFaqs)/2),true);?>
<section class="container section hq" aria-labelledby="hq-title">
    <div class="hq-top">
        <div>
            <span class="eyebrow">HELP WITH YOUR ENQUIRY</span>
            <h2 id="hq-title">Questions before you order?</h2>
            <p>Quick answers on stock, pricing, sizes and choosing the right board. Still unsure? Message us and we will help.</p>
        </div>
        <div class="hq-actions">
            <?php whatsappButton('Ask on WhatsApp','Hello Saboo Plywood, I have a question before I order.','btn btn-wa');?>
            <a class="btn btn-outline" href="contact.php">Send a message</a>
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
