<?php 
 if ($f == 'countrydetail') {
     if($s==''){
        if (Wo_CheckMainSession($hash_id) === true && !empty($_POST['id'])){
            $field = $db->where('id', Wo_Secure($_POST['id']))->getOne('withdraw_country');
            
            $getCurrencyPrice = getCurrencyPrice($field->ccode);
            $field->currency_rate = $getCurrencyPrice;
           
            $data = array(
                'status' => 200,
                'data' => $field
            );
        }
        header("Content-type: application/json");
        echo json_encode($data);
        exit();
    }
else if($s=='payment_details'){
    
    $html = '';
    if (Wo_CheckMainSession($hash_id) === true && !empty($_POST['id']) && $_POST['type']){
        $field = $db->where('id', Wo_Secure($_POST['id']))->getOne('withdraw_country');
        $withdrawalId = $field->id;
        $field = json_decode(json_encode($field), true);
        if($_POST['type']==1){
           
            //bank
            $bank_name = explode(',',$field['bank_name']);
           
            $person_name = explode(',',$field['person_name']);
            $account_no  = explode(',',$field['account_no']);
          $html = '<div class="col-md-12"><div class="wow_form_fields">	<label for="bank">Sender Bank</label> <select name="sender_bank" id="sender_bank" class="form-control input-md"><option >Select Sender Bank</option>';
          
            foreach($bank_name as $key => $name){
               
                $html .='<option value="'.$name.'|'.$person_name[$key].'|'.$account_no[$key].'">'.$name.'('.$person_name[$key].')</option>';
						        
						        
            }
            $html .='</select></div></div>';
            
            echo json_encode(array('status'=>200,'html'=>$html));
            exit;
        }else{
            //personnel
           
            $username = explode(',',$field['username']);
            $phone_no = explode(',',$field['phone_no']);
            $personnel_limit  = explode(',',$field['personnel_limit']);
            $used_limit_weekly = explode(',',$field['used_limit_weekly']);
             $check = 0;
            foreach($username as $key=> $name){
                $date = date('Y-m-d');
                $first_date = $field['last_limit_updated'];
               
                if($first_date!=''){
                    $check=1;
                    $date7 = date('Y-m-d',strtotime($first_date.'+ 7 Days'));
                    if($date <= $date7){
                        if(is_array($used_limit_weekly) && $personnel_limit[$key]>$used_limit_weekly[$key]){
                            $check=1;
                        }else{
                            $check=0;
                        }
                    }else{
                        $check=1;
                    }
                }else{
                    $check = 1;
                }
            }
            
              if($check==1){
                    $withdrawalWallet = $db->where('withdraw_country_id', Wo_Secure($withdrawalId))->get('withdrawal_wallets');
                    $walletData = '';
                    if ($withdrawalWallet) {
                        $walletData = $withdrawalWallet;
                    }
                    
                    $html = '<div class="active_sessions"><div class="row"><div class="col-lg-8  session_list"><div class="as_list"> <div class="session_info"> <b>Please save this Person Details. You will recieve payment from this person</b>  <h5 class="">'.$name.'</h5><p >'.$phone_no[$key].'</p>
                    <input type="hidden" name="personnel_key" value="'.$key.'">
                    <input type="hidden" name="personnel_info" value="'.$name.'|'.$phone_no[$key].'"></div></div></div></div></div>';
                    
                    echo json_encode( array('status'=>200,'html'=>$html, 'wallet' => $walletData));
                    exit;
                }else{
                    echo json_encode(array('status'=>200,'html'=>'Sorry No Person is available'));
                    exit;
                }
        }
    }
}

}
?>