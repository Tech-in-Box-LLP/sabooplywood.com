<?php
require 'functions/helpers.php';
pageStart('All Products','Browse plywood, doors, laminates, veneer, cement board, hardware and interior panels. Review product details and request current pricing from Saboo Plywood.');
?>
<section class="container page-hero compact-hero">
    <?php $crumbs=['Products'=>''];include 'includes/breadcrumb.php';?>
    <span class="eyebrow">SABOO PLYWOOD CATALOGUE</span>
    <h1>Explore all products</h1>
    <p>Browse our product range by category, compare available options and enquire for a quote.</p>
    <?php if(hasSamples($products)):?><p class="sample-note">Includes illustrative listings · Confirm specifications, brands and availability before ordering.</p><?php endif;?>
</section>
<?php if($categoryGroups):?>
<section class="container category-strip" aria-label="Browse by category">
    <?php foreach($categoryGroups as $group):?>
        <a href="<?=e(categoryUrl($group))?>"><img src="<?=e($group['image'])?>" alt="" width="96" height="96" loading="lazy"><span><strong><?=e($group['name'])?></strong><small><?=plural(count(productsIn($group)),'product')?></small></span></a>
    <?php endforeach;?>
</section>
<?php endif;?>
<section class="container section pt-0"><?php catalogue($products);?></section>
<?php pageEnd();?>
