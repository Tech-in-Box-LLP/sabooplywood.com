<?php
require 'functions/helpers.php';
$entry=findBy($brands,'slug',is_string($_GET['slug']??null)?$_GET['slug']:'');
if(!$entry)notFound('Brand');
$items=array_values(array_filter($products,fn($p)=>$p['brand_id']===$entry['id']));
$itemCategoryIds=array_column($items,'category_id');
pageStart($entry['meta_title']?:$entry['name'].' Collection',$entry['meta_description']?:'Compare '.$entry['name'].' products, thicknesses and sizes at Saboo Plywood. Confirm brand availability before ordering.','?slug='.rawurlencode($entry['slug']),$items[0]['image']??'');
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Brands'=>'brands.php',$entry['name']=>''];include 'includes/breadcrumb.php';?></div>
<?php $collectionKind='brand';include 'includes/collection-hero.php';?>
<div class="container"><div class="catalogue-disclosure brand-availability-note"><?=icon('info')?><p>Confirm current product availability and specifications with us before ordering.</p></div></div>
<?php if($items):?><section class="container collection-shortcuts brand-type-shortcuts"><div><span class="eyebrow">EXPLORE THIS BRAND</span><h2>Browse by type</h2></div><nav aria-label="Filter brand collection by type"><a class="<?=empty($_GET['category'])?'selected':''?>" href="brand.php?slug=<?=e($entry['slug'])?>#catalogue">All types</a><?php foreach($categories as $c):if(in_array($c['id'],$itemCategoryIds,true)):?><a class="<?=((int)($_GET['category']??0)===$c['id'])?'selected':''?>" href="brand.php?<?=e(http_build_query(['slug'=>$entry['slug'],'category'=>$c['id']]))?>#catalogue"><?=e($c['name'])?></a><?php endif;endforeach;?></nav></section><?php endif;?>
<section class="container collection-product-section"><?php catalogue($items,['slug'=>$entry['slug'],'scope'=>'brand']);?></section>
<section class="container support-ribbon"><div class="support-ribbon-icon"><?=icon('message-circle')?></div><div><h2>Looking for a specific <?=e($entry['name'])?> product?</h2><p>Share your preferred thickness, size and quantity.</p></div><a class="btn btn-outline" href="contact.php">Ask about a product <?=icon('arrow-up-right')?></a></section>
<?php $otherBrands=array_values(array_filter($brands,fn($b)=>$b['id']!==$entry['id']));if($otherBrands):?><section class="container related-brand-section"><?php sectionHead('EXPLORE MORE OPTIONS','Other brands','brands.php','All brands');?><div class="collection-brand-links"><?php foreach($otherBrands as $otherBrand):?><a href="brand.php?slug=<?=e($otherBrand['slug'])?>"><?=brandMark($otherBrand)?><span>Explore collection <?=icon('arrow-right')?></span></a><?php endforeach;?></div></section><?php endif;?>
<?php pageEnd();?>
