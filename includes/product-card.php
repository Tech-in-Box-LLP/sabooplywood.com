<?php
$pb=findBy($brands,'id',$product['brand_id']);
$pc=findBy($categories,'id',$product['category_id']);
$first=$product['variants'][0]??[];
$optionKey=$first?(string)array_key_first($first):'';
$optionValue=$first[$optionKey]??'';
$unitLabel=strtolower(preg_replace('/s$/i','',$product['unit']));
$productHref='product.php?slug='.rawurlencode($product['slug']);
?><article class="product-card"><a class="product-image" href="<?=e($productHref)?>"><img src="<?=e($product['image'])?>" alt="<?=e($product['image_alt'])?>" width="600" height="480" loading="lazy"><?php if($product['is_illustrative']):?><span class="sample-pill">ILLUSTRATIVE LISTING</span><?php endif;?><?php if($optionValue!==''):?><span class="product-thickness"><?=e($optionValue)?></span><?php endif;?></a><div class="product-content"><span class="product-brand"><?=e($pb['name']??'Saboo Plywood')?></span><h3><a href="<?=e($productHref)?>"><?=e($product['name'])?></a></h3><p class="product-category"><?=e($pc['name']??'Product')?></p><div class="sheet-spec"><?php if($first):?><?=icon('ruler')?> <?=e($optionKey)?> <span><?=plural(count($product['variants']),'combination')?></span><?php else:?><?=icon('package')?> Sold by <span><?=e($product['unit'])?></span><?php endif;?></div><div class="product-price"><?=e($product['price_text']?:'Price on request')?><small>Ask for a quote per <?=e($unitLabel)?></small></div><div class="product-actions"><a class="view-product" href="<?=e($productHref)?>">View details <?=icon('arrow-right')?></a><?php whatsappButton('Get quote','Hello Saboo Plywood, please share pricing and availability for '.$product['name'].'. '.$site['url'].'/'.$productHref,'card-enquiry');?></div></div></article>
