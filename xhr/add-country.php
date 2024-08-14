<?php 
if ($f == "add-country") {
    $html = "";
    if($s==''){
    if (isset($_POST['country_name']) && isset($_POST['currency_name'])) {
        
        $country = getCountryById($_POST['country_name']);
        
        if($_POST['personnel']=='on'){
            if(empty($_POST['username']) || empty($_POST['phone_no']) || empty($_POST['limit'])){
                $error = $error_icon .'Personnel Info should not be empty';
            }
        }
        
        if($_POST['bank']=='on'){
            if(empty($_POST['bank_name']) || empty($_POST['person_name']) || empty($_POST['account_no'])){
                $error = $error_icon .'Bank Info should not be empty';
            }
        }
        
        if(empty($error)){
            $registration_data = array(
            'country_id' => $_POST['country_name'],
            'country_name'=>$country['country'],
            'ccode'=>$country['currency_code'],
            'currency_rate' => $_POST['currency_rate'],
            'currency_name' => $_POST['currency_name'],
            
        );
        if($_POST['personnel']=='on'){
            $registration_data['is_personnel']=1;
        }else{
            $registration_data['is_personnel']=0;
        }
        if($_POST['bank']=='on'){
            $registration_data['is_bank']=1;
        }else{
            $registration_data['is_bank']=0;
        }
            if(!empty($_POST['username'])){
            $username = implode(',',$_POST['username']); 
            $registration_data['username']=$username;
        }
        
        if(!empty($_POST['phone_no'])){
            $phone_no = implode(',',$_POST['phone_no']); 
            $registration_data['phone_no']=$phone_no;
        }
        
        if(!empty($_POST['limit'])){
            $limit = implode(',',$_POST['limit']); 
            $registration_data['limit']=$limit;
        }
        
        if(!empty($_POST['bank_name'])){
            $bank_name = implode(',',$_POST['bank_name']); 
            $registration_data['bank_name']=$bank_name;
        }
        
        if(!empty($_POST['person_name'])){
            $person_name = implode(',',$_POST['person_name']); 
            $registration_data['person_name']=$person_name;
        }
        
        if(!empty($_POST['account_no'])){
            $account_no = implode(',',$_POST['account_no']); 
            $registration_data['account_no']=$account_no;
        }
        
            if(Wo_AddNewCountry($registration_data)){
                   $data = array(
                    'message' => $success_icon ."Country Successfully Added",
                    'status' => 200
                );
            } else {
                $data = array(
                    'status' => 500,
                    'message' => $wo['lang']['please_check_details']
                );
            }
        }
        
    }
    
    }else if($s=='check_username'){
        if(isset($_POST['username'])){
           $result =  Wo_UserActive($_POST['username']);
           $data = array('status'=>200,
           'result'=>$result);
        }
    }
    header("Content-type: application/json");
    echo json_encode($data);
    exit();
}
