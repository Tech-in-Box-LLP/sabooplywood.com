<?php
require 'functions/helpers.php';
require_once 'functions/leads.php';
if(!$hasProducts){header('Location: contact.php',true,302);exit;}
$lines=cartLines();
if(!$lines){header('Location: cart.php');exit;}
$errors=[];$old=['name'=>'','phone'=>'','email'=>'','address'=>'','city'=>'','pincode'=>'','notes'=>''];
$wantsJson=str_contains($_SERVER['HTTP_ACCEPT']??'','application/json'); // main.js, so WhatsApp can open in its own tab
$json=function(array $data):never{header('Content-Type: application/json');echo json_encode($data);exit;};
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!csrfValid($_POST['csrf']??null))$errors['form']='Your session expired. Please try again.';
    foreach($old as $k=>$_)$old[$k]=trim(is_string($_POST[$k]??null)?$_POST[$k]:'');
    $old['name']=mb_substr($old['name'],0,150);$old['address']=mb_substr($old['address'],0,500);$old['notes']=mb_substr($old['notes'],0,1000);
    if(mb_strlen($old['name'])<2)$errors['name']='Please enter your name.';
    if(!preg_match('/^[+0-9][0-9 ()\-]{7,18}$/',$old['phone']))$errors['phone']='Enter a valid phone number.';
    if($old['email']!==''&&!filter_var($old['email'],FILTER_VALIDATE_EMAIL))$errors['email']='Enter a valid email or leave it blank.';
    if(mb_strlen($old['address'])<5)$errors['address']='Please enter the delivery address.';
    if(mb_strlen($old['city'])<2)$errors['city']='Please enter your city.';
    if(!preg_match('/^[0-9]{6}$/',$old['pincode']))$errors['pincode']='Enter a 6-digit pincode.';
    if($errors&&!isset($errors['form']))$errors['form']='Not sent yet. Please check the fields marked below.';
    if(!$errors){
        try{
            $ref=createOrder($old,$lines);
            try{leadSave($old,$lines,$ref);}catch(Throwable $err){error_log('Lead update failed: '.$err->getMessage());} // never blocks the order
            $_SESSION['last_order']=['ref'=>$ref,'message'=>orderWhatsappMessage($ref,$old,$lines),'name'=>$old['name']];
            cartClear();
            if($wantsJson)$json(['ok'=>true,'whatsapp'=>whatsappUrl($_SESSION['last_order']['message'])]);
            header('Location: order-success.php');exit;
        }catch(Throwable $err){error_log('Order failed: '.$err->getMessage());$errors['form']='We could not save your request. Please try again or contact us on WhatsApp.';}
    }
}
if($wantsJson&&$_SERVER['REQUEST_METHOD']==='POST')$json(['ok'=>false]);
$field=fn($k)=>isset($errors[$k])?'<small class="field-error">'.e($errors[$k]).'</small>':'';
$GLOBALS['noindex']=true;pageStart('Checkout','Send your quote request to Saboo Plywood.');
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Quote List'=>'cart.php','Checkout'=>''];include 'includes/breadcrumb.php';?></div>
<section class="container cart-page">
<div class="cart-heading"><span class="eyebrow">CHECKOUT</span><h1>Delivery details</h1></div>
<div class="cart-layout">
<form class="checkout-form" method="post" action="checkout.php" novalidate<?=whatsappReady()?' data-wa':''?>>
<?php if(isset($errors['form'])):?><div class="form-alert" role="alert"><?=e($errors['form'])?></div><?php endif;?>
<input type="hidden" name="csrf" value="<?=e(csrfToken())?>">
<div class="checkout-grid">
<label>Full name *<input name="name" autocomplete="name" minlength="2" required value="<?=e($old['name'])?>"><?=$field('name')?></label>
<label>Phone / WhatsApp *<input name="phone" type="tel" autocomplete="tel" pattern="[+0-9][0-9 \(\)\-]{7,18}" required value="<?=e($old['phone'])?>"><?=$field('phone')?></label>
<label class="wide">Email (optional)<input name="email" type="email" autocomplete="email" value="<?=e($old['email'])?>"><?=$field('email')?></label>
<label class="wide">Delivery address *<textarea name="address" rows="3" autocomplete="street-address" minlength="5" required><?=e($old['address'])?></textarea><?=$field('address')?></label>
<label>City *<input name="city" autocomplete="address-level2" minlength="2" required value="<?=e($old['city'])?>"><?=$field('city')?></label>
<label>Pincode *<input name="pincode" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" autocomplete="postal-code" required value="<?=e($old['pincode'])?>"><?=$field('pincode')?></label>
<label class="wide">Notes (optional)<textarea name="notes" rows="2" placeholder="Required grade, finish, delivery date…"><?=e($old['notes'])?></textarea></label>
</div>
<p class="privacy-note checkout-privacy"><strong>How we use your details.</strong> Saboo Plywood uses what you send here only to prepare your quote and to contact you about it by phone or WhatsApp. We do not sell or share it, and we delete requests after <?=LEAD_SUBMITTED_DAYS/365?> year, or sooner if you ask. <a href="privacy-policy.php#quote-requests">Privacy policy</a></p>
<button class="btn" type="submit"><?=whatsappReady()?waIcon().' Submit quote on WhatsApp':'Submit quote request'?> <?=icon('arrow-right')?></button>
</form>
<aside class="cart-summary"><h2>Your items</h2><ul class="summary-lines"><?php foreach($lines as $l):?><li><span><?=e($l['product']['name'])?><small><?=e(optionsText($l['options']))?></small></span><strong>× <?=$l['qty']?></strong></li><?php endforeach;?></ul><a class="text-link" href="cart.php">Edit quote list</a><p>No online payment. We’ll confirm pricing and availability on WhatsApp or phone.</p></aside>
</div>
</section>
<?php pageEnd();?>
