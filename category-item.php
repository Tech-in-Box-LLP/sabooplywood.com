<?php
require 'functions/helpers.php';
$slug=is_string($_GET['slug']??null)?$_GET['slug']:'';
$parent=null;$item=null;
foreach($categoryGroups as $group){foreach($group['items'] as $entry){if($entry['slug']===$slug){$parent=$group;$item=$entry;break 2;}}}
if(!$item)notFound('Category');
$title=$item['name'];
pageStart($title.' Products','Ask Saboo Plywood about '.$title.' product details, brands and current availability.','?slug='.rawurlencode($slug));
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Categories'=>'categories.php',$parent['name']=>'categories.php#'.$parent['slug'],$item['name']=>''];include 'includes/breadcrumb.php';?></div>
<section class="container category-item-hero"><div><span class="eyebrow"><?=e($parent['name'])?></span><h1><?=e($item['name'])?></h1><p>Contact us to confirm current product options, brands, specifications, pricing and availability for this category.</p><a class="btn" href="contact.php">Enquire about <?=e($item['name'])?> <?=icon('arrow-up-right')?></a></div><div class="category-item-panel"><span><?=icon('layers')?></span><strong><?=e($item['name'])?></strong><small>Product details available on enquiry</small></div></section>
<section class="container category-item-help"><h2>What to include in your enquiry</h2><ul><li>Your intended application</li><li>Preferred size, thickness or finish, if known</li><li>Approximate quantity and delivery location</li></ul><p>Product specifications and suitability should be confirmed with the manufacturer before purchase.</p><a class="text-link" href="categories.php">Back to all categories <?=icon('arrow-left')?></a></section>
<?php pageEnd();?>
