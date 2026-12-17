<?php
$pb=findBy($brands,'id',$product['brand_id']);
$variants=$product['variants'];
$first=$variants[0]??[];
$optionKey=$first?(string)array_key_first($first):'';
$optionValue=$first[$optionKey]??'';
// The option customers can pick on the card: the one with the most distinct values (e.g. Size).
$chipKey='';$chipValues=[];$best=1;
foreach(array_keys($first) as $k){$vals=array_values(array_unique(array_column($variants,$k)));if(count($vals)>$best){$best=count($vals);$chipKey=$k;$chipValues=$vals;}}
$chipsMore=max(0,count($chipValues)-4);
$chipsShown=$chipsMore?array_slice($chipValues,0,3):$chipValues;
if($chipsMore)$chipsMore=count($chipValues)-3;
$unitLabel=strtolower(preg_replace('/s$/i','',$product['unit']));
$productHref='product.php?slug='.rawurlencode($product['slug']);
?><article class="pc">
<div class="pc-media">
<a class="pc-img" href="<?=e($productHref)?>" tabindex="-1" aria-hidden="true"><img src="<?=e($product['image'])?>" alt="<?=e($product['image_alt'])?>" width="600" height="400" loading="lazy"></a>
<?php if(empty($hideWish)):?><button type="button" class="pc-wish" data-wish="<?=(int)$product['id']?>" aria-pressed="false" aria-label="Save <?=e($product['name'])?> to wishlist"><?=icon('heart')?></button><?php endif;?>
<?php if($optionValue!==''):?><span class="pc-chip"><?=e($optionValue)?></span><?php endif;?>
<?php whatsappButton('Get a quote','Hello Saboo Plywood, please share pricing and availability for '.$product['name'].'.','pc-wa','Get a quote for '.$product['name'].' on WhatsApp');?>
</div>
<div class="pc-body">
<p class="pc-brand"><?=e($pb['name']??'Brand on request')?></p>
<h3 class="pc-title"><a href="<?=e($productHref)?>"><?=e($product['name'])?></a></h3>
<form class="pc-form" method="post" action="cart-action.php" data-quick-add>
<input type="hidden" name="csrf" value="<?=e(csrfToken())?>"><input type="hidden" name="action" value="add"><input type="hidden" name="go" value="back"><input type="hidden" name="product_id" value="<?=(int)$product['id']?>"><input type="hidden" name="qty" value="1">
<?php foreach($first as $ok=>$ov):if($ok!==$chipKey):?><input type="hidden" name="options[<?=e($ok)?>]" value="<?=e($ov)?>"><?php endif;endforeach;?>
<?php if($chipsShown):?><div class="pc-opts" role="radiogroup" aria-label="<?=e($chipKey)?>"><?php foreach($chipsShown as $i=>$cv):?><label class="pc-opt"><input type="radio" name="options[<?=e($chipKey)?>]" value="<?=e($cv)?>" <?=$i===0?'checked':''?>><span><?=e($cv)?></span></label><?php endforeach;?><?php if($chipsMore):?><a class="pc-more" href="<?=e($productHref)?>">+<?=$chipsMore?> more</a><?php endif;?></div><?php endif;?>
<div class="pc-foot">
<div class="pc-price"><?php if($product['price_text']):?><strong><?=e($product['price_text'])?></strong><small>per <?=e($unitLabel)?> · approx.</small><?php else:?><strong>Price on request</strong><small>per <?=e($unitLabel)?></small><?php endif;?></div>
<button class="pc-add" type="submit" aria-label="Add <?=e($product['name'])?> to quote list"><?=icon('shopping-cart')?><span>Add</span></button>
</div>
</form>
</div></article>
