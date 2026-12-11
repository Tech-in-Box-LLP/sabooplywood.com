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
pageStart('Plywood Guides & Buying Tips','Practical guides on choosing plywood, reading specifications, measuring sheet sizes and getting an accurate quote for your furniture or interior project.');
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Blog'=>''];include 'includes/breadcrumb.php';?></div>
<section class="project-hero blog-hero"><div class="container project-hero-inner"><div><span class="eyebrow">SABOO PLYWOOD JOURNAL</span><h1>Useful notes<br>for your next build.</h1><p>Read about plywood selection, product details and preparing a clear enquiry.</p></div><img src="https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1000&q=85" alt="Workshop table and woodworking tools" width="1000" height="650" fetchpriority="high"></div></section>
<section class="container blog-controls">
    <nav aria-label="Filter articles"><a class="<?=$topic===''?'selected':''?>" href="blog.php">All</a><?php foreach($topics as $slug=>$label):?><a class="<?=$topic===$slug?'selected':''?>" href="blog.php?<?=e(http_build_query(['topic'=>$slug]))?>"><?=e($label)?></a><?php endforeach;?></nav>
    <form action="blog.php" role="search"><label class="sr-only" for="blog-search">Search articles</label><input id="blog-search" name="q" type="search" value="<?=e($query)?>" placeholder="Search articles"><button aria-label="Search articles"><?=icon('search')?></button></form>
</section>
<?php if($lead):?>
<article class="container blog-featured">
    <a href="<?=e($link($lead))?>"><img src="<?=e($lead['image'])?>" alt="<?=e($lead['image_alt'])?>" width="900" height="600"></a>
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
