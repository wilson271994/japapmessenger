<?php

if ($f == 'transfer_wallet') {
    
       
        $userdata = Wo_UserData($wo['user']['user_id']);
     
       
            if ($userdata['balance']==0) {
                $errors[] = $error_icon . 'Your Earnings are 0. Nothing to transfer.!';
            }elseif ($userdata['balance']<$wo['config']['m_withdrawal']) {
                $errors[] = $error_icon . 'Minimum Withdrawal limit is '.$wo['config']['m_withdrawal'];
            } else {
               
                
                    $insert_payment = Wo_RequestTransferWallet($wo['user']['user_id'], $userdata['balance']);
                    if ($insert_payment) {
                        $data           = array(
                            'status' => 200,
                            'message' => $success_icon . "Your Earning added to your wallet succesfully"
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
