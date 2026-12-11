<?php
// The "All products" page was removed. This only sends old links and bookmarks somewhere useful:
// a search goes to the search page, everything else to Categories.
$query=is_string($_GET['q']??null)?trim($_GET['q']):'';
header('Location: '.($query!==''?'search.php?q='.rawurlencode($query):'categories.php'),true,301);
exit;
