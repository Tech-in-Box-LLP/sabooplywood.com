<?php
function filteredProducts($source): array {
    global $brands,$categories;
    $text=fn(string $key):string=>is_string($_GET[$key]??null)?trim($_GET[$key]):'';
    $q=$text('q'); $thickness=$text('thickness'); $application=$text('application');
    $brand=(int)($_GET['brand']??0);
    // Choosing a main category includes everything in its sub-categories.
    $selected=($id=(int)($_GET['category']??0)) ? findBy($categories,'id',$id) : null;
    $categoryFilter=$id ? ($selected?categoryIds($selected):[$id]) : [];

    $result=array_values(array_filter($source,function($p)use($q,$categoryFilter,$brand,$application,$thickness,$brands,$categories){
        if($thickness && !in_array($thickness,array_column($p['variants'],'Thickness'),true)) return false;
        if($categoryFilter && !in_array($p['category_id'],$categoryFilter,true)) return false;
        if($brand && $p['brand_id']!==$brand) return false;
        if($application && !in_array($application,$p['applications'],true)) return false;
        if($q==='') return true;
        $haystack=implode(' ',[$p['name'],$p['sku'],$p['short_description'],
            implode(' ',array_merge([],...array_map('array_values',$p['variants']))),
            findBy($brands,'id',$p['brand_id'])['name']??'',
            findBy($categories,'id',$p['category_id'])['name']??'']);
        return stripos($haystack,$q)!==false;
    }));

    $sort=$_GET['sort']??'featured';
    if($sort==='az') usort($result,fn($a,$b)=>strcasecmp($a['name'],$b['name']));
    elseif($sort==='za') usort($result,fn($a,$b)=>strcasecmp($b['name'],$a['name']));
    elseif($sort==='newest') usort($result,fn($a,$b)=>[$b['created_at'],$b['id']]<=>[$a['created_at'],$a['id']]);
    else usort($result,fn($a,$b)=>(int)$b['is_featured']<=>(int)$a['is_featured']);
    return $result;
}

function catalogue($source,$fixed=[]): void {
    global $brands,$categories;
    $results=filteredProducts($source);
    $total=count($results);
    $pages=max(1,(int)ceil($total/12));
    $page=max(1,min($pages,(int)($_GET['page']??1)));
    include __DIR__.'/../includes/catalogue.php';
}
