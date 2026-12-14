<?php
/*
 * Shop address and map under "Get in touch" on the Contact page.
 * Put the shop's address in 'address' in config/site.php and the map appears.
 * For an exact pin, also paste Google Maps' "Share > Embed a map" code into 'map_embed'.
 */
$mapSrc='';
if(preg_match('~https://www\.google\.com/maps/embed\?[^"\'\s<>]+~',(string)($site['map_embed']??''),$found))$mapSrc=html_entity_decode($found[0]);
elseif(trim($site['address'])!=='')$mapSrc='https://www.google.com/maps?output=embed&q='.rawurlencode($site['name'].', '.$site['address']); // the name makes Google pin the shop
?>
<?php $shopAddress=trim($site['address']);if($shopAddress!==''||localPreviewAllowed()):?>
<div class="contact-address"><?=icon('map-pin')?><div><h3>Our address</h3>
<?php if($shopAddress!==''):?><p><?=nl2br(e($shopAddress))?></p><a class="text-link" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=<?=rawurlencode($site['name'].', '.$shopAddress)?>">Get directions <?=icon('arrow-up-right')?></a>
<?php else: // No address yet: this computer shows where it will go.?><p>Your shop address goes here.</p><?php endif;?></div></div>
<?php endif;?>
<?php if($mapSrc!==''):?>
<div class="contact-map"><iframe src="<?=e($mapSrc)?>" title="Map showing <?=e($site['name'])?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
<?php elseif(localPreviewAllowed()): // No address yet: mark the space on this computer only. ?>
<div class="contact-map is-empty"><?=icon('map-pin')?><strong>Your shop map goes here</strong><p>It appears once the shop address is added.</p></div>
<?php endif;?>
