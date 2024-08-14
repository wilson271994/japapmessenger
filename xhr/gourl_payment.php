<?php
if ($f == "gourl_payment") {
   if($s == "create"){
    $data = array();
    if (!empty($_GET['amount']) && is_numeric($_GET['amount']) && $_GET['amount'] > 0) {
        $userid = $wo['user']['user_id'];
        $orderId = time() . mt_rand() . $userid;
        $date = date('Y-m-d H:i:s');
       // $create_payment_statement  = mysqli_query($sqlConnect, "INSERT INTO `crypto_payments`(`orderID`, `userID`, `amount`, `recordCreated`) VALUES ('" . $orderId . "','" . $userid . "','" . $_GET['amount'] . "','" . $date . "')");
        $_SESSION['userId']=$userid;
        $_SESSION['orderId']=$orderId;
        $_SESSION['amount']=$_GET['amount']; 
        $data['status'] = 200;     
        echo json_encode($data);
        exit;
    }else {
            $data['status'] = 400;
            $data['error']  = $wo['lang']['invalid_amount_value'];
        }
        header("Content-type: application/json");
        echo json_encode($data);
        exit();

   }
}
