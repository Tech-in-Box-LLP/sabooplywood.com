</main>
<?php
$sfPhone=$site['phone']?preg_replace('/[^+0-9]/','',$site['phone']):'';
$sfPopular=leafCategories();
usort($sfPopular,fn($a,$b)=>[count($b['brand_ids']??[]),count(productsIn($b))]<=>[count($a['brand_ids']??[]),count(productsIn($a))]);
$sfPopular=array_slice($sfPopular,0,7);
$sfCompany=['about'=>'About us','brands'=>'Brands','projects'=>'Ideas &amp; projects','blog'=>'Guides &amp; blog','contact'=>'Contact us','cart'=>'Your cart','privacy-policy'=>'Privacy policy'];
if(empty($hasProducts))unset($sfCompany['cart']);
?>
<footer class="site-footer">
    <div class="container">
        <section class="sf-cta" aria-label="Get a quote">
            <div class="sf-cta-copy">
                <span class="sf-eyebrow">Let’s build something good</span>
                <h2>Planning a project? Let’s talk materials.</h2>
                <p>Tell us what you’re building. We’ll help you choose the right board, size and finish, then send you a quote.</p>
            </div>
            <div class="sf-cta-actions">
                <?php whatsappButton('Chat on WhatsApp','Hello Saboo Plywood, I would like a quote for my project.','sf-btn sf-btn-wa');?>
                <?php if($sfPhone):?><a class="sf-btn sf-btn-ghost" href="tel:<?=e($sfPhone)?>"><?=icon('phone')?> Call <?=e($site['phone'])?></a><?php else:?><a class="sf-btn sf-btn-ghost" href="contact.php"><?=icon('mail')?> Contact us</a><?php endif;?>
            </div>
        </section>

        <div class="sf-grid">
            <div class="sf-brand">
                <a class="logo" href="index.php" aria-label="<?=e($site['name'])?> home"><span class="logo-mark">S<span>／</span></span><span>SABOO<small>PLYWOOD</small></span></a>
                <p>Plywood, block board, doors, laminates, veneers and hardware, all in one place for better interiors.</p>
                <ul class="sf-contact">
                    <?php if($sfPhone):?><li><?=icon('phone')?><a href="tel:<?=e($sfPhone)?>"><?=e($site['phone'])?></a></li><?php endif;?>
                    <?php if($site['email']):?><li><?=icon('mail')?><a href="mailto:<?=e($site['email'])?>"><?=e($site['email'])?></a></li><?php endif;?>
                    <?php if($site['address']):?><li><?=icon('map-pin')?><span><?=e($site['address'])?></span></li><?php endif;?>
                    <?php if($site['hours']):?><li><?=icon('clock-3')?><span><?=e($site['hours'])?></span></li><?php endif;?>
                    <?php if(whatsappReady()):?><li class="is-wa"><?=waIcon()?><a href="<?=e(whatsappUrl())?>" target="_blank" rel="noopener">WhatsApp enquiries</a></li><?php endif;?>
                </ul>
            </div>
            <nav class="sf-col sf-col-shop" aria-label="Shop by category">
                <h3><?=empty($hasProducts)?'Categories':'Shop'?></h3>
                <ul>
                    <li><a href="<?=empty($hasProducts)?'categories.php':'products.php'?>"><?=empty($hasProducts)?'All categories':'All products'?></a></li>
                    <?php foreach($categoryGroups as $sfGroup):?><li><a href="category-group.php?slug=<?=e($sfGroup['slug'])?>"><?=e($sfGroup['name'])?></a></li><?php endforeach;?>
                </ul>
            </nav>
            <nav class="sf-col sf-col-popular" aria-label="Popular categories">
                <h3>Popular</h3>
                <ul><?php foreach($sfPopular as $sfCat):?><li><a href="<?=e(categoryUrl($sfCat))?>"><?=e($sfCat['name'])?></a></li><?php endforeach;?></ul>
            </nav>
            <nav class="sf-col sf-col-company" aria-label="Company">
                <h3>Company</h3>
                <ul><?php foreach($sfCompany as $route=>$label):?><li><a href="<?=$route?>.php"><?=$label?></a></li><?php endforeach;?></ul>
            </nav>
        </div>

        <div class="sf-bottom">
            <span>© <?=date('Y')?> <?=e($site['name'])?>. All rights reserved.</span>
            <span class="sf-legal">Brand names and logos belong to their respective owners.</span>
        </div>
    </div>
</footer>
<div class="float-actions">
    <?php if(whatsappReady()):?><a class="float-btn float-wa" href="<?=e(whatsappUrl('Hello Saboo Plywood, I have a question about: '.($GLOBALS['pageTitle']??'your website').' '.($GLOBALS['canonical']??'')))?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" title="WhatsApp us"><?=waIcon()?></a><?php endif;?>
    <?php if($sfPhone):?><a class="float-btn float-call" href="tel:<?=e($sfPhone)?>" aria-label="Call us" title="Call <?=e($site['phone'])?>"><?=icon('phone')?></a><?php else:?><a class="float-btn float-call" href="contact.php" aria-label="Send an enquiry" title="Send an enquiry"><?=icon('send')?></a><?php endif;?>
</div>
<button class="back-top icon-button" aria-label="Back to top" hidden><?=icon('arrow-up')?></button><div class="mobile-enquiry"></div><?=renderJsonLd()?></body></html>
