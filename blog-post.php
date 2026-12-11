<?php
require 'functions/helpers.php';
$post=blogPost(is_string($_GET['slug']??null)?$_GET['slug']:'');
if(!$post)notFound('Article');
$recent=array_values(array_filter(latestPosts(5),fn($p)=>$p['id']!==$post['id']));
$link=fn(array $p)=>'blog-post.php?slug='.rawurlencode($p['slug']);
pageStart($post['seo_title']?:$post['title'],$post['meta_description']?:$post['excerpt'],'?slug='.rawurlencode($post['slug']),$post['image']);
jsonLd(['@type'=>'Article','headline'=>$post['title'],'description'=>$post['meta_description']?:$post['excerpt'],'image'=>[absoluteUrl($post['image'])],'datePublished'=>date('c',strtotime($post['date'])),'author'=>['@type'=>'Organization','name'=>$post['author']!==''?$post['author']:$site['name']],'publisher'=>['@id'=>$site['url'].'/#organization','@type'=>'Organization','name'=>$site['name']],'mainEntityOfPage'=>$GLOBALS['canonical']]);
if(!empty($post['faqs']))jsonLd(faqSchema(array_column($post['faqs'],'answer','question')));
?>
<div class="container utility-breadcrumb"><?php $crumbs=['Blog'=>'blog.php',$post['title']=>''];include 'includes/breadcrumb.php';?></div>
<article class="container article-layout">
    <div class="article-main">
        <?php if($post['topic']!==''):?><span class="eyebrow"><?=e($post['topic'])?></span><?php endif;?>
        <h1><?=e($post['title'])?></h1>
        <p class="article-intro"><?=e($post['excerpt'])?></p>
        <div class="article-meta"><?=e($post['author']!==''?$post['author']:$site['name'])?> <span>·</span> <?=e($post['date'])?> <span>·</span> <?=e($post['reading'])?></div>
        <img class="article-feature-image" src="<?=e($post['image'])?>" alt="<?=e($post['image_alt'])?>" width="1200" height="650" fetchpriority="high">
        <div class="article-body">
            <?php
            // Images uploaded in the editor point at the admin; make them work from the site root on any domain.
            echo preg_replace('#(src=")(?:(?:https?://[^"/]+)?(?:/[^"/]+)*?/admin/public/|(?:\.\./)+)uploads/#','$1admin/public/uploads/',$post['content']);
            ?>
            <aside class="catalogue-disclosure"><?=icon('info')?>Need help choosing the right material? Message us on WhatsApp or send us your requirement for a quote.</aside>
        </div>
        <?php if($post['tags']):?><div class="article-tags"><?php foreach($post['tags'] as $tag):?><span><?=e($tag)?></span><?php endforeach;?></div><?php endif;?>
        <?php if($post['faqs']):?><section class="article-faq"><h2>FAQs</h2><?php foreach($post['faqs'] as $faq):?><details><summary><?=e($faq['question'])?><span><?=icon('plus')?></span></summary><p><?=nl2br(e(strip_tags($faq['answer'])))?></p></details><?php endforeach;?></section><?php endif;?>
    </div>
    <aside class="article-sidebar">
        <?php if($recent):?><h2>Recent Guides</h2><?php foreach(array_slice($recent,0,4) as $other):?><a class="recent-blog-link" href="<?=e($link($other))?>"><span><?=icon('book-open')?></span><?=e($other['title'])?></a><?php endforeach;?><?php endif;?>
        <h2>Explore the catalogue</h2>
        <a href="categories.php">Browse product categories <?=icon('arrow-up-right')?></a>
        <a href="contact.php">Ask about a requirement <?=icon('arrow-up-right')?></a>
    </aside>
</article>
<?php if($recent):?><section class="container section article-related"><div class="wire-section-heading"><span></span><h2>Related Guides</h2><span></span></div><div class="home-blog-grid"><?php foreach(array_slice($recent,0,3) as $other):?><article><a href="<?=e($link($other))?>"><img src="<?=e($other['image'])?>" alt="<?=e($other['image_alt'])?>" width="400" height="300" loading="lazy"></a><div><h3><?=e($other['title'])?></h3><a href="<?=e($link($other))?>">Read guide <?=icon('arrow-right')?></a></div></article><?php endforeach;?></div></section><?php endif;?>
<?php pageEnd();?>
