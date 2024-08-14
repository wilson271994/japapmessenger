<?php

$data = array();

$limit = (!empty($_POST['limit'])) ? (int) $_POST['limit'] : 35;
$offset = (!empty($_POST['offset'])) ? (int) $_POST['offset'] : 0;
$user_id            = Wo_Secure($_POST['user_id']);
$id                 = Wo_Secure($_POST['id']);
$type               = Wo_Secure($_POST['type']);


if(empty($_POST['user_id'])){
    $error_code    = 500;
    $error_message = 'user_id can not be empty';
}

if(empty($id)){
    $error_code    = 500;
    $error_message = 'id can not be empty';
}

if(!empty($type)){
    if($type == 'read'){
        $data = Wo_ReadNotification($id, $user_id);
    }
    if($type == 'delete'){
        $data = Wo_DeleteNotification($id, $user_id);
    }
}else{
    $error_code    = 500;
    $error_message = 'type can not be empty';
}

$response_data = $data;