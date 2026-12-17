<?php
require 'functions/helpers.php';
pageStart('Our Completed Projects','See the projects Saboo Plywood has worked on, with the client, the location and the materials supplied for each.');
$workList=completedProjects();

// Banner slides: each project's photo. Stock photos (shown only on this computer) are labelled as samples.
$slides=[];
foreach($workList as $project){
    $own=($project['photo']??'')!==''&&is_file(__DIR__.'/'.$project['photo']);
    $photo=$own?asset($project['photo']):($project['sample_photo']??'');
    if($photo==='')continue;
    $name=!empty($project['sample'])?(($project['type']??'')?:'Project'):(($project['title']??'')?:$project['client']);
    $slides[]=['image'=>preg_replace('/([?&])w=\d+/','${1}w=1800',$photo),'alt'=>$own?$name:'Sample interior photo','name'=>$name,'note'=>$own?($project['location']??''):'Sample photo'];
}
// No project photos yet: a material photo, so nothing is passed off as our work.
if(!$slides)$slides=[['image'=>'https://images.unsplash.com/photo-1681752972950-6229ca099fbc?auto=format&fit=crop&w=1800&q=80','alt'=>'Stacks of sawn timber and boards','name'=>'','note'=>'']];
$slideTotal=count($slides);
$doneCount=count(array_filter($workList,fn($p)=>empty($p['sample'])));
?>
<div class="container cg-top">
  <div class="cg-crumb"><?php $crumbs=['Projects'=>''];include 'includes/breadcrumb.php';?></div>

  <div class="cg-banner" data-hero-slider data-autoplay role="region" aria-roledescription="carousel" aria-label="Project photos">
    <div class="hs-track">
    <?php foreach($slides as $n=>$slide):?>
      <div class="cg-slide hs-slide<?=$n?'':' is-active'?>" role="group" aria-roledescription="slide" aria-label="<?=$n+1?> of <?=$slideTotal?>"<?=$n?' aria-hidden="true"':''?>>
        <img src="<?=e($slide['image'])?>" alt="<?=e($slide['alt'])?>" width="1800" height="640" <?=$n?'loading="lazy"':'fetchpriority="high"'?>>
        <?php if($slide['name']!==''):?><span class="sheet-tag"><?=icon('map-pin')?><strong><?=e($slide['name'])?><small><?=e($slide['note'])?></small></strong></span><?php endif;?>
      </div>
    <?php endforeach;?>
    </div>
    <?php if($slideTotal>1):?>
    <div class="hs-ctrl"><button type="button" class="hs-arrow" data-hs-prev aria-label="Previous slide"><?=icon('chevron-left')?></button><span class="hs-dots"><?php for($n=0;$n<$slideTotal;$n++):?><button type="button" class="hs-dot<?=$n?'':' is-active'?>" data-hs-dot="<?=$n?>" aria-label="Go to slide <?=$n+1?>"></button><?php endfor;?></span><button type="button" class="hs-arrow" data-hs-next aria-label="Next slide"><?=icon('chevron-right')?></button></div>
    <?php endif;?>
  </div>

  <header class="cg-intro">
    <div class="cg-intro-head">
      <div><span class="eyebrow">OUR WORK</span><h1>Projects we’ve completed.</h1></div>
      <?php if($doneCount):?><ul class="cg-stats"><li><strong><?=$doneCount?></strong> <?=$doneCount===1?'project':'projects'?></li></ul><?php endif;?>
    </div>
    <p>See where we have worked and who we worked for, then compare materials for your own project.</p>
  </header>
</div>

<section class="container section pj pj-all" aria-label="Completed projects">
    <?php if($workList):$wkH='h2';include 'includes/project-features.php';else:?><p class="cp-note">Details of our completed projects are being added. <a href="contact.php">Contact us</a> to ask about work like yours.</p><?php endif;?>
</section>
<?php if($brands): // Same moving logo ribbon as the other pages. ?>
<div class="band-white">
  <section class="container section home-brands" aria-labelledby="pj-brands">
    <div class="wire-section-heading"><span></span><h2 id="pj-brands">Brands in our directory</h2><span></span></div>
    <div class="bs" data-slider data-autoplay>
      <button type="button" class="bs-btn bs-prev" aria-label="Previous brands" disabled><?=icon('chevron-left')?></button>
      <div class="bs-track"><?php foreach($brands as $brand):?><a class="bs-item" href="brand.php?slug=<?=e($brand['slug'])?>" title="<?=e($brand['name'])?>" aria-label="<?=e($brand['name'])?> – view brand"><?=brandMark($brand)?></a><?php endforeach;?></div>
      <button type="button" class="bs-btn bs-next" aria-label="Next brands"><?=icon('chevron-right')?></button>
    </div>
  </section>
</div>
<?php endif;?>
<?php if($guides=latestPosts(3)):?><section class="container section project-related-blog"><div class="wire-section-heading"><span></span><h2>Related Guides</h2><span></span></div><div class="home-blog-grid"><?php foreach($guides as $post):$href='blog-post.php?slug='.rawurlencode($post['slug']);?><article><a href="<?=e($href)?>"><img src="<?=e($post['image'])?>" alt="<?=e($post['image_alt'])?>" width="400" height="300" loading="lazy"></a><div><h3><?=e($post['title'])?></h3><a href="<?=e($href)?>">Read guide <?=icon('arrow-right')?></a></div></article><?php endforeach;?></div></section><?php endif;?>
<?php pageEnd();?>
