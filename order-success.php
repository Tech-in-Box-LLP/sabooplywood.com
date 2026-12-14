<?php
require 'functions/helpers.php';
$order=$_SESSION['last_order']??null;
if(!$order){header('Location: categories.php');exit;}
$opened=($_GET['opened']??'')==='1'; // checkout already opened WhatsApp in a new tab
$GLOBALS['noindex']=true;pageStart('Request received','Your quote request has been received by Saboo Plywood.');
?>
<section class="container cart-page order-success">
<div class="success-card"><span class="success-icon"><?=icon('check')?></span><span class="eyebrow">REQUEST RECEIVED</span><h1>Thank you, <?=e(strtok($order['name'],' '))?>!</h1><p>Your quote request <strong><?=e($order['ref'])?></strong> is saved.<?php if(whatsappReady()):?> <?=$opened?'WhatsApp has opened in a new tab with your details and items filled in.':'Send it on WhatsApp with your details and items already filled in.'?> Press <strong>Send</strong> there so we receive it.<?php endif;?></p>
<div class="success-actions"><?php if(whatsappReady()):?><a class="btn btn-wa" target="_blank" rel="noopener" href="<?=e(whatsappUrl($order['message']))?>"><?=waIcon()?> <?=$opened?'Open WhatsApp again':'Send on WhatsApp'?></a><?php endif;?><a class="btn btn-outline" href="categories.php">Continue shopping</a></div></div>
</section>
<?php pageEnd();?>
