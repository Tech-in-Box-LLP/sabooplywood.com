<?php
$categories = require __DIR__.'/categories-plywood.php';
$expanded = require __DIR__.'/expanded-catalogue.php';
return array_merge($categories, $expanded['categories']);
