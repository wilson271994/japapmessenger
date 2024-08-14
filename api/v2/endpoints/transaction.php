<?php
$data = array();

$limit = (!empty($_POST['limit'])) ? (int) $_POST['limit'] : 35;
$offset = (!empty($_POST['offset'])) ? (int) $_POST['offset'] : 0;

if(empty($_POST['user_id'])){
    $error_code    = 500;
    $error_message = 'user_id can not be empty';
}

$user_id            = Wo_Secure($_POST['user_id']);
$type               = Wo_Secure($_POST['type']);

if(!empty($type) && $type == 'get_all'){
    $data = Wo_GetAllTransactionHistory($user_id);
}else{
    $error_code    = 500;
    $error_message = 'type can not be empty';
}
$response_data = $data;