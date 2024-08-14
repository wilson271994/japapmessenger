<?php

if ($f == 'send_otp') {
        $userdata = Wo_UserData($wo['user']['user_id']);
    if ($userdata['wallet']==0) {
        $errors[] = $error_icon . 'Your Wallet amount is 0. Nothing to Withdraw.!';
    } else {
        
           $insert_payment = Wo_sendOTP($wo['user']['user_id']);
        if ($insert_payment) {
            $data           = array(
                'status' => 200,
                'message' => $success_icon . "OTP sent Successfully"
            );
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
