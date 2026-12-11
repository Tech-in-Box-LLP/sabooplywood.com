<?php
require 'functions/helpers.php';
$query=mb_substr(trim(is_string($_GET['q']??null)?$_GET['q']:''),0,80);
$needle=mb_strtolower($query);
$GLOBALS['noindex']=true; // search results are not for search engines
$matches=static fn(array $row,array $fields):bool=>$needle!==''&&(bool)array_filter($fields,fn($f)=>str_contains(mb_strtolower((string)($row[$f]??'')),$needle));

$foundCategories=[];
foreach($categoryGroups as $group){
    if($matches($group,['name','description']))$foundCategories[$group['id']]=$group;
    foreach($group['items'] as $item)if($matches($item,['name','description']))$foundCategories[$item['id']]=$item;
}
$foundBrands=array_values(array_filter($brands,fn($b)=>$matches($b,['name','description'])));

// Products: every word typed has to appear in the name, code, brand or category, in any order.
$brandNames=array_column($brands,'name','id');
$categoryNames=array_column($categories,'name','id');
$words=preg_split('/\s+/',$needle,-1,PREG_SPLIT_NO_EMPTY);
$foundProducts=$words?array_values(array_filter($products,static function(array $p) use($words,$brandNames,$categoryNames):bool{
    $text=mb_strtolower(implode(' ',[$p['name']??'',$p['sku']??'',$brandNames[$p['brand_id']??0]??'',$categoryNames[$p['category_id']??0]??'']));
    foreach($words as $word)if(!str_contains($text,$word))return false;
    return true;
})):[];
$total=count($foundCategories)+count($foundBrands)+count($foundProducts);
$searchable=$hasProducts?'products, brands &amp; categories':'brands &amp; categories';

pageStart($query!==''?'Search: '.$query:'Search','Search the products, brands and categories at Saboo Plywood.');
?>
<section class="container section">
    <span class="eyebrow">SEARCH</span>
    <h1><?=$query!==''?e(plural($total,'result')).' for “'.e($query).'”':'Search '.$searchable?></h1>
    <form method="get" action="search.php" role="search">
        <label class="directory-search"><?=icon('search')?><input name="q" type="search" value="<?=e($query)?>" placeholder="Try “marine”, “laminate” or a brand name…" aria-label="Search <?=$searchable?>" autocomplete="off" enterkeyhint="search"></label>
    </form>
</section>
<?php if($foundProducts):?>
<section class="container section"><?php sectionHead('PRODUCTS','Products that match');?><div class="product-grid"><?php renderProducts($foundProducts);?></div></section>
<?php endif;?>
<?php if($foundCategories):?>
<section class="container section"><?php sectionHead('CATEGORIES','Categories that match');?><div class="material-category-grid"><?php foreach($foundCategories as $category)include 'includes/category-card.php';?></div></section>
<?php endif;?>
<?php if($foundBrands):?>
<section class="container section"><?php sectionHead('BRANDS','Brands that match','brands.php','All brands');?><div class="cg-brands"><?php foreach($foundBrands as $brand):?><a class="cg-brand" href="brand.php?slug=<?=e($brand['slug'])?>" aria-label="<?=e($brand['name'])?> brand page"><?=brandMark($brand)?></a><?php endforeach;?></div></section>
<?php endif;?>
<?php if($query!==''&&!$total):?>
<section class="container section"><div class="empty-state"><?=icon('search')?><h2>Nothing found for “<?=e($query)?>”</h2><p>Try a shorter word, or browse every category and brand. You can also tell us what you need.</p><p><a class="text-link" href="categories.php">All categories <?=icon('arrow-right')?></a> &nbsp; <a class="text-link" href="brands.php">All brands <?=icon('arrow-right')?></a></p><?php whatsappButton('Ask on WhatsApp','Hello Saboo Plywood, I could not find what I was looking for: '.$query,'btn btn-wa');?></div></section>
<?php elseif($query===''):?>
<section class="container section"><div class="empty-state"><?=icon('layout-grid')?><h2>Find a category or brand</h2><p>Type what you are looking for above, or browse everything we offer.</p><p><a class="text-link" href="categories.php">All categories <?=icon('arrow-right')?></a> &nbsp; <a class="text-link" href="brands.php">All brands <?=icon('arrow-right')?></a></p></div></section>
<?php endif;?>
<?php pageEnd();?>
