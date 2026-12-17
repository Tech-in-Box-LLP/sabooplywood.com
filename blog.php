<?php
require 'functions/helpers.php';
$query=is_string($_GET['q']??null)?mb_substr(trim($_GET['q']),0,100):'';
$topic=is_string($_GET['topic']??null)?$_GET['topic']:'';
$topics=blogTopics();
$list=blogPosts($query,$topic,(int)($_GET['page']??1));
$posts=$list['posts'];
// The newest article leads the first page when nothing is being filtered.
$lead=($query===''&&$topic===''&&$list['page']===1&&$posts)?array_shift($posts):null;
$link=fn(array $post)=>'blog-post.php?slug='.rawurlencode($post['slug']);
// Banner slides: recent articles. The newest one leads the list below, so the slides start at the next.
$recent=latestPosts(5);
if(count($recent)>1)$recent[]=array_shift($recent);
$slides=array_map(fn(array $post)=>['image'=>preg_replace('/([?&])w=\d+/','${1}w=1800',$post['image']),'alt'=>$post['image_alt'],'post'=>$post],$recent)
    ?:[['image'=>'https://images.unsplash.com/photo-1681752972950-6229ca099fbc?auto=format&fit=crop&w=1800&q=80','alt'=>'Stacks of sawn timber and boards','post'=>null]];
$slideTotal=count($slides);
pageStart('Plywood Guides & Buying Tips','Practical guides on choosing plywood, reading specifications, measuring sheet sizes and getting an accurate quote for your furniture or interior project.');
?>
<div class="container cg-top">
  <div class="cg-crumb"><?php $crumbs=['Blog'=>''];include 'includes/breadcrumb.php';?></div>

  <div class="cg-banner blog-banner" data-hero-slider data-autoplay role="region" aria-roledescription="carousel" aria-label="Recent articles">
    <div class="hs-track">
    <?php foreach($slides as $n=>$slide):?>
      <div class="cg-slide hs-slide<?=$n?'':' is-active'?>" role="group" aria-roledescription="slide" aria-label="<?=$n+1?> of <?=$slideTotal?>"<?=$n?' aria-hidden="true"':''?>>
        <img src="<?=e($slide['image'])?>" alt="<?=e($slide['alt'])?>" width="1800" height="640" <?=$n?'loading="lazy" fetchpriority="low" decoding="async"':'fetchpriority="high"'?>>
        <?php if($post=$slide['post']):?><a class="sheet-tag" href="<?=e($link($post))?>"><?=icon('book-open')?><strong><?=e($post['title'])?><small><?=e($post['topic']!==''?$post['topic']:'Read article')?></small></strong></a><?php endif;?>
      </div>
    <?php endforeach;?>
    </div>
    <?php if($slideTotal>1):?>
    <div class="hs-ctrl"><button type="button" class="hs-arrow" data-hs-prev aria-label="Previous slide"><?=icon('chevron-left')?></button><span class="hs-dots"><?php for($n=0;$n<$slideTotal;$n++):?><button type="button" class="hs-dot<?=$n?'':' is-active'?>" data-hs-dot="<?=$n?>" aria-label="Go to slide <?=$n+1?>"></button><?php endfor;?></span><button type="button" class="hs-arrow" data-hs-next aria-label="Next slide"><?=icon('chevron-right')?></button></div>
    <?php endif;?>
  </div>

  <header class="cg-intro">
    <span class="eyebrow">SABOO PLYWOOD JOURNAL</span>
    <h1>Useful notes for your next build.</h1>
    <p>Read about plywood selection, product details and preparing a clear enquiry.</p>
  </header>
</div>
<section class="container blog-controls">
    <nav aria-label="Filter articles"><a class="<?=$topic===''?'selected':''?>" href="blog.php">All</a><?php foreach($topics as $slug=>$label):?><a class="<?=$topic===$slug?'selected':''?>" href="blog.php?<?=e(http_build_query(['topic'=>$slug]))?>"><?=e($label)?></a><?php endforeach;?></nav>
    <form action="blog.php" role="search"><label class="sr-only" for="blog-search">Search articles</label><input id="blog-search" name="q" type="search" value="<?=e($query)?>" placeholder="Search articles"><button aria-label="Search articles"><?=icon('search')?></button></form>
</section>
<?php if($lead):?>
<article class="container blog-featured">
    <a href="<?=e($link($lead))?>"><img src="<?=e($lead['image'])?>" alt="<?=e($lead['image_alt'])?>" width="900" height="600" loading="lazy" decoding="async"></a>
    <div><span class="eyebrow">LATEST<?=$lead['topic']!==''?' · '.e(mb_strtoupper($lead['topic'])):''?></span><h2><a href="<?=e($link($lead))?>"><?=e($lead['title'])?></a></h2><p><?=e($lead['excerpt'])?></p><div class="blog-meta"><span><?=e($lead['date'])?> · <?=e($lead['reading'])?></span><a href="<?=e($link($lead))?>">Read article <?=icon('arrow-right')?></a></div></div>
</article>
<?php endif;?>
<section class="container section blog-listing">
    <div class="section-heading"><div><span class="eyebrow">FROM THE JOURNAL</span><h2>Articles &amp; guides</h2></div><span><?=plural($list['total'],'article')?></span></div>
    <div class="blog-grid"><?php foreach($posts as $post):?>
        <article class="blog-card"><a href="<?=e($link($post))?>"><img src="<?=e($post['image'])?>" alt="<?=e($post['image_alt'])?>" width="900" height="600" loading="lazy"></a><div><?php if($post['topic']!==''):?><span class="blog-category"><?=e($post['topic'])?></span><?php endif;?><h3><a href="<?=e($link($post))?>"><?=e($post['title'])?></a></h3><p><?=e($post['excerpt'])?></p><div class="blog-meta"><span><?=e($post['date'])?> · <?=e($post['reading'])?></span><a href="<?=e($link($post))?>">Read <?=icon('arrow-right')?></a></div></div></article>
    <?php endforeach;?></div>
    <?php if(!$list['total']):?><p class="blog-empty"><?=$query!==''||$topic!==''?'No articles match that search. <a href="blog.php">Clear filters</a>':'Articles are coming soon.'?></p><?php endif;?>
    <?php if($list['pages']>1):?><nav class="pagination" aria-label="Article pages"><?php for($i=1;$i<=$list['pages'];$i++):?><a <?=$i===$list['page']?'aria-current="page"':''?> href="blog.php?<?=e(http_build_query(array_filter(['q'=>$query,'topic'=>$topic])+['page'=>$i]))?>"><?=$i?></a><?php endfor;?></nav><?php endif;?>
</section>
<?php pageEnd();?>
