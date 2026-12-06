<?php
require 'functions/helpers.php';
$entry=findBy($brands,'slug',is_string($_GET['slug']??null)?$_GET['slug']:'');if(!$entry)notFound('Brand');
$items=array_values(array_filter($products,fn($p)=>$p['brand_id']===$entry['id']));
pageStart($entry['name'].' Plywood Collection','Compare sample '.$entry['name'].' plywood thicknesses and sheet sizes at Saboo Plywood. Confirm brand availability before ordering.','?slug='.rawurlencode($entry['slug']));
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Brands'=>'brands.php',$entry['name']=>''];include 'includes/breadcrumb.php';?></div>
<?php $collectionKind='brand';include 'includes/collection-hero.php';?>
<div class="container"><div class="catalogue-disclosure brand-availability-note"><?=icon('info')?><p>Illustrative brand collection. Product availability, specifications and official dealership status are not confirmed.</p></div></div>
<section class="container collection-shortcuts brand-type-shortcuts"><div><span class="eyebrow">EXPLORE THIS BRAND</span><h2>Browse by plywood type</h2></div><nav aria-label="Filter brand collection by plywood type"><a class="<?=empty($_GET['category'])?'selected':''?>" href="brand.php?slug=<?=e($entry['slug'])?>#catalogue">All types</a><?php foreach($categories as $c):if(in_array($c['id'],array_column($items,'category_id'))):?><a class="<?=((int)($_GET['category']??0)===$c['id'])?'selected':''?>" href="brand.php?<?=e(http_build_query(['slug'=>$entry['slug'],'category'=>$c['id']]))?>#catalogue"><?=e($c['name'])?></a><?php endif;endforeach;?></nav></section>
<section class="container collection-product-section"><?php catalogue($items,['slug'=>$entry['slug'],'scope'=>'brand']);?></section>
<section class="container support-ribbon"><div class="support-ribbon-icon"><?=icon('message-circle')?></div><div><h2>Looking for a specific <?=e($entry['name'])?> sheet?</h2><p>Share your preferred thickness, sheet size and quantity.</p></div><a class="btn btn-outline" href="contact.php">Ask about a product <?=icon('arrow-up-right')?></a></section>
<section class="container related-brand-section"><?php sectionHead('EXPLORE MORE OPTIONS','Other plywood brands','brands.php','All brands');?><div class="collection-brand-links"><?php foreach($brands as $otherBrand):if($otherBrand['id']!==$entry['id']):?><a href="brand.php?slug=<?=e($otherBrand['slug'])?>"><span class="brand-wordmark brand-<?=e($otherBrand['slug'])?>"><?=e($otherBrand['name'])?></span><span>Explore sample collection <?=icon('arrow-right')?></span></a><?php endif;endforeach;?></div></section>
<?php pageEnd();?>
