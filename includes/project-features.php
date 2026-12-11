<?php
/*
 * Completed projects as compact blocks: each project is a photo block and a detail block, and neighbours
 * swap which one is on top, so together they read as a chequerboard. Expects $workList from completedProjects().
 */
$wkCount=count($workList);
$wkCols=$wkCount<3?$wkCount:($wkCount===4?2:3);
?>
<?php if(!empty($workList[0]['sample'])):?><p class="cp-note"><strong>Preview.</strong> Stock photos and blank details, visible only on this computer. Your own photos and clients go in config/projects.php.</p><?php endif;?>
<div class="wk wk-c<?=$wkCols?>">
<?php foreach($workList as $index=>$project):
    $sample=!empty($project['sample']);
    $flip=$wkCols>1&&$index%$wkCols===1;
    $title=($project['title']??'')?:($sample?'Project name':$project['client']);
    $photo=($project['photo']??'')!==''&&is_file(__DIR__.'/../'.$project['photo'])?asset($project['photo']):($project['sample_photo']??'');
    $cells=[
        ['Client',$project['client']??'','Client name'],
        ['Location',$project['location']??'','Area, city'],
        ['Completed',$project['year']??'','Year'],
        ['Supplied',implode(', ',$project['materials']??[]),'Materials'],
    ];?>
    <article class="wk-item<?=$flip?' is-flip':''?>">
        <figure class="wk-photo"><?php if($photo):?><img src="<?=e($photo)?>" alt="<?=e($sample?'Sample interior photo':$title)?>" width="800" height="520" loading="lazy"><?php else:?><?=icon('image')?><?php endif;?></figure>
        <div class="wk-info">
            <p class="wk-kicker"><span><?=e(($project['type']??'')?:'Project')?></span><span>No. <?=str_pad((string)($index+1),2,'0',STR_PAD_LEFT)?></span></p>
            <h3><?=e($title)?></h3>
            <dl class="wk-facts">
            <?php foreach($cells as [$label,$value,$hint]):?>
                <div><dt><?=$label?></dt><dd><?=e($value!==''?$value:($sample?$hint:'—'))?></dd></div>
            <?php endforeach;?>
            </dl>
        </div>
    </article>
<?php endforeach;?>
</div>
