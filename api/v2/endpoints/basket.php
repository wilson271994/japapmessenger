<?php

$data = array();

$limit = (!empty($_POST['limit'])) ? (int) $_POST['limit'] : 35;
$offset = (!empty($_POST['offset'])) ? (int) $_POST['offset'] : 0;

if(empty($_POST['user_id'])){
    $error_code    = 500;
    $error_message = 'user_id can not be empty';
}

$user_id            = Wo_Secure($_POST['user_id']);
$product_id         = Wo_Secure($_POST['product_id']);
$basket_item_id     = Wo_Secure($_POST['units']);
$units              = Wo_Secure($_POST['units']);
$id                 = Wo_Secure($_POST['id']);
$type               = Wo_Secure($_POST['type']);

if(!empty($type)){
    if($type == 'get_basket'){
        $data       = Wo_UserBasket($user_id);
    }
    if($type == 'add_to_basket'){
        if(empty($units)){
            $error_code    = 500;
            $error_message = 'units can not be empty';
        }

        if(empty($product_id)){
            $error_code    = 500;
            $error_message = 'product_id can not be empty';
        }

        $data = Wo_AddProductToBasket($user_id, $product_id, $units);
    }

    if($type == 'remove_from_basket'){
        if(empty($id)){
            $error_code    = 500;
            $error_message = 'id can not be empty';
        }
        if(empty($user_id)){
            $error_code    = 500;
            $error_message = 'user_id can not be empty';
        }
        $data = Wo_RemoveProductFromBasket($id, $user_id);
    }

    if($type == 'update_qty_basket'){
        if(empty($id)){
            $error_code    = 500;
            $error_message = 'id can not be empty';
        }
        if(empty($user_id)){
            $error_code    = 500;
            $error_message = 'user_id can not be empty';
        }
        if(empty($units)){
            $error_code    = 500;
            $error_message = 'units can not be empty';
        }
        $data = Wo_UpdateQtyProductInBasket($id, $user_id, $units);
    }

    if($type == 'clear_basket'){
        if(empty($user_id)){
            $error_code    = 500;
            $error_message = 'user_id can not be empty';
        }
        $data = Wo_ClearBasket($user_id);
    }
}else{
    $error_code    = 500;
    $error_message = 'type can not be empty';
}

$response_data = $data;