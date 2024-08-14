<?php
// +------------------------------------------------------------------------+
// | @author Deen Doughouz (DoughouzForest)
// | @author_url 1: http://www.wowonder.com
// | @author_url 2: http://codecanyon.net/user/doughouzforest
// | @author_email: wowondersocial@gmail.com   
// +------------------------------------------------------------------------+
// | WoWonder - The Ultimate Social Networking Platform
// | Copyright (c) 2018 WoWonder. All rights reserved.
// +------------------------------------------------------------------------+
$response_data = array(
    'api_status' => 400
);

$required_fields =  array(
                        'paypal',
                        'bank',
                        'mobile_money'
                    );
if (!empty($_POST['type']) && in_array($_POST['type'], $required_fields)) {
    if ($_POST['type'] == 'paypal') {
        if (empty($_POST['paypal_email'])) {
            $error_code    = 5;
            $error_message = 'paypal_email can not be empty';
        }
        elseif (!filter_var($_POST['paypal_email'], FILTER_VALIDATE_EMAIL)) {
            $error_code    = 6;
            $error_message = 'invalid email';
        }else{
            $userU  = Wo_UpdateUserData($wo['user']['user_id'], array(
                        'paypal_email' => $_POST['paypal_email']
                    ));
        }
    }
    if ($_POST['type'] == 'bank') {
        if (empty($_POST['iban']) || empty($_POST['country']) || empty($_POST['full_name']) || empty($_POST['swift_code'])) {
            $error_code    = 7;
            $error_message = 'please check details';
        }
        elseif (empty($_POST['amount']) || !is_numeric($_POST['amount'])) {
            $error_code    = 8;
            $error_message = 'amount can not be empty';
        }
        elseif (Wo_IsUserPaymentRequested($wo['user']['user_id']) === true) {
            $error_code    = 9;
            $error_message = 'you have pending request';
        } 
    }
    if ($_POST['type'] == 'mobile_money') {
        if (empty($_POST['contact_mobile']) || empty($_POST['momo_company']) || empty($_POST['contact_name'])) { 
            $error_code    = 10;
            $error_message = 'please check details';
        }
        elseif (empty($_POST['amount']) || !is_numeric($_POST['amount'])) {
            $error_code    = 8;
            $error_message = 'amount can not be empty';
        }
        elseif (Wo_IsUserPaymentRequested($wo['user']['user_id']) === true) {
            $error_code    = 9;
            $error_message = 'you have pending request';
        }
    }

    $request_data = array();

    //Calculation in USD
    $usd_amount = $_POST['amount'];
    $fees = $wo['config']['transaction_fee'];
    $fees_charged = $usd_amount*$fees/100;
    $final_amount = $usd_amount -  $fees_charged;
    $full_amount = $usd_amount;

    //Calculation with conversion rate
    $fees_rate = 0;
    $fees_charged_rate = 0; 
    $final_rate = 0;
    $full_amount_rate = 0;
    if (!empty($_POST['currency_rate']) || $_POST['currency_rate']!= 0 ) {
        $full_amount_rate = $usd_amount*$_POST['currency_rate'];
        $fees_rate = $fees*$_POST['currency_rate'];
        $fees_charged_rate = $full_amount_rate*$fees/100;
        $final_amount_rate = $full_amount_rate - $fees_charged_rate;
    } 

    $time        = time();

    $request_data = array(
        "wallet_type"               => 1,
        "user_id"                   => Wo_Secure($wo['user']['user_id']),
        "amount"                    => Wo_Secure($final_amount),
        "full_amount"               => $full_amount,
        'fees'                      => Wo_Secure($fees),
        "final"                     => Wo_Secure($final_amount),
        "amount_rated"              => $final_amount_rate,
        'fees_rated'                => Wo_Secure($fees_rate),
        "full_amount_rated"         => Wo_Secure($full_amount_rate),
        "iban"                      => !empty($_POST['iban']) ? Wo_Secure($_POST['iban']) : "",
        "country"                   => Wo_Secure($userdata['country']),
        "full_name"                 => !empty($_POST['full_name']) ? Wo_Secure($_POST['full_name']) : Wo_Secure($userdata['name']),
        "swift_code"                => !empty($_POST['swift_code']) ? Wo_Secure($_POST['swift_code']) : "",
        "address"                   => Wo_Secure($userdata['address']),
        "type"                      => !empty($_POST['withdraw_method']) ? Wo_Secure($_POST['withdraw_method']) : "",
        "transfer_info"             => !empty($transfer_info) ? Wo_Secure($transfer_info) : "",
        "withdraw_country"          => !empty($_POST['country']) ? Wo_Secure($_POST['country']) : "",
        "personnel_info"            => !empty($_POST['personnel_info']) ? Wo_Secure($_POST['personnel_info']) : "",
        "sender_bank"               => !empty($_POST['sender_bank']) ? Wo_Secure($_POST['sender_bank']) : "",
        "currency_rate"             => !empty($_POST['currency_rate']) ? Wo_Secure($_POST['currency_rate']) : "",
        "currency_name"             => !empty($_POST['currency_name']) ? Wo_Secure($_POST['currency_name']) : "",
        "personnel_key"             => !empty($_POST['personnel_key']) ? Wo_Secure($_POST['personnel_key']) : "",
        'fees_charged'              => Wo_Secure($fees_charged),
        "contact_name"              => !empty($_POST['contact_name']) ? Wo_Secure($_POST['contact_name']) : "",
        "contact_mobile"            => !empty($_POST['contact_mobile']) ? Wo_Secure($_POST['contact_mobile']) : "",
        "momo_company"              => !empty($_POST['momo_company']) ? Wo_Secure($_POST['momo_company']) : "",
        "time"                      => $time,
    );

    $insert_payment = Wo_RequestNewPayment($full_amount, $fees_charged, $request_data);
    if ($insert_payment) {
        $response_data['message'] = $wo['lang']['you_request_sent'];
        $response_data['api_status'] = 200;
    }
}
else{
    $error_code    = 4;
    $error_message = 'type can not be empty';
}