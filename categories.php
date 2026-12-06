<?php
require 'functions/helpers.php';
pageStart('Product Categories','Browse plywood, doors, laminates, veneer, boards and other product categories at Saboo Plywood.');
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Categories'=>''];include 'includes/breadcrumb.php';?></div>
<section class="container category-directory-intro"><span class="eyebrow">BROWSE OUR RANGE</span><h1>Categories & subcategories</h1><p>Choose a category to explore its product types. Product details, brands and availability can be confirmed with us.</p></section>
<section class="container category-tree" aria-label="Product categories">
    <?php foreach($categoryGroups as $group): ?>
        <section class="category-tree-group" id="<?=e($group['slug'])?>">
            <div class="category-tree-heading"><div><span class="eyebrow">PRODUCT CATEGORY</span><h2><a href="category-group.php?slug=<?=e($group['slug'])?>"><?=e($group['name'])?></a></h2></div><span class="category-item-count"><?=count($group['items'])?> <?=count($group['items'])===1?'subcategory':'subcategories'?></span></div>
            <p><?=e($group['description'])?></p>
            <div class="category-tree-items">
                <?php foreach($group['items'] as $item):
                    $href=isset($item['catalogue_slug'])?'category.php?slug='.$item['catalogue_slug']:'category-item.php?slug='.$item['slug'];
                ?>
                    <a href="<?=e($href)?>"><span><?=e($item['name'])?></span><?=icon('arrow-up-right')?></a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</section>
<section class="container category-note"><div><?=icon('info')?><p>Explore products in every listed subcategory. Photos and descriptions are illustrative; confirm the exact product, brand, specifications, price and availability with us.</p></div><a class="btn" href="products.php">Browse all products <?=icon('arrow-right')?></a></section>
<?php pageEnd();?>
