<?php
$site = require __DIR__.'/../config/site.php';
require_once __DIR__.'/db.php';
require_once __DIR__.'/catalogue-data.php';
require_once __DIR__.'/blog-data.php';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function findBy(array $items,string $key,$value): ?array { foreach($items as $item) if((string)$item[$key]===(string)$value) return $item; return null; }
function icon($name,$class=''): string { return '<i data-lucide="'.e($name).'" class="'.e($class).'" aria-hidden="true"></i>'; }
function plural(int $count,string $one,string $many=''): string { return $count.' '.($count===1?$one:($many?:$one.'s')); }

/** Shown when MySQL is stopped or the setup script has not been run. */
function catalogueUnavailable(Throwable $error): never {
    global $site;
    error_log('Catalogue unavailable: '.$error->getMessage());
    http_response_code(503);
    header('Retry-After: 300');
    $hint = $site['environment']==='development' ? '<p><small>Developer note: start MySQL in XAMPP, check admin/config/database.php, then run <code>php database/setup.php</code>.</small></p>' : '';
    echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Temporarily unavailable | '.e($site['name']).'</title><body style="font-family:sans-serif;text-align:center;padding:12vh 20px;color:#32241c;background:#fcf8f2"><h1>We’ll be right back.</h1><p>Our catalogue is temporarily unavailable. Please call '.e($site['phone']).'.</p>'.$hint;
    exit;
}

try {
    ['brands'=>$brands,'categories'=>$categories,'categoryGroups'=>$categoryGroups,'products'=>$products] = loadCatalogue();
} catch (PDOException $error) {
    catalogueUnavailable($error);
}
/** Without any products the site works as a category and brand directory (no cart, no product search). */
$hasProducts=(bool)$products;

/** The main category a category belongs to (with its sub-categories in "items"). */
function mainCategoryOf(array $category): ?array { global $categoryGroups; return findBy($categoryGroups,'id',$category['parent_id']?:$category['id']); }
/** A main category covers its sub-categories as well. */
function categoryIds(array $category): array { $group=$category['parent_id']?null:mainCategoryOf($category); return array_merge([$category['id']],array_column($group['items']??[],'id')); }
function productsIn(array $category): array { global $products; $ids=categoryIds($category); return array_values(array_filter($products,fn($p)=>in_array($p['category_id'],$ids,true))); }
/** Brands that sell a category (a main category covers its sub-categories). Follows the brand order. */
function brandsIn(array $category): array { global $brands; $ids=$category['brand_ids']??[]; return array_values(array_filter($brands,fn($b)=>in_array($b['id'],$ids,true))); }
/** What a brand sells, as a list of ['group'=>main category, 'items'=>its sub-categories the brand covers]. */
function categoriesOfBrand(array $brand): array { global $categoryGroups; $out=[]; foreach($categoryGroups as $group){ $items=array_values(array_filter($group['items'],fn($i)=>in_array($i['id'],$brand['category_ids']??[],true))); if($items) $out[]=['group'=>$group,'items'=>$items]; } return $out; }
function categoryUrl(array $category): string { return ($category['parent_id']?'category.php':'category-group.php').'?slug='.rawurlencode($category['slug']); }
/** The categories a customer actually picks from: sub-categories, plus main categories without any. */
function leafCategories(): array { global $categoryGroups; $out=[]; foreach($categoryGroups as $group) array_push($out,...($group['items']?:[$group])); return $out; }
function thicknessOptions(array $items): array { $values=[]; foreach($items as $p) foreach($p['variants'] as $variant) if(!empty($variant['Thickness'])) $values[$variant['Thickness']]=true; $values=array_map('strval',array_keys($values)); usort($values,fn($a,$b)=>(float)$a<=>(float)$b); return $values; }
function hasSamples(array $items): bool { return (bool)array_filter(array_column($items,'is_illustrative')); }
/** Brand logo from the admin, or the name set as a wordmark. */
function brandMark(array $brand,string $class='brand-wordmark'): string { return $brand['logo'] ? '<span class="'.e($class).' has-logo"><img src="'.e($brand['logo']).'" alt="'.e($brand['name']).'" loading="lazy"></span>' : '<span class="'.e($class).' brand-'.e($brand['slug']).'">'.e($brand['name']).'</span>'; }

/** Adds the file's change time so browsers fetch a new copy after an update. */
function asset(string $path): string { return $path.'?v='.@filemtime(__DIR__.'/../'.$path); }
// The logo: stacked-sheets mark and name. $dark is the version for walnut backgrounds.
function siteLogo(bool $dark=false,bool $since=false): string { global $site; return '<img src="'.asset('assets/images/logo-mark'.($dark?'-light':'').'.svg').'" alt="" width="92" height="96"><span class="brand-name"><b>SABOO</b><i>plywood</i>'.($since?'<small>SINCE '.e($site['established']).'</small>':'').'</span>'; }
function absoluteUrl(string $path): string { global $site; return preg_match('#^https?://#i',$path) ? $path : $site['url'].'/'.ltrim($path,'/'); }
function pageStart($title,$description,$query='',$image=''): void {
    global $site,$brands,$categories,$categoryGroups,$products,$hasProducts;
    $GLOBALS['pageTitle']=$title;
    $GLOBALS['pageDescription']=$description;
    $file=basename($_SERVER['SCRIPT_NAME']);
    $GLOBALS['canonical']=$site['url'].'/'.($file==='index.php'?'':$file).$query; // the home page is the bare domain
    $GLOBALS['pageImage']=absoluteUrl($image ?: 'https://images.pexels.com/photos/7479035/pexels-photo-7479035.jpeg?auto=compress&cs=tinysrgb&w=1200&h=1000&fit=crop');
    jsonLd(organizationSchema());
    include __DIR__.'/../includes/header.php';
}
function pageEnd(): void { global $site,$brands,$categories,$categoryGroups,$products,$hasProducts; include __DIR__.'/../includes/footer.php'; }
function renderProducts($items): void { global $brands,$categories,$site; foreach($items as $product) include __DIR__.'/../includes/product-card.php'; }
function sectionHead($eyebrow,$title,$link='',$label='View all'): void { echo '<div class="section-heading"><div><span class="eyebrow">'.e($eyebrow).'</span><h2>'.e($title).'</h2></div>'; if($link) echo '<a class="text-link" href="'.e($link).'">'.e($label).' '.icon('arrow-up-right').'</a>'; echo '</div>'; }
function notFound($type): never { http_response_code(404); pageStart($type.' not found','This catalogue entry could not be found.'); echo '<section class="container page-hero"><span class="eyebrow">404</span><h1>'.e($type).' not found</h1><p>Explore our catalogue to find another material.</p><a class="btn" href="categories.php">Browse categories</a></section>'; pageEnd(); exit; }
require_once __DIR__.'/products.php'; require_once __DIR__.'/whatsapp.php'; require_once __DIR__.'/cart.php'; require_once __DIR__.'/seo.php'; require_once __DIR__.'/reviews.php'; require_once __DIR__.'/projects.php';
