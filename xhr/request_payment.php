<?php
if ($f == 'request_payment') {
    if (Wo_CheckSession($hash_id) === true) {
        /*if(empty($_POST['otp'])){
            $errors[] = $error_icon . "Please Enter OTP";
            
        }
        
        || !in_array($_POST['withdraw_method'], array_keys($wo['config']['withdrawal_payment_method'])) || $wo['config']['withdrawal_payment_method'][$_POST['withdraw_method']] != 1
        
        */
        if (empty($_POST['withdraw_method'])  ) {
            $errors[] = $error_icon . $wo['lang']['please_select_payment_method'];
        }
        
        if($_POST['withdraw_method']=='cash'){
            if($_POST['country']==''){
                $errors[] = $error_icon .'Please select Country';
            }
            if($_POST['sender_bank']=='' && $_POST['personnel_info']==''){
                $errors[] = $error_icon .'Please select Receive Payment Type';
            }
        }
        
        elseif ($_POST['withdraw_method'] == 'bank') {
            if (empty($_POST['iban']) || empty($_POST['country']) || empty($_POST['full_name']) || empty($_POST['swift_code']) || empty($_POST['address'])) {
                $errors[]  = $error_icon . $wo['lang']['please_check_details'];
            }
        }
        elseif ($_POST['withdraw_method'] == 'paypal') {
            if (empty($_POST['paypal_email'])) {
                $errors[] = $error_icon . $wo['lang']['please_check_details'];
            } elseif (!empty($_POST['paypal_email']) && !filter_var($_POST['paypal_email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = $error_icon . $wo['lang']['email_invalid_characters'];
            }
        }
        else {
            if (empty($_POST['transfer_to'])) {
                $errors[] = $error_icon . $wo['lang']['please_check_details'];
            }
        }
        
        if(empty($_POST['pin'])){
            $errors[] = $error_icon . 'Enter Correct Pin';
        }
        
        if (empty($errors)) {
            if (empty($_POST['wallet_type'])) {
                $errors[] = $error_icon . $wo['lang']['please_select_wallet_type'];
            } 
        }
        $userdata = Wo_UserData($wo['user']['user_id']);
        
        if($_POST['pin']==$userdata['pin']){
            
        }else{
            $errors[] = $error_icon . 'Your pin is incorrect';
        }
      
        if (empty($errors)) {
            
           // if($userdata['email_code']==md5($_POST['otp'])){
                if (empty($_POST['amount'])) {
                    $errors[] = $error_icon . $wo['lang']['please_check_details'];
                } else {
                    if (Wo_IsUserPaymentRequested($wo['user']['user_id']) === true) {
                        $errors[] = $error_icon . $wo['lang']['you_have_pending_request'];
                    } else if (!is_numeric($_POST['amount'])) {
                       
                        $errors[] = $error_icon . $wo['lang']['invalid_amount_value'];
                    } else if (($_POST['wallet_type']==1 && $wo['user']['balance'] < $_POST['amount'])) {
                       
                        $errors[] = $error_icon . $wo['lang']['invalid_amount_value_your'] . '' . Wo_GetCurrency($wo['config']['ads_currency']) . $wo['user']['balance'];
                    } else if ( $wo['config']['m_withdrawal'] > $_POST['amount']) {
                       //min withdrawal limit
                        $errors[] = $error_icon . $wo['lang']['invalid_amount_value_withdrawal'] . ' ' . Wo_GetCurrency($wo['config']['ads_currency']) . $wo['config']['m_withdrawal'];
                    }
                   
                    else if ($_POST['wallet_type']==2 &&  $userdata['wallet'] < $_POST['amount']) {
                         
                        //Deposits
                        $errors[] = $error_icon . $wo['lang']['invalid_amount_value_withdrawal'] . ' ' . Wo_GetCurrency($wo['config']['ads_currency']) . $userdata['wallet'];
                    }
                    if (empty($errors)) {

                        if (empty($_POST['withdraw_method'])) {
                            $errors[] =  'You must choose a withdrawal method.';
                        } 

                        $transfer_info = "";
    
                        if (!empty($_POST['paypal_email']) && $_POST['withdraw_method'] == 'paypal') {
                            $userU = Wo_UpdateUserData($wo['user']['user_id'], array(
                                'paypal_email' => $_POST['paypal_email']
                            ));
                            $transfer_info = Wo_Secure($_POST['paypal_email']);
                        }
                        else if ($_POST['withdraw_method'] == 'bank' && !empty($_POST['iban']) && !empty($_POST['country']) && !empty($_POST['full_name']) && !empty($_POST['swift_code']) && !empty($_POST['address'])) {
                            $userU = Wo_UpdateUserData($wo['user']['user_id'], array(
                                'paypal_email' => ''
                            ));
                        }else if($_POST['withdraw_method']=='cash'){
                            if (empty($_POST['contact_name'])) {
                                $errors[] =  'Contact name can not be empty.';
                            } 
                            if (empty($_POST['contact_mobile'])) {
                                $errors[] =  'Phone Number can not be empty.';
                            } 
                            if (empty($_POST['momo_company'])) {
                                $errors[] =  'Mobile Money Operator can not be empty.';
                            } 
                        }
                        else{
                            $transfer_info = Wo_Secure($_POST['transfer_to']);
                            $userU = Wo_UpdateUserData($wo['user']['user_id'], array(
                                'paypal_email' => ''
                            ));
                        }
                        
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
                            "country"                   => !empty($_POST['country']) ? Wo_Secure($_POST['country']) : "",
                            "full_name"                 => Wo_Secure($userdata['name']),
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
                            if($_POST['personnel_key']!='' || $_POST['personnel_key']!=0){
                               
                                $country = Wo_CountryDetail($_POST['country']);
                              
                                
                                $date = $country['last_limit_updated'];
                                if(!empty($date)){
                                
                                    $today = date('Y-m-d');
                                    $startTimeStamp = strtotime($date.'+ 7 days');
                                    $endTimeStamp = strtotime($today);
                                    
                                    if($endTimeStamp > $startTimeStamp){
                                         $country['used_limit_weekly']='';
                                         $country['last_limit_updated'] = date('Y-m-d');
                                    }
                                
                                }else{
                                    $country['last_limit_updated'] = date('Y-m-d');
                                }
                                $used_limit ='';
                                if($country['used_limit_weekly']=='' ||$country['used_limit_weekly']==NULL){
                                    $personnel_limit = explode(',',$country['personnel_limit']);
                                    
                                    foreach($personnel_limit as $key=>$value){
                                        if($used_limit !=''){
                                            $used_limit .=',';
                                        }
                                        if($key == $_POST['personnel_key']){
                                            $used_limit .=1;
                                        }else{
                                            $used_limit .=0;
                                        }
                                    }
                                }else{
                                     $used = explode(',',$country['used_limit_weekly']);
                                     $new = array();
                                    foreach($used as $key=>$value){
                                       $new[$key] = $value;
                                        if($key == $_POST['personnel_key']){
                                            $new[$key] =$value+1;
                                        }
                                    }
                                    $used_limit = implode(',',$new);
                                }
                                
                                $limit =  Wo_UpdateCountryDetail($_POST['country'],$used_limit,$country['last_limit_updated']);
                                
                            }
                            
                            
                            
                            $data           = array(
                                'status' => 200,
                                'message' => $success_icon . "Your withdrawal request has been proceed, your account will be recharged in 72 hours please wait..!!"
                                //$wo['lang']['you_request_sent']
                            );
                        }
                    }
                }
            // }else{
            //     $errors[] = $error_icon . "Invalid OTP..!!";
            //     // echo json_encode(array(
            //     //     'errors' => $errors
            //     // ));
            // }
        }
    }
    header("Content-type: application/json");
    if (isset($errors)) {
        echo json_encode(array(
            'errors' => $errors
        ));
    } else {
        echo json_encode($data);
    }
    exit();
}
