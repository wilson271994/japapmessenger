<?php
if ($wo['loggedin'] == false) {
    header("Location: " . Wo_SeoLink('index.php?link1=welcome'));
    exit();
}


if (!$wo['config']['can_use_affiliate']) {
    $wo['config']['affiliate_system'] = 0;
}

$page         = './themes/' . $wo['config']['theme'] . '/layout/' . 'gourl_success' . '.phtml';
    $page_content = '';
    ob_start();

    require($page);
    
$wo['description'] = $wo['config']['siteDesc'];
$wo['keywords']    = $wo['config']['siteKeywords'];
$wo['page']        = 'GoUrl';
$wo['title']       = $wo['lang']['setting'] . ' | ' . $wo['config']['siteTitle'];
$wo['content']  = 1;
//$wo['content']     = Wo_LoadPage('gourl');



