<?php require 'functions/helpers.php';pageStart('Image Credits','Sources and licences of the photographs used on the Saboo Plywood website.'); ?>
<div class="container utility-breadcrumb"><?php $crumbs=['Image credits'=>''];include 'includes/breadcrumb.php';?></div>
<section class="container supporting-page-heading"><span class="eyebrow">PHOTOGRAPHS</span><h1>Image credits</h1><p>Photographs on this website are representative: the actual product, shade, grain and design may differ.</p></section>
<section class="container section credits">
    <p>The photographs listed below are from Wikimedia Commons and are used under the licence shown, resized or cropped to fit the page. Most other photographs are from <a href="https://unsplash.com/license" target="_blank" rel="noopener">Unsplash</a> and <a href="https://www.pexels.com/license/" target="_blank" rel="noopener">Pexels</a> under their free licences.</p>
    <ul>
    <?php foreach(require 'config/image-credits.php' as $c):?>
        <li><strong><?=e($c['subject'])?>:</strong> <a href="<?=e($c['source'])?>" target="_blank" rel="noopener"><?=e($c['title'])?></a> by <?=e($c['author'])?>, <a href="<?=e($c['licence_url'])?>" target="_blank" rel="noopener"><?=e($c['licence'])?></a></li>
    <?php endforeach;?>
    </ul>
</section>
<?php pageEnd();?>
