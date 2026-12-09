<?php
// Old address, kept so existing links and bookmarks keep working.
$slug=is_string($_GET['slug']??null)?$_GET['slug']:'';
header('Location: category.php?slug='.rawurlencode($slug),true,301);
