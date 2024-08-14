<?php
include_once('assets/includes/stripe_config.php');
$pro_types_array = array(
                    1,
                    2,
                    3,
                    4
                );

$action 		       = $_POST['action'];
$type 				   = $_POST['type'];
$payment_type 		   = $_POST['payment_type'];
$amount 			   = $_POST['amount'];
$stripe_session        = $_POST['stripe_session'];
$stripe_token          = $_POST['stripe_token'];
$fund_id 			   = $_POST['fund_id'];
$pro_type			   = $_POST['pro_type'];

$response_data = array();

if(empty($action)){
	$response_data = array(
		'api_status' => 400,
		'message' => 'The action type can not be empty.'
	);
}

if(empty($type)){
	$response_data = array(
		'api_status' => 400,
		'message' => 'The attribute type can not be empty.'
	);
}

if ($action == 'generate_token') {
	if(empty($payment_type)){
		$response_data = array(
            'api_status' => 400,
            'message' => 'Attribute payment_type can not be empty'
        );
	}
	$link = '';
	$payment_type = Wo_Secure($payment_type);
	$type = Wo_Secure($type);
	$amount = Wo_Secure($amount);
	$fund_id = Wo_Secure($fund_id);
	$pro_type = Wo_Secure($pro_type);
	if (!empty($type) && in_array($type, array('wallet','fund','pro')) && !empty($payment_type) && in_array($payment_type, array('alipay','credit_card'))) {
		if ($type == 'wallet' && !empty($amount) && is_numeric($amount) && $amount > 0) {
			$amount = $amount * 100;
		}
		elseif ($type == 'fund' && !empty($amount) && is_numeric($amount) && $amount > 0 && !empty($fund_id) && is_numeric($fund_id) && $fund_id > 0) {
			$amount = $amount * 100;
			$fund = $db->where('id',$fund_id)->getOne(T_FUNDING);

			if (empty($fund)) {
				$response_data = array(
					'api_status' => 400,
					'message' => $error_icon . $wo['lang']['something_wrong']
				);
			}
			$link .= '&fund_id='.$fund_id;
		}
		elseif ($type == 'pro' && !empty($pro_type) && in_array($pro_type, $pro_types_array)) {
			if ($pro_type == 1) {
				$amount = $wo['pro_packages']['star']['price'];
			} else if ($pro_type == 2) {
				$amount = $wo['pro_packages']['hot']['price'];
			} else if ($pro_type == 3) {
				$amount = $wo['pro_packages']['ultima']['price'];
			} else if ($pro_type == 4) {
				$amount = $wo['pro_packages']['vip']['price'];
			}
			$amount = $amount * 100;
			$link .= '&pro_type='.$pro_type;
		}
		else{
			$response_data = array(
				'api_status' => 400,
				'message' => $error_icon . $wo['lang']['something_wrong']
			);
		}
		$payment_method_types = array('card');
		if ($wo['config']['alipay'] == 'yes' && $payment_type == 'alipay') {
			$payment_method_types = array('alipay');
		}
		$domain_url = $wo['config']['site_url'].'/requests.php';
		try {
			$checkout_session = \Stripe\Checkout\Session::create([
				'payment_method_types' => [implode(',', $payment_method_types)],
				'line_items' => [[
					'price_data' => [
					'currency' => $wo['config']['stripe_currency'],
					'product_data' => [
						'name' => $type,
					],
					'unit_amount' => $amount,
					],
					'quantity' => 1,
				]],
				'mode' => 'payment',
				'success_url' => $domain_url . '?f=stripe&s=success&type='.$_POST['type'].$link,
				'cancel_url' => $domain_url . '?f=stripe&s=cancel&type='.$_POST['type'],
			]);
			if (!empty($checkout_session) && !empty($checkout_session['id'])) {
				$response_data = array(
					'api_status' => 200,
					'sessionId' => $checkout_session['id']
				);
			}
			else{
				$response_data = array(
					'api_status' => 400,
					'message' => $error_icon . $wo['lang']['something_wrong']
				);
			}
		}
		catch (Exception $e) {
			$response_data = array(
				'api_status' => 400,
				'message' => $e->getMessage()
			);
		}
	}
}

if ($action == 'process_payment') {
    if (empty($stripe_token)) {
		$response_data = array(
            'api_status' => 400,
            'message' => 'Stripe token can not be empty'
        );
    }
	if(empty($amount)){
		$response_data = array(
            'api_status' => 400,
            'message' => 'The attribute amount can not be empty.'
        );
	}
    try {
        $customer = \Stripe\Customer::create(array(
            'source' => $stripe_token
        ));
		$amount = Wo_Secure($amount);
        $final_amount = $amount * 100; 
        $charge   = \Stripe\Charge::create(array(
            'customer' => $customer->id,
            'amount' => $final_amount,
            'currency' => $wo['config']['stripe_currency']
        ));
        if ($charge) {
            $user   = Wo_UserData($wo['user']['user_id']);

            //encrease wallet value with posted amount
            $result = mysqli_query($sqlConnect, "UPDATE " . T_USERS . " SET `wallet` = `wallet` + " . $amount . " WHERE `user_id` = '" . $user['id'] . "'");
            if ($result) {
                $create_payment_log = mysqli_query($sqlConnect, "INSERT INTO " . T_PAYMENT_TRANSACTIONS . " (`userid`, `kind`, `amount`, `notes`) VALUES ('" . $user['id'] . "', 'WALLET', '" . $amount . "', 'stripe')");
            }
            $response_data = array(
                'api_status' => 200,
                'message' => "Operation successfull done!"
            );
        }
    }
    catch (Exception $e) {
        $response_data = array(
            'api_status' => 400,
            'message' => $e->getMessage()
        );
    }
}

return $response_data;


