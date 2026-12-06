<?php
$site = require __DIR__.'/../config/site.php';
$brands = require __DIR__.'/../data/brands.php';
$categories = require __DIR__.'/../data/categories.php';
$categoryGroups = require __DIR__.'/../data/taxonomy.php';
$products = require __DIR__.'/../data/products.php';
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function findBy(array $items,string $key,$value): ?array { foreach($items as $item) if((string)$item[$key]===(string)$value) return $item; return null; }
function icon($name,$class=''): string { return '<i data-lucide="'.e($name).'" class="'.e($class).'" aria-hidden="true"></i>'; }
function pageStart($title,$description,$query=''): void { global $site,$brands,$categories,$categoryGroups; $GLOBALS['pageTitle']=$title; $GLOBALS['pageDescription']=$description; $GLOBALS['canonical']=$site['url'].'/'.basename($_SERVER['SCRIPT_NAME']).$query; include __DIR__.'/../includes/header.php'; }
function pageEnd(): void { global $site,$brands,$categories,$categoryGroups; include __DIR__.'/../includes/footer.php'; }
function renderProducts($items): void { global $brands,$categories,$site; foreach($items as $product) include __DIR__.'/../includes/product-card.php'; }
function sectionHead($eyebrow,$title,$link='',$label='View all'): void { echo '<div class="section-heading"><div><span class="eyebrow">'.e($eyebrow).'</span><h2>'.e($title).'</h2></div>'; if($link) echo '<a class="text-link" href="'.e($link).'">'.e($label).' '.icon('arrow-up-right').'</a>'; echo '</div>'; }
function notFound($type): never { http_response_code(404); pageStart($type.' not found','This catalogue entry could not be found.'); echo '<section class="container page-hero"><span class="eyebrow">404</span><h1>'.e($type).' not found</h1><p>Explore our catalogue to find another material.</p><a class="btn" href="products.php">Browse products</a></section>'; pageEnd(); exit; }
require_once __DIR__.'/products.php'; require_once __DIR__.'/whatsapp.php';
