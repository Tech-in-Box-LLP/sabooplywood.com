<?php
require 'functions/helpers.php';
pageStart('Product Categories – Plywood, Doors, Laminates','Browse every category at Saboo Plywood: marine, commercial and decorative plywood, doors, laminates, veneers, cement board, HDHMR, MDF and kitchen hardware.');
$subCount=array_sum(array_map(fn($g)=>count($g['items']),$categoryGroups));
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Categories'=>''];include 'includes/breadcrumb.php';?></div>
<section class="container category-directory-intro">
    <span class="eyebrow">BROWSE OUR RANGE</span>
    <h1>Categories &amp; subcategories</h1>
    <p><?=plural(count($categoryGroups),'category','categories')?>, <?=plural($subCount,'subcategory','subcategories')?> and <?=plural(count($brands),'brand')?>. Choose a type to see which brands offer it.</p>
    <label class="directory-search"><?=icon('search')?><input id="category-search" type="search" placeholder="Find a category…" aria-label="Find a category" autocomplete="off"></label>
    <?php if(count($categoryGroups)>1):?><nav class="category-jump" aria-label="Jump to a category"><?php foreach($categoryGroups as $group):?><a href="#<?=e($group['slug'])?>"><?=icon($group['icon'])?><?=e($group['name'])?></a><?php endforeach;?></nav><?php endif;?>
</section>

<div class="container category-sections">
    <?php foreach($categoryGroups as $group): $total=count($group['brand_ids']??[]); ?>
        <section class="category-section" id="<?=e($group['slug'])?>" data-category-group="<?=e(mb_strtolower($group['name']))?>">
            <header class="category-section-head">
                <img src="<?=e($group['image'])?>" alt="<?=e($group['image_alt'])?>" width="320" height="220" loading="lazy">
                <div>
                    <h2><a href="<?=e(categoryUrl($group))?>"><?=e($group['name'])?></a></h2>
                    <?php if($group['description']!==''):?><p><?=e($group['description'])?></p><?php endif;?>
                    <span><?=$group['items']?plural(count($group['items']),'subcategory','subcategories').' · ':''?><?=plural($total,'product')?></span>
                </div>
                <a class="btn btn-outline" href="<?=e(categoryUrl($group))?>">View all <?=icon('arrow-right')?></a>
            </header>
            <?php if($group['items']):?>
                <div class="category-sub-cards">
                    <?php foreach($group['items'] as $item):?>
                        <a href="<?=e(categoryUrl($item))?>" data-category="<?=e(mb_strtolower($item['name']))?>">
                            <img src="<?=e($item['image'])?>" alt="<?=e($item['image_alt'])?>" width="360" height="240" loading="lazy">
                            <span><strong><?=e($item['name'])?></strong><small><?=count($item['brand_ids']??[])?plural(count($item['brand_ids']),'brand'):'On request'?></small></span>
                        </a>
                    <?php endforeach;?>
                </div>
            <?php endif;?>
        </section>
    <?php endforeach; ?>
    <div id="categories-empty" class="empty-state" <?=$categoryGroups?'hidden':''?>><?=icon('search')?><h2>No matching categories</h2><p>Try another name, or browse all products.</p></div>
</div>

<section class="container category-note"><div><?=icon('info')?><p>Can’t find what you’re looking for? Tell us your requirement and we’ll help you choose.</p></div><a class="btn" href="<?=$hasProducts?'products.php':'contact.php'?>"><?=$hasProducts?'Browse all products':'Tell us what you need'?> <?=icon('arrow-right')?></a></section>
<?php pageEnd();?>
