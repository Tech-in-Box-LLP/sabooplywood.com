<?php
/* Site header: utility strip, main bar (logo, nav, search, cart, quote) and the mobile drawer. */
$hdGroups=$categoryGroups??[];
$hdPage=basename($_SERVER['SCRIPT_NAME'],'.php');
$hdActive=['index'=>'home','products'=>'products','product'=>'products','category'=>'products','category-group'=>'products','categories'=>'products','brands'=>'brands','brand'=>'brands','projects'=>'projects','about'=>'about','blog'=>'blog','blog-post'=>'blog','contact'=>'contact'][$hdPage]??'';
$hdPhone=!empty($site['phone'])?preg_replace('/[^+0-9]/','',$site['phone']):'';
$hdQuery=is_string($_GET['q']??null)?$_GET['q']:'';
$hdCartCount=cartCount();
$hdShop=!empty($hasProducts); // products listed: show cart and product search
$hdSearchLabel=$hdShop?'Search products':'Search brands or categories';
$hdPopular=array_slice(leafCategories(),0,6);
// Mega menu: pack the groups, in order, into at most 4 columns of similar height.
$hdCols=[];
if($hdGroups){
    $hdW=array_map(static fn($g)=>2+min(6,count($g['items']??[]))+(count($g['items']??[])>6?1:0),array_values($hdGroups));
    $hdMax=min(4,count($hdGroups));
    for($hdCap=max($hdW);$hdCap<=array_sum($hdW);$hdCap++){
        $hdCols=[];$hdCur_=[];$hdH=0;
        foreach(array_values($hdGroups) as $i=>$g){
            if($hdCur_&&$hdH+$hdW[$i]>$hdCap){$hdCols[]=$hdCur_;$hdCur_=[];$hdH=0;}
            $hdCur_[]=$g;$hdH+=$hdW[$i];
        }
        $hdCols[]=$hdCur_;
        if(count($hdCols)<=$hdMax)break;
    }
}
$hdNav=[ // key => [url, label, drawer icon, shown in desktop nav]
    'home'=>['index.php','Home','house',false],
    'products'=>[$hdShop?'products.php':'categories.php',$hdShop?'Products':'Categories','store',true],
    'categories'=>['categories.php','Categories','layout-grid',false],
    'brands'=>['brands.php','Brands','badge-check',true],
    'projects'=>['projects.php','Projects','hammer',true],
    'about'=>['about.php','About Us','info',true],
    'blog'=>['blog.php','Blog','book-open',true],
    'contact'=>['contact.php','Contact Us','phone',true],
];
if(!$hdShop)unset($hdNav['categories']);
$hdCur=static fn(string $key): string=>$hdActive===$key?' aria-current="page"':'';
?>
<header class="site-header hd">
<div class="hd-strip"><div class="container hd-strip-in">
    <p>Plywood, doors, laminates &amp; hardware — get a free quote on WhatsApp.</p>
    <div class="hd-strip-links">
        <?php if($hdPhone):?><a href="tel:<?=e($hdPhone)?>"><?=icon('phone')?><?=e($site['phone'])?></a><?php endif;?>
        <?php if(whatsappReady()):?><a href="<?=e(whatsappUrl())?>" target="_blank" rel="noopener"><?=waIcon()?>WhatsApp us</a><?php endif;?>
    </div>
</div></div>
<div class="hd-main"><div class="container hd-bar">
    <button type="button" class="icon-button menu-open hd-menu" aria-label="Open navigation" aria-expanded="false" aria-controls="site-drawer"><?=icon('menu')?></button>
    <a href="index.php" class="logo hd-logo" aria-label="Saboo Plywood home"><span class="logo-mark">S<span>／</span></span><span class="hd-wordmark">SABOO<small>PLYWOOD</small></span></a>

    <nav class="hd-nav" aria-label="Main navigation"><ul>
    <?php foreach($hdNav as $key=>[$url,$label,$ico,$inNav]):if(!$inNav)continue;?>
        <?php if($key==='products'):?>
        <li class="hd-has-mega">
            <a class="hd-link hd-trigger" href="<?=$url?>" aria-haspopup="true" aria-expanded="false"<?=$hdCur($key)?>><?=$label?><?=icon('chevron-down')?></a>
            <div class="hd-mega"><div class="hd-mega-grid" style="--cols:<?=max(1,count($hdCols))?>">
                <?php foreach($hdCols as $col):?>
                <div class="hd-mega-col">
                    <?php foreach($col as $g):?>
                    <section class="hd-mega-group">
                        <a class="hd-mega-title" href="category-group.php?slug=<?=e($g['slug'])?>"><?=e($g['name'])?></a>
                        <ul>
                        <?php foreach(array_slice($g['items']??[],0,6) as $c):?><li><a href="category.php?slug=<?=e($c['slug'])?>"><?=e($c['name'])?></a></li><?php endforeach;?>
                        <?php if(count($g['items']??[])>6):?><li><a class="hd-mega-more" href="category-group.php?slug=<?=e($g['slug'])?>">View all <?=icon('arrow-right')?></a></li><?php endif;?>
                        </ul>
                    </section>
                    <?php endforeach;?>
                </div>
                <?php endforeach;?>
                <aside class="hd-mega-promo">
                    <strong>Not sure what to pick?</strong>
                    <p>Tell us where you’ll use it and we’ll suggest the right board, thickness and size.</p>
                    <?php whatsappButton('Ask on WhatsApp','Hello Saboo Plywood, I need help choosing the right material.','btn-wa hd-promo-btn');?>
                    <?php if($hdShop):?><a class="hd-mega-all" href="products.php">Browse all products <?=icon('arrow-right')?></a><?php endif;?>
                    <a class="hd-mega-all" href="categories.php">All categories <?=icon('arrow-right')?></a>
                </aside>
            </div></div>
        </li>
        <?php else:?>
        <li><a class="hd-link" href="<?=$url?>"<?=$hdCur($key)?>><?=$label?></a></li>
        <?php endif;?>
    <?php endforeach;?>
    </ul></nav>

    <form class="hd-search" action="<?=$hdShop?'products.php':'search.php'?>" method="get" role="search">
        <label class="sr-only" for="hd-q"><?=e($hdSearchLabel)?></label>
        <input id="hd-q" name="q" type="search" placeholder="<?=e($hdSearchLabel)?>…" autocomplete="off" enterkeyhint="search" value="<?=e($hdQuery)?>">
        <button type="submit" class="hd-search-go" aria-label="<?=e($hdSearchLabel)?>"><?=icon('search')?></button>
        <button type="button" class="hd-search-close" aria-label="Close search"><?=icon('x')?></button>
        <?php if($hdPopular):?>
        <div class="hd-suggest">
            <span class="hd-suggest-label">Popular categories</span>
            <div class="hd-suggest-chips"><?php foreach($hdPopular as $c):?><a href="category.php?slug=<?=e($c['slug'])?>"><?=e($c['name'])?></a><?php endforeach;?></div>
            <a class="hd-suggest-all" href="<?=$hdShop?'products.php':'categories.php'?>">Browse all <?=$hdShop?'products':'categories'?> <?=icon('arrow-right')?></a>
        </div>
        <?php endif;?>
    </form>

    <div class="hd-actions">
        <button type="button" class="hd-icon hd-search-toggle" aria-label="<?=e($hdSearchLabel)?>" aria-expanded="false"><?=icon('search')?></button>
        <?php if($hdShop):?><a class="hd-icon hd-cart" href="cart.php" aria-label="Cart, <?=$hdCartCount?> items"><?=icon('shopping-bag')?><span class="hd-badge" data-cart-count<?=$hdCartCount?'':' hidden'?>><?=$hdCartCount?></span></a><?php endif;?>
        <a class="hd-quote" href="contact.php">Get a quote</a>
    </div>
</div></div>
</header>

<dialog class="mobile-drawer hd-drawer" id="site-drawer" aria-label="Navigation">
    <div class="hd-d-head">
        <a href="index.php" class="logo hd-logo" aria-label="Saboo Plywood home"><span class="logo-mark">S<span>／</span></span><span class="hd-wordmark">SABOO<small>PLYWOOD</small></span></a>
        <button type="button" class="icon-button menu-close hd-menu-x" aria-label="Close navigation"><?=icon('x')?></button>
    </div>
    <div class="hd-d-body">
        <form class="hd-d-search" action="<?=$hdShop?'products.php':'search.php'?>" method="get" role="search">
            <label class="sr-only" for="hd-dq"><?=e($hdSearchLabel)?></label>
            <?=icon('search')?><input id="hd-dq" name="q" type="search" placeholder="<?=e($hdSearchLabel)?>…" autocomplete="off" enterkeyhint="search">
        </form>
        <div class="hd-d-nav" role="navigation" aria-label="Mobile navigation"><ul>
        <?php foreach($hdNav as $key=>[$url,$label,$ico]):?>
            <li><a href="<?=$url?>"<?=$hdCur($key)?>><?=icon($ico)?><span><?=$label?></span></a></li>
        <?php endforeach;?>
        </ul></div>
        <?php if($hdGroups):?>
        <p class="hd-d-label">Shop by category</p>
        <div class="hd-d-cats">
        <?php foreach($hdGroups as $g):?>
            <details>
                <summary><?=e($g['name'])?><?=icon('chevron-down')?></summary>
                <ul>
                    <li><a href="category-group.php?slug=<?=e($g['slug'])?>">All <?=e($g['name'])?></a></li>
                    <?php foreach($g['items']??[] as $c):?><li><a href="category.php?slug=<?=e($c['slug'])?>"><?=e($c['name'])?></a></li><?php endforeach;?>
                </ul>
            </details>
        <?php endforeach;?>
        </div>
        <?php endif;?>
    </div>
    <div class="hd-d-foot">
        <?php whatsappButton('WhatsApp us','Hello Saboo Plywood, I would like a quote.','btn-wa');?>
        <?php if($hdPhone):?><a class="hd-d-call" href="tel:<?=e($hdPhone)?>"><?=icon('phone')?>Call</a><?php else:?><a class="hd-d-call" href="contact.php"><?=icon('send')?>Enquire</a><?php endif;?>
    </div>
</dialog>
