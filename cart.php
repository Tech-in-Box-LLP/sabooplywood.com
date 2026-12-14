<?php
require 'functions/helpers.php';
if(!$hasProducts){header('Location: contact.php',true,302);exit;}
$GLOBALS['noindex']=true;pageStart('Your Cart','Review the products in your cart and send a quote request to Saboo Plywood.');
$lines=cartLines();
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Cart'=>''];include 'includes/breadcrumb.php';?></div>
<section class="container cart-page">
<div class="cart-heading"><span class="eyebrow">YOUR CART</span><h1><?=$lines?'Review your order':'Your cart is empty'?></h1></div>
<?php if(!$lines):?>
<div class="cart-empty"><?=icon('shopping-bag')?><p>Add plywood, doors, laminates or hardware to build your quote request.</p><a class="btn" href="categories.php">Browse categories <?=icon('arrow-right')?></a></div>
<?php else:?>
<div class="cart-layout">
<div class="cart-items">
<?php foreach($lines as $l):$p=$l['product'];?>
<article class="cart-item">
<a class="cart-thumb" href="product.php?slug=<?=e(rawurlencode($p['slug']))?>"><img src="<?=e($p['image'])?>" alt="<?=e($p['image_alt'])?>" width="120" height="100" loading="lazy"></a>
<div class="cart-info"><a class="cart-name" href="product.php?slug=<?=e(rawurlencode($p['slug']))?>"><?=e($p['name'])?></a><?php if($l['options']):?><p class="cart-options"><?=e(optionsText($l['options']))?></p><?php endif;?><p class="cart-price"><?=e($p['price_text']?('Approx. '.$p['price_text']):'Price on request')?> · per <?=e(strtolower(preg_replace('/s$/i','',$p['unit'])))?></p></div>
<form class="cart-qty" method="post" action="cart-action.php"><input type="hidden" name="csrf" value="<?=e(csrfToken())?>"><input type="hidden" name="action" value="set"><input type="hidden" name="key" value="<?=e($l['key'])?>"><label class="sr-only" for="q-<?=e($l['key'])?>">Quantity</label><input id="q-<?=e($l['key'])?>" type="number" name="qty" min="1" max="<?=CART_MAX_QTY?>" value="<?=$l['qty']?>"><span><?=e($p['unit'])?></span><button class="cart-update" type="submit" aria-live="polite">Update</button></form>
<form method="post" action="cart-action.php"><input type="hidden" name="csrf" value="<?=e(csrfToken())?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="key" value="<?=e($l['key'])?>"><button class="cart-remove" type="submit" aria-label="Remove <?=e($p['name'])?>"><?=icon('trash-2')?></button></form>
</article>
<?php endforeach;?>
<div class="cart-footer-links"><a class="text-link" href="categories.php"><?=icon('arrow-left')?> Continue shopping</a><form method="post" action="cart-action.php"><input type="hidden" name="csrf" value="<?=e(csrfToken())?>"><input type="hidden" name="action" value="clear"><button class="cart-clear" type="submit">Clear cart</button></form></div>
</div>
<aside class="cart-summary"><h2>Order summary</h2><dl><div><dt>Products</dt><dd><?=count($lines)?></dd></div><div><dt>Total quantity</dt><dd data-cart-total><?=cartCount()?></dd></div><div><dt>Pricing</dt><dd>Quoted on enquiry</dd></div></dl><p>We confirm pricing, availability and delivery with you before anything is final. No payment is taken online.</p><a class="btn" href="checkout.php">Request quote <?=icon('arrow-right')?></a></aside>
</div>
<?php endif;?>
</section>
<?php pageEnd();?>
