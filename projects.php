<?php
require 'functions/helpers.php';
pageStart('Our Completed Projects','See the projects Saboo Plywood has worked on, with the client, the location and the materials supplied for each.');
$workList=completedProjects();
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Projects'=>''];include 'includes/breadcrumb.php';?></div>
<section class="project-hero"><div class="container project-hero-inner"><div><span class="eyebrow">OUR WORK</span><h1>Projects we’ve<br>completed.</h1><p>See where we have worked and who we worked for, then compare materials for your own project.</p><a class="btn" href="<?=$hasProducts?'products.php':'category-group.php?slug=plywood-products'?>"><?=$hasProducts?'Explore plywood products':'Explore plywood'?> <?=icon('arrow-right')?></a></div><img src="<?=e($products[0]['image']??mediaUrl(''))?>" alt="Plywood sheets for interior and furniture project planning" width="900" height="650" fetchpriority="high"></div></section>
<section class="container section pj pj-all" aria-labelledby="pj-title">
    <div class="pj-head"><div><span class="eyebrow">CLIENT PROJECTS</span><h2 id="pj-title">Where we have worked</h2><p>The client, the location and the materials supplied on each project.</p></div></div>
    <?php if($workList):include 'includes/project-features.php';else:?><p class="cp-note">Details of our completed projects are being added. <a href="contact.php">Contact us</a> to ask about work like yours.</p><?php endif;?>
</section>
<section class="container section project-brands"><div class="wire-section-heading"><span></span><h2>Brands in our directory</h2><span></span></div><div class="category-brand-strip"><?php foreach($brands as $brand):?><a href="brand.php?slug=<?=e($brand['slug'])?>"><?=brandMark($brand)?></a><?php endforeach;?></div></section>
<section class="container project-cta"><div><span class="eyebrow">PLANNING A PROJECT?</span><h2>Share the details of your requirement.</h2><p>Let us know the application, sheet size and approximate quantity you need.</p></div><a class="btn" href="contact.php">Talk to us <?=icon('arrow-up-right')?></a></section>
<?php if($guides=latestPosts(3)):?><section class="container section project-related-blog"><div class="wire-section-heading"><span></span><h2>Related Guides</h2><span></span></div><div class="home-blog-grid"><?php foreach($guides as $post):$href='blog-post.php?slug='.rawurlencode($post['slug']);?><article><a href="<?=e($href)?>"><img src="<?=e($post['image'])?>" alt="<?=e($post['image_alt'])?>" width="400" height="300" loading="lazy"></a><div><h3><?=e($post['title'])?></h3><a href="<?=e($href)?>">Read guide <?=icon('arrow-right')?></a></div></article><?php endforeach;?></div></section><?php endif;?>
<?php pageEnd();?>
