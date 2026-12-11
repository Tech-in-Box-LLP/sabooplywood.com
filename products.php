<?php
require 'functions/helpers.php';
if(!$hasProducts){header('Location: categories.php',true,301);exit;} // no products listed: the site is a category and brand directory
pageStart('All Products – Plywood, Doors, Laminates & More','Shop marine and commercial plywood, block board, doors, laminates, veneers, cement board, MDF, HDHMR and kitchen hardware. Filter by type and thickness, see price ranges and request a quote.');
?>
<section class="container page-hero compact-hero">
    <?php $crumbs=['Products'=>''];include 'includes/breadcrumb.php';?>
    <span class="eyebrow">SABOO PLYWOOD CATALOGUE</span>
    <h1>Explore all products</h1>
    <p>Browse our product range by category, compare available options and enquire for a quote.</p>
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
