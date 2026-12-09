<?php
require 'functions/helpers.php';
$slug=is_string($_GET['slug']??null)?$_GET['slug']:'';
$group=findBy($categoryGroups,'slug',$slug);
if(!$group){
    // A sub-category address typed here goes to its own page.
    $child=findBy($categories,'slug',$slug);
    if($child){header('Location: '.categoryUrl($child),true,302);exit;}
    notFound('Category');
}
$groupProducts=productsIn($group);
$groupBrandIds=array_unique(array_column($groupProducts,'brand_id'));
$groupBrands=array_values(array_filter($brands,fn($b)=>in_array($b['id'],$groupBrandIds,true)));
$intro=$group['description']?:'Explore our '.$group['name'].' range and enquire for current details.';
pageStart(
    $group['meta_title']?:$group['name'].' Products',
    $group['meta_description']?:'Browse '.$group['name'].' subcategories, product details and enquiry options at Saboo Plywood.',
    '?slug='.rawurlencode($group['slug']),
    $group['image']
);
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Categories'=>'categories.php',$group['name']=>''];include 'includes/breadcrumb.php';?></div>
<section class="category-group-hero"><div class="container category-group-hero-inner"><img src="<?=e($group['image'])?>" alt="<?=e($group['image_alt'])?>" width="540" height="410" fetchpriority="high"><div><span class="eyebrow">PRODUCT CATEGORY</span><h1><?=e($group['name'])?></h1><p><?=e($intro)?></p><a class="btn" href="contact.php">Ask about <?=e($group['name'])?> <?=icon('arrow-up-right')?></a></div></div></section>
<?php if($group['items']):?>
<section class="container section category-group-types"><div class="wire-section-heading"><span></span><h2><?=e($group['name'])?> Subcategories</h2><span></span></div><div class="category-subcategory-grid"><?php foreach($group['items'] as $item):$count=count(productsIn($item));?>
    <a class="category-subcategory-card" href="<?=e(categoryUrl($item))?>"><img src="<?=e($item['image'])?>" alt="<?=e($item['image_alt'])?>" width="800" height="520" loading="lazy"><span><?=e($item['name'])?><small><?=plural($count,'product')?></small></span></a>
<?php endforeach;?></div></section>
<?php endif;?>
<section class="container collection-product-section"><?php sectionHead('PRODUCTS',$group['name'].' products');catalogue($groupProducts,['slug'=>$group['slug']]);?></section>
<?php if($groupBrands):?><section class="container category-group-brands"><div class="wire-section-heading"><span></span><h2>Brands in this category</h2><span></span></div><div class="category-brand-strip"><?php foreach($groupBrands as $brand):?><a href="brand.php?slug=<?=e($brand['slug'])?>"><?=brandMark($brand)?></a><?php endforeach;?></div><p class="category-image-note">Confirm current brand availability with us.</p></section><?php endif;?>
<section class="container section category-group-faq"><div class="wire-section-heading"><span></span><h2>FAQs</h2><span></span></div><div class="faq-list"><?php foreach(['How do I find a product in this category?'=>'Choose a subcategory or use the filters above, then open a product for its details.','Are all products in stock?'=>'The catalogue does not confirm stock. Contact us for current brands, products and availability.','How do I check product suitability?'=>'Ask for the current manufacturer specifications and confirm the product meets your project requirements.'] as $question=>$answer):?><details><summary><?=e($question)?><span><?=icon('plus')?></span></summary><p><?=e($answer)?></p></details><?php endforeach;?></div></section>
<?php pageEnd();?>
