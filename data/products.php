<?php
$products = require __DIR__.'/products-plywood.php';
$expanded = require __DIR__.'/expanded-catalogue.php';
return array_merge($products, $expanded['products']);
