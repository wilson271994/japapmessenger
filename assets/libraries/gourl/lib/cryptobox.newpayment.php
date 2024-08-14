<?php
     function cryptobox_new_payment($paymentID = 0, $payment_details = array(), $box_status = "")
    {
        $processed = run_sql("select processed as nme FROM `crypto_payments` WHERE paymentID = ".intval($paymentID)." LIMIT 1");
        if (!$processed && $payment_details["payment_received"])
        {
            if($payment_details['confirmed']==1)
            {

           
            $sql = "UPDATE crypto_payments SET processed = 1, processedDate = '".gmdate("Y-m-d H:i:s")."', `boxID`='".$payment_details['box']."', `boxType`='".$payment_details['boxtype']."', `countryID`='".$payment_details['usercountry']."' , `coinLabel`='".$payment_details['coinlabel']."', `amount`='".$payment_details['amount']."', `amountUSD`='".$payment_details['amountusd']."', `coinLabel`='".$payment_details['coinlabel']."', `addr`='".$payment_details['addr']."', `txID`='".$payment_details['tx']."' WHERE paymentID = ".intval($paymentID)." LIMIT 1";
            run_sql($sql);
            
            // Save new Bitcoin payment in database table `user_orders`
            run_sql("INSERT INTO Wo_Payment_Transactions (`userid`, `kind`, `amount`, `notes`) VALUES ('" . $payment_details['user']. "', 'WALLET', '" . $payment_details['amountusd'] . "', 'gourl')");

            run_sql("UPDATE Wo_Users Set wallet = wallet + ". $payment_details['amountusd']." WHERE user_id = ".$payment_details['user']);
            
            $description = "Your Bitcoin transaction with Transaction ID : ".addslashes($payment_details["order"])." has been confirmed and amount has been transfered in your wallet.";
		run_sql("INSERT INTO Wo_Payment_Transactions (`userid`, `kind`, `amount`, `notes`) VALUES ('" . $payment_details['user']. "', 'WALLET', '" . $payment_details['amountusd'] . "', '".$description."')");
            
            }else{
                //Nothing 
                 $sql = "UPDATE crypto_payments SET processed = 1, processedDate = '".gmdate("Y-m-d H:i:s")."' WHERE paymentID = ".intval($paymentID)." LIMIT 1";
                 
                run_sql($sql);
                
                $description = "Your Bitcoin transaction with Transaction ID : ".addslashes($payment_details["order"])." has been confirmed and amount has been transfered in your wallet.";
		        run_sql("INSERT INTO Wo_Payment_Transactions (`userid`, `kind`, `amount`, `notes`) VALUES ('" . $payment_details['user']. "', 'WALLET', '" . $payment_details['amountusd'] . "', '".$description."')");
            }
            
        }
        return true;         
    }

?>
