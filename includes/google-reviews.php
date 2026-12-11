<?php
/*
 * Home page: Google reviews. Only real reviews from database/reviews.json are ever shown.
 * While that list is empty, this computer (localhost) shows marked placeholders so the design can be seen;
 * the live site shows only the "Write a review" panel, and nothing at all if that link is empty too.
 */
$rv=loadReviews();
$rvPreview=!$rv['reviews']&&reviewPreviewAllowed();
$rvHasCards=$rv['reviews']||$rvPreview;
if(!$rvHasCards&&!$rv['write_url'])return;
$rvCards=$rv['reviews']?:array_fill(0,4,['name'=>'Customer name','text'=>'The customer’s Google review will appear here, in their own words, with their name, star rating and date.','rating'=>5,'date'=>null,'source'=>'google']);
?>
<section class="gr" aria-labelledby="gr-title">
<div class="container gr-in<?=$rvHasCards?'':' gr-solo'?>">
    <div class="gr-panel">
        <span class="gr-brand"><span class="gr-chip"><?=googleMark()?></span> Google Reviews</span>
        <h2 id="gr-title">What our customers say</h2>
        <?php if($rv['reviews']):?>
        <div class="gr-score"><strong><?=e(number_format($rv['rating'],1))?></strong><div><?=reviewStars($rv['rating'],'rv-stars rv-stars-lg')?><span>Based on <?=e(plural($rv['count'],'Google review'))?></span></div></div>
        <?php elseif($rvPreview):?>
        <div class="gr-score"><div><?=reviewStars(5,'rv-stars rv-stars-lg')?><span>Your Google rating and review count show here</span></div></div>
        <?php else:?>
        <p class="gr-lead">Bought from us? Share your experience and help others choose.</p>
        <?php endif;?>
        <div class="gr-actions">
            <?php if($rv['write_url']):?><a class="gr-btn gr-btn-write" href="<?=e($rv['write_url'])?>" target="_blank" rel="noopener"><?=googleMark()?> Write a review</a>
            <?php elseif($rvPreview):?><span class="gr-btn gr-btn-write" title="Add your Google review link in database/reviews.json"><?=googleMark()?> Write a review</span><?php endif;?>
            <?php if($rv['profile_url']):?><a class="gr-btn gr-btn-all" href="<?=e($rv['profile_url'])?>" target="_blank" rel="noopener">See all on Google <?=icon('arrow-right')?></a><?php endif;?>
        </div>
    </div>
    <?php if($rvHasCards):?>
    <div class="gr-list">
        <?php if($rvPreview):?><p class="gr-note"><strong>Preview.</strong> These cards are placeholders, visible only on this computer. Add real reviews in database/reviews.json.</p><?php endif;?>
        <div class="bs rv" data-slider>
            <button type="button" class="bs-btn bs-prev" aria-label="Previous reviews" disabled><?=icon('chevron-left')?></button>
            <div class="bs-track"><?php foreach($rvCards as $r):?>
                <article class="bs-item rv-card<?=$rvPreview?' is-placeholder':''?>">
                    <header class="rv-top">
                        <span class="rv-avatar" style="--h:<?=reviewHue($r['name'])?>" aria-hidden="true"><?=e(mb_strtoupper(mb_substr($r['name'],0,1)))?></span>
                        <div class="rv-who"><strong><?=e($r['name'])?></strong><?php if($age=reviewAge($r['date'])):?><small><?=e($age)?></small><?php elseif($rvPreview):?><small>Review date</small><?php endif;?></div>
                        <?php if($r['source']==='google'):?><span class="rv-g" title="Google review"><?=googleMark()?><span class="sr-only">Google review</span></span><?php endif;?>
                    </header>
                    <?=reviewStars($r['rating'])?>
                    <p class="rv-text"><?=nl2br(e($r['text']))?></p>
                    <button type="button" class="rv-more" hidden aria-expanded="false">Read more</button>
                </article>
            <?php endforeach;?></div>
            <button type="button" class="bs-btn bs-next" aria-label="Next reviews"><?=icon('chevron-right')?></button>
        </div>
    </div>
    <?php endif;?>
</div>
</section>
