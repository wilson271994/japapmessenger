<?php

require_once "assets/libraries/tranzak/vendor/autoload.php";

use Bdtask\Tranzak\Tranzak;

if ($f == 'tranzak_payment') {

	$endPointUrl = $wo['config']['tranzak_mode'] == 'sandbox' ? 'https://sandbox.dsapi.tranzak.me' : 
	'https://dsapi.tranzak.me';

	$tranzak = new Tranzak($wo['config']['tranzak_app_id'], $wo['config']['tranzak_app_key'], $endPointUrl);
	$tranzak->authenticate();

	if ($s == 'pay') {
		if (!empty($_POST['amount']) && is_numeric($_POST['amount']) && $_POST['amount'] > 0 && !empty($_POST['description']) && !empty($_POST['phone'])) {
			$amount   = (int)Wo_Secure($_POST[ 'amount' ]);
			$description   = Wo_Secure($_POST[ 'description' ]);
			$phone   = Wo_Secure($_POST[ 'phone' ]);

			$paymentData = $db->objectBuilder()->where('user_id',Wo_Secure($wo['user']['user_id']))->where('amount', $amount)->where('status', '2')->getOne(T_TRANZAK_REQUEST);
			$apiRequest = true;
			if ($paymentData
			) {
				$paymentDetails = $tranzak->requestDetails($paymentData->request_id);

				if ($paymentDetails['success'] && $paymentDetails['data']['status'] == "PENDING") {
					$apiRequest = false;
					$data['status'] = 200;
					$data['url'] = $paymentDetails['data']['links']['paymentAuthUrl'];
				} else {
					$db->where('id', $paymentData->id)->update(T_TRANZAK_REQUEST, array(
						'status' => '0'
					));
				}
			}

			if ($apiRequest) {
				try {
					$transactionId = md5(time());
					$txnData = $tranzak->createWebRedirectPayment([
						'mchTransactionRef' => $transactionId,
						'amount' => $amount,
						'currencyCode' => 'USD',
						'description' => $description ?? null,
						'returnUrl' => $wo['config']['site_url'] . "/requests.php?f=tranzak_payment&s=success_tranzak_pay",
						'cancelUrl' => $wo['config']['site_url'] . "/requests.php?f=tranzak_payment&s=cancel_tranzak_pay",
						'logoUrl' => $wo['config']['theme_url'].'/img/logo'.$wo['config']['logo_extension'],
						'title' => $wo['config']['siteName'],
					]);
	
					if ($txnData['success']) {
	
						$requestData = json_encode($txnData['data']);
						$requestTime = date('Y-m-d H:i:s');
	
						$createPaymentLog = mysqli_query($sqlConnect, "INSERT INTO " . T_TRANZAK_REQUEST . " (`user_id`, `request_id`, `transaction_id`, `amount`, `request_data`, `created_at`, `updated_at`) VALUES ('" . $wo['user']['user_id'] . "', '" . $txnData['data']['requestId'] . "','" .$transactionId. "', '" . $amount . "', '". $requestData ."', '". $requestTime ."', '". $requestTime ."')");
	
						if ($createPaymentLog) {
							$data['status'] = 200;
							$data['url'] = $txnData['data']['links']['paymentAuthUrl'];
						} else {
							$data['status'] = 400;
							$data['message'] = 'Something went wrong';
						}
	
					} else {
						$data['status'] = $txnData['errorCode'] ?? 400;
						$data['url'] = $txnData['errorMsg'];
					}
	
				} catch (\Throwable $th) {
					$data['status'] = 400;
					$data['message'] = $th->getMessage();
				}
			}
		}
		else{
			$data['status'] = 400;
			$data['message'] = $wo['lang']['please_check_details'];
		}

		header("Content-type: application/json");
	    echo json_encode($data);
	    exit();
	}
	if ($s == 'cancel_tranzak_pay') {
		$requestId = $_GET['requestId'];
		payment_process($requestId, $db, $tranzak, $sqlConnect);
	}
	if ($s == 'success_tranzak_pay') {
		$requestId = $_GET['requestId'];
		payment_process($requestId, $db, $tranzak, $sqlConnect);
	}
}

function payment_process($requestId, $db, $tranzak, $sqlConnect)
{
	if (ctype_alnum($requestId) && strlen($requestId) == 20) {
		$paymentData = $db->objectBuilder()->where('request_id', $requestId)->where('status', '2')->getOne(T_TRANZAK_REQUEST);
		if ($paymentData) {
			$paymentDetails = $tranzak->requestDetails($paymentData->request_id);
			if ($paymentDetails['success'] && $paymentDetails['data']['status'] == "SUCCESSFUL") {
				success_payment($paymentDetails,$paymentData, $db, $sqlConnect);
			} else {
				$db->where('id', $paymentData->id)->update(T_TRANZAK_REQUEST, array(
					'status' => '0'
				));
			}
		}
		header("Location: " . Wo_SeoLink('index.php?link1=wallet'));
		exit();
	} else {
		echo "Invalid request ID.";
		exit();
	}
}

function success_payment($paymentData, $dbPaymentData, $db, $sqlConnect)
{
	if ($paymentData['data']['amount'] && $paymentData['data']['amount'] > 0 && $dbPaymentData && $dbPaymentData->user_id) {
		$user = $db->objectBuilder()->where('user_id',Wo_Secure($dbPaymentData->user_id))->getOne(T_USERS);
		if (!empty($user)) {
			$amount   = (int)Wo_Secure($paymentData['data']['amount']);
			$db->where('user_id', $user->user_id)->update(T_USERS, array(
				'wallet' => $db->inc($amount)
			));
			mysqli_query($sqlConnect, "INSERT INTO " . T_PAYMENT_TRANSACTIONS . " (`userid`, `kind`, `amount`, `notes`) VALUES ('" . $user->user_id . "', 'WALLET', '" . $amount . "', 'tranzak')");
			$_SESSION['replenished_amount'] = $amount;
			$db->where('id', $dbPaymentData->id)->update(T_TRANZAK_REQUEST, array(
				'status' => '1'
			));
		}
	}
	if (!empty($_COOKIE['redirect_page'])) {
		$redirect_page = preg_replace('/on[^<>=]+=[^<>]*/m', '', $_COOKIE['redirect_page']);
		$redirect_page = preg_replace('/\((.*?)\)/m', '', $redirect_page);
		header("Location: " . $redirect_page);
	}
	else{
		header("Location: " . Wo_SeoLink('index.php?link1=wallet'));
	}
	exit();
}