<?php
require 'functions/helpers.php';
$order=$_SESSION['last_order']??null;
if(!$order){header('Location: categories.php');exit;}
$GLOBALS['noindex']=true;pageStart('Request received','Your quote request has been received by Saboo Plywood.');
?>
<section class="container cart-page order-success">
<div class="success-card"><span class="success-icon"><?=icon('check')?></span><span class="eyebrow">REQUEST RECEIVED</span><h1>Thank you, <?=e(strtok($order['name'],' '))?>!</h1><p>Your quote request <strong><?=e($order['ref'])?></strong> is saved. Send it on WhatsApp so we can start working on your pricing right away.</p>
<div class="success-actions"><?php if(whatsappReady()):?><a class="btn btn-wa" target="_blank" rel="noopener" href="<?=e(whatsappUrl($order['message']))?>"><?=waIcon()?> Send on WhatsApp</a><?php endif;?><a class="btn btn-outline" href="categories.php">Continue shopping</a></div></div>
</section>
<?php pageEnd();?>
