<?php require 'functions/helpers.php';pageStart('About Us – Plywood, Doors & Interior Materials','Saboo Plywood brings plywood, block board, doors, laminates, veneers and hardware together in one place. Find the right brand and get a quote without the back-and-forth.'); ?>
<div class="container utility-breadcrumb"><?php $crumbs=['About Us'=>''];include 'includes/breadcrumb.php';?></div>
<section class="container about-story-hero"><div><span class="eyebrow">ABOUT SABOO PLYWOOD</span><h1>Everything for your<br>interiors, from the<br>sheet up.</h1><p>Saboo Plywood brings plywood, doors, laminates, veneers and hardware together, so you can compare options and get a quote without the back-and-forth.</p><a class="btn" href="categories.php"><?=$hasProducts?'Explore our products':'Explore our categories'?> <?=icon('arrow-right')?></a></div><figure><img src="<?=e($products[0]['image']??mediaUrl(''))?>" alt="Layered plywood sheets stacked for furniture and interiors" width="1000" height="1100" fetchpriority="high"></figure></section>
<section class="container section about-purpose"><div><span class="eyebrow">WHAT WE DO</span><h2>Choosing materials, made simpler.</h2></div><div><p>Our catalogue puts plywood, doors, laminates, veneer, cement board, hardware and more in one place, so you can see which brands offer what before you ask for a quote.</p><p>Browse a category, pick the brand you prefer and send us your requirement. We confirm the exact make, specification, price and availability with you before anything is ordered.</p><a class="text-link" href="contact.php">Discuss your requirements <?=icon('arrow-up-right')?></a></div></section>
<section class="about-audience-section"><div class="container section"><?php sectionHead('WHO THIS CATALOGUE IS FOR','Whatever you’re building, start here.');?><div class="audience-cards"><?php foreach(['house'=>['Homeowners','Find the right boards, doors and finishes for furniture and home renovations.'],'hammer'=>['Carpenters & makers','Find the right board and brand, then confirm sizes and thicknesses with us before you cut.'],'hard-hat'=>['Contractors','Put together a clear material list for site work and fit-outs.'],'clipboard-list'=>['Project buyers','Send your list of materials and quantities in one go and get a quote.']]as $ic=>[$title,$desc]):?><article><?=icon($ic)?><h3><?=$title?></h3><p><?=$desc?></p></article><?php endforeach;?></div></div></section>
<section class="container section about-flow" aria-labelledby="af-title"><div class="af">
    <div class="af-head">
        <div><span class="eyebrow">A CLEARER WAY TO ENQUIRE</span><h2 id="af-title">From choosing a material to getting your quote.</h2><p>Three quick steps and your requirement is ready to send.</p></div>
        <a class="btn af-btn" href="categories.php"><?=$hasProducts?'Find your product':'Find your category'?> <?=icon('arrow-right')?></a>
    </div>
    <ol class="af-steps"><?php $step=0;foreach([
        'Browse & choose'=>['search','Choose a category and see which brands offer it.'],
        'Share your requirement'=>['clipboard-list','Tell us the brand, thickness, size and quantity you need.'],
        'Request your quote'=>['message-circle','Send the selection on WhatsApp to confirm pricing and availability.'],
    ] as $title=>[$mark,$desc]):$step++;?>
        <li><span class="af-mark" aria-hidden="true"><?=icon($mark)?></span><div><span class="af-no">STEP <?=str_pad((string)$step,2,'0',STR_PAD_LEFT)?></span><h3><?=e($title)?></h3><p><?=e($desc)?></p></div></li>
    <?php endforeach;?></ol>
</div></section>
<section class="container about-category-section"><?php sectionHead('EXPLORE THE CATALOGUE','Find your product type','categories.php','View all');?><div class="category-chips"><?php foreach(leafCategories() as $c):?><a href="<?=e(categoryUrl($c))?>"><?=e($c['name'])?> <?=icon('arrow-up-right')?></a><?php endforeach;?></div></section>
<?php pageEnd();?>
