<?php
require_once __DIR__ . '/../Services/ShurjoPay/ShurjoPay.php';

if ($f == 'shurjopay') {
	if ($s == 'pay') {
		if (!empty($_POST['amount']) && is_numeric($_POST['amount']) && $_POST['amount'] > 0 && !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['phone'])) {
			$amount   = (int)Wo_Secure($_POST['amount']);
			$name   = Wo_Secure($_POST['name']);
			$email   = Wo_Secure($_POST['email']);
			$phone   = Wo_Secure($_POST['phone']);
			$tran_id = rand(1111111, 9999999);

			$shurjoPay = new ShurjoPay();
			$shurjoPay->checkout(
				$tran_id,
				$amount,
				$wo['config']['site_url'] . "/requests.php?f=shurjopay&user={$wo['user']['user_id']}&s=callback",
				$name,
				$email,
				$phone
			);
			$data['status'] = 200;
			$data['url'] = $shurjoPay->getUrl();
		} else {
			$data['status'] = 400;
			$data['message'] = $wo['lang']['please_check_details'];
		}
		header("Content-type: application/json");
		echo json_encode($data);
		exit();
	}

	// Parse the URL to get the query string part
	$queryString = parse_url($s, PHP_URL_QUERY);
	// Parse the query string into an associative array
	parse_str($queryString, $queryParams);

	if (isset($queryParams['order_id']) &&    $queryParams['order_id'] &&  isset($_GET['user']) && $_GET['user']) {
		$user = $db->objectBuilder()->where('user_id', $_GET['user'])->getOne(T_USERS);
		$shurjoPay = new ShurjoPay();
		try {
			$verify = $shurjoPay->verify($queryParams['order_id']);
			if ($verify['sp_code'] == 1000) {
				if (! empty($user)) {
					$amount = $verify['received_amount'];
					$db->where('user_id', $user->user_id)->update(T_USERS, array(
						'wallet' => $db->inc($amount)
					));
					$create_payment_log = mysqli_query($sqlConnect, "INSERT INTO " . T_PAYMENT_TRANSACTIONS . " (`userid`, `kind`, `amount`, `notes`) VALUES ('" . $user->user_id . "', 'WALLET', '" . $amount . "', 'shurjopay')");
					$_SESSION['replenished_amount'] = $amount;
				}
			}
		} catch (\Throwable $th) {
			//throw $th;
		}
	}
	header("Location: " . Wo_SeoLink('index.php?link1=wallet'));
	exit();
}
