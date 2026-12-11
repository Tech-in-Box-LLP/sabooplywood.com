<?php require 'functions/helpers.php';pageStart('Brands We Offer – Plywood, Laminates & Hardware','Browse the plywood, laminate, MDF and hardware brands available at Saboo Plywood, including CenturyPly, Greenply, Kitply, Greenlam and Hettich. Ask for a quote on WhatsApp.'); ?>
<div class="container utility-breadcrumb"><?php $crumbs=['Brands'=>''];include 'includes/breadcrumb.php';?></div>
<?php // Banner photo (Unsplash). To use your own, put a wide picture here, about 2200 × 850.
$bannerImage='https://images.unsplash.com/photo-1681752972950-6229ca099fbc?auto=format&fit=crop&w=2200&h=850&q=80';?>
<div class="container brand-banner"><img src="<?=e($bannerImage)?>" alt="Stacks of sawn timber and boards" width="2200" height="850" fetchpriority="high"></div>
<header class="container cg-intro">
  <span class="eyebrow">THE BRAND DIRECTORY</span>
  <h1>Find your material. Start with a brand.</h1>
  <p>Explore plywood, laminate, MDF and hardware brands, see which categories each brand covers, and shortlist your requirements.</p>
</header>
<?php
$activeGroup=is_string($_GET['group']??null)?$_GET['group']:'';
if(!findBy($categoryGroups,'slug',$activeGroup))$activeGroup='';
$brandRows=[];
foreach($brands as $brand){
    $offered=categoriesOfBrand($brand);
    $groupSlugs=array_map(fn($o)=>$o['group']['slug'],$offered);
    $brandRows[]=['brand'=>$brand,'offered'=>$offered,'groups'=>$groupSlugs,'shown'=>!$activeGroup||in_array($activeGroup,$groupSlugs,true)];
}
$shownCount=count(array_filter($brandRows,fn($r)=>$r['shown']));
?>
<section class="container section brand-library"><div class="directory-toolbar"><div><h2>Explore brands <span id="brands-count"><?=$shownCount?></span></h2><p>Choose a brand to see every category it covers. One brand can sell in many categories.</p></div><label class="search-field"><?=icon('search')?><input id="brand-search" type="search" placeholder="Search a brand name…" aria-label="Search brands"></label></div>
<div class="bf" role="group" aria-label="Filter brands by category"><button type="button" class="bf-chip<?=$activeGroup===''?' is-on':''?>" data-group="" aria-pressed="<?=$activeGroup===''?'true':'false'?>">All brands</button><?php foreach($categoryGroups as $group):if(!$group['brand_ids'])continue;?><button type="button" class="bf-chip<?=$activeGroup===$group['slug']?' is-on':''?>" data-group="<?=e($group['slug'])?>" aria-pressed="<?=$activeGroup===$group['slug']?'true':'false'?>"><?=e($group['name'])?> <small><?=count($group['brand_ids'])?></small></button><?php endforeach;?></div>
<div class="bd-grid">
<?php foreach($brandRows as $row):
    $brand=$row['brand'];$href='brand.php?slug='.rawurlencode($brand['slug']);
    $leafs=[];foreach($row['offered'] as $o)foreach($o['items'] as $c)$leafs[]=$c;
    $chips=array_slice($leafs,0,count($leafs)>3?2:3);
    // The first sentence of the description is enough on a card.
    $about=preg_split('/(?<=\.)\s+/',trim((string)$brand['description']))[0]?:'Ask us about this brand’s range, pricing and availability.';
?>
<article class="bd-card" data-brand="<?=e(strtolower($brand['name']))?>" data-groups="<?=e(implode(' ',$row['groups']))?>"<?=$row['shown']?'':' hidden'?>>
    <div class="bd-logo"><?=brandMark($brand)?></div>
    <div class="bd-body">
        <div class="bd-title"><h3><a href="<?=e($href)?>"><?=e($brand['name'])?></a></h3><span><?=$leafs?plural(count($leafs),'category','categories'):'On request'?></span></div>
        <p><?=e($about)?></p>
        <?php if($chips):?><ul class="bd-cats"><?php foreach($chips as $c):?><li><a href="category.php?slug=<?=e($c['slug'])?>#brands"><?=e($c['name'])?></a></li><?php endforeach;?><?php if(count($leafs)>count($chips)):?><li><a href="<?=e($href)?>#offers">+<?=count($leafs)-count($chips)?> more</a></li><?php endif;?></ul><?php endif;?>
        <span class="bd-view" aria-hidden="true">View brand <?=icon('arrow-right')?></span>
    </div>
</article>
<?php endforeach;?>
</div>
<div id="brands-empty" class="empty-state" hidden><?=icon('search')?><h2>No matching brands</h2><p>Try another brand name or clear your search to see all brands.</p></div></section><?php pageEnd();?>
