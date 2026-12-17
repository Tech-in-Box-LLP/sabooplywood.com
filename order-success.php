<?php
require 'functions/helpers.php';
$order=$_SESSION['last_order']??null;
if(!$order){header('Location: categories.php');exit;}
$send=($_GET['send']??'')==='1'&&whatsappReady(); // just submitted: hand over to WhatsApp from this page
$GLOBALS['noindex']=true;pageStart('Request received','Your quote request has been received by Saboo Plywood.');
?>
<section class="container cart-page order-success">
<div class="success-card"><span class="success-icon"><?=icon('check')?></span><span class="eyebrow">REQUEST RECEIVED</span><h1>Thank you, <?=e(strtok($order['name'],' '))?>!</h1><p>Your quote request <strong><?=e($order['ref'])?></strong> is saved.<?php if(whatsappReady()):?> <?=$send?'Opening WhatsApp with your details and items already filled in…':'Send it on WhatsApp with your details and items already filled in.'?> Press <strong>Send</strong> there so we receive it.<?php endif;?></p>
<div class="success-actions"><?php if(whatsappReady()):?><a class="btn btn-wa" id="wa-open" href="<?=e(whatsappUrl($order['message']))?>"><?=waIcon()?> <?=$send?'Open WhatsApp now':'Send on WhatsApp'?></a><?php endif;?><a class="btn btn-outline" href="categories.php">Continue shopping</a></div></div>
</section>
<?php if($send):?><script>(()=>{const go=document.getElementById('wa-open');if(!go)return;history.replaceState(null,'','order-success.php');setTimeout(()=>{location.href=go.href;},1200);})();</script><?php endif;?>
<?php pageEnd();?>
