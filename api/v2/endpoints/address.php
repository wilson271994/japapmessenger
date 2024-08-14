<?php
$data = array();

$limit = (!empty($_POST['limit'])) ? (int) $_POST['limit'] : 35;
$offset = (!empty($_POST['offset'])) ? (int) $_POST['offset'] : 0;

if(empty($_POST['user_id'])){
    $error_code    = 500;
    $error_message = 'user_id can not be empty';
}

$user_id            = Wo_Secure($_POST['user_id']);
$name               = Wo_Secure($_POST['name']);
$phone              = Wo_Secure($_POST['phone']);
$country            = Wo_Secure($_POST['country']);
$city               = Wo_Secure($_POST['city']);
$zip                = Wo_Secure($_POST['zip']);
$address            = Wo_Secure($_POST['address']);
$id                 = Wo_Secure($_POST['id']);
$type               = Wo_Secure($_POST['type']);

if(!empty($type)){
    if($type == 'get_address'){
        $data       = Wo_UserAddresses($user_id);
    }
    if($type == 'create_address'){
        if(empty($name)){
            $error_code    = 500;
            $error_message = 'name can not be empty';
        }
        if(empty($phone)){
            $error_code    = 500;
            $error_message = 'phone can not be empty';
        }
        if(empty($country)){
            $error_code    = 500;
            $error_message = 'country can not be empty';
        }
        if(empty($city)){
            $error_code    = 500;
            $error_message = 'city can not be empty';
        }
        if(empty($zip)){
            $error_code    = 500;
            $error_message = 'zip can not be empty';
        }
        if(empty($address)){
            $error_code    = 500;
            $error_message = 'address can not be empty';
        }

        $data =  Wo_CreateUserAddress($user_id, $name, $phone, $country, $city, $zip, $address);
    }
    if($type == 'update_address'){
        $data =  Wo_UpdateUserAddress($user_id, $name, $phone, $country, $city, $zip, $address, $id);
    }

    if($type == 'delete_address'){
        if(empty($id)){
            $error_code    = 500;
            $error_message = 'id can not be empty';
        }
        $data = Wo_DeleteUserAddress($user_id, $id);
    }
}else{
    $error_code    = 500;
    $error_message = 'type can not be empty';
}

$response_data = $data;