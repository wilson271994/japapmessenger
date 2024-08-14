<?php 
if ($f == "update_pin") {
    if($s==''){
    if (isset($_POST['user_id']) && is_numeric($_POST['user_id']) && $_POST['user_id'] > 0 && Wo_CheckSession($hash_id) === true) {
        $Userdata = Wo_UserData($_POST['user_id']);
        if (!empty($Userdata['user_id'])) {
            if ($_POST['user_id'] != $wo['user']['user_id']) {
               $errors[] = $error_icon . 'Invalid User';
            }
            if ( empty($_POST['new_pin']) OR empty($_POST['repeat_new_pin'])) {
                $errors[] = $error_icon . $wo['lang']['please_check_details'];
            } else {
                if ($_POST['user_id'] == $wo['user']['user_id']) {
                    if (!empty($_POST['current_pin']) && $_POST['current_pin']!= $Userdata['pin']) {
                        $errors[] = $error_icon . "Current Pin is invalid";
                    }
                }
                if(empty($_POST['current_pin']) && $Userdata['pin']!=0){
                        $errors[] = $error_icon ."Enter Current Pin";
                }
                if ($_POST['new_pin'] != $_POST['repeat_new_pin']) {
                    $errors[] = $error_icon . "Mismatched Pin check your new pin and repeat pin it should be same";
                }
                if (strlen($_POST['new_pin']) < 6) {
                    $errors[] = $error_icon . "Pin should have 6 digits";
                }
                if (empty($errors)) {
                    $Update_data = array(
                        'pin' => $_POST['new_pin']
                    );
                    if (Wo_UpdateUserData($_POST['user_id'], $Update_data)) {
                        $user_id    = Wo_Secure($_POST['user_id']);
                       
                        $data       = array(
                            'status' => 200,
                            'message' => $success_icon . $wo['lang']['setting_updated']
                        );
                    }
                }
            }
        }
    }
    }else if($s=='forget'){
        if (isset($_POST['user_id']) && is_numeric($_POST['user_id']) && $_POST['user_id'] > 0 && Wo_CheckSession($hash_id) === true) {
        $Userdata = Wo_UserData($_POST['user_id']);
       $pin =  random_int(100000, 999999);
       $wo['user']['pin'] = $pin;
        $send_message_data = array(
            'from_email' => $wo['config']['siteEmail'],
            'from_name' => $wo['config']['siteName'],
            'to_email' => $Userdata['email'],
            'to_name' => $Userdata['name'],
            'subject' => 'Pin Reset Request',
            'charSet' => 'utf-8',
            'message_body' => Wo_LoadPage('emails/forget-pin'),
            'is_html' => true
        );
        $Update_data = array(
           'pin' => $pin
        );
    if (Wo_UpdateUserData($_POST['user_id'], $Update_data)) {
        $send              = Wo_SendMessage($send_message_data);
        print_r($send);
        if($send){
            $data       = array(
            'status' => 200,
            'message' => $success_icon . 
            'Your new 6 digit pin is sent to your registered mail id.!!');
        }else{
            $errors[] = "Unable to send email";
           }
        }else{
            $errors[] = "Unable to send email";
         }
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
