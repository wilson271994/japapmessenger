<?php

require_once "./vendor/autoload.php";

use Bdtask\Tranzak\Tranzak;
use Bdtask\Tranzak\Exceptions\HttpException;

// $baseUrl = 'https://dsapi.tranzak.me';
$sandBaseUrl = 'https://sandbox.dsapi.tranzak.me';
$appId = 'aphkkd703oo545';
$appKey = 'SAND_B2FA68B3D812432AA889AA0730B9C21B';

$tranzak = new Tranzak($appId, $appKey, $sandBaseUrl);

// Authenticate and get the token
// $authToken = $tranzak->authenticate();
// echo "Authenticated with token: $authToken\n";
// exit;
// $expiryTime = $tranzak->getExpiryTime();
// echo "Authenticated with expiry Time: $expiryTime\n";

// $tranzak->setAuthToken('4U0DH15XY2MXRM5HH4R4514HDMDKDYHPPR8W42UHYEM4XWXM');
// $accountData = $tranzak->accountDetails('PAXAF15OTHOYMRKT3FHU');
// echo "<pre>";
// print_r($accountData);

// $tranzak->setAuthToken('K2YYEKMKK1MX50DRPE8X84HM4UD82UTYXTDXXWEHTCYDCCW2');
// $accountData = $tranzak->accountDetails('POXAFL3OU98UM3JMUOUA');
// echo "<pre>";
// print_r($accountData);
// exit;

// $tranzak->setAuthToken('YW0TWE5YK10KE4XTEYKU1E5KYRYK1H5URPUKM42R1HU8EMD1');
// $accountData = $tranzak->merchantSubAccountList();
// echo "<pre>";
// print_r($accountData);

// $tranzak->setAuthToken('YW0TWE5YK10KE4XTEYKU1E5KYRYK1H5URPUKM42R1HU8EMD1');
// $accountData = $tranzak->disbursementAccountDetails();
// echo "<pre>";
// print_r($accountData);

// $tranzak->setAuthToken('YW0TWE5YK10KE4XTEYKU1E5KYRYK1H5URPUKM42R1HU8EMD1');
// $accountData = $tranzak->collectionAccountDetails();
// echo "<pre>";
// print_r($accountData);

// $tranzak->setAuthToken('1C2PRT5EXHXTD4MEXW512YE1T2RCWWY1XU2PX151CHU11K50');
// $accountData = $tranzak->accountAuthorizationCode();
// echo "<pre>";
// print_r($accountData);

// $tranzak->setAuthToken('YYXM111H2K1H1WRUTKKC2KUYRW1M5HXRD8DCPPM5YTY104ED');
// $accountData = $tranzak->createWebRedirectPayment([
//     'mchTransactionRef' => 'order003',
//     'amount' => 1500,
//     'currencyCode' => 'XAF',
//     'description' => 'Test payment',
//     'returnUrl' => 'http://localhost/tranzak/returnUrl',
//     'cancelUrl' => 'http://localhost/tranzak/cancelUrl',
//     'logoUrl' => 'logoUrl',
//     'title' => 'Japap',
// ]);
// echo "<pre>";
// print_r($accountData);

// $tranzak->setAuthToken('4U0DH15XY2MXRM5HH4R4514HDMDKDYHPPR8W42UHYEM4XWXM');
// $accountData = $tranzak->requestDetails(requestId: 'REQ250109HRFERBJAXP0');
// echo "<pre>";
// print_r($accountData);

try {
    
    try {
        $tranzak->setAuthToken('24Y05EKX10E8UREDXUEUDXWEK21RX2KURDC2M812KRDXXC2C');

        $accountData = $tranzak->createMobilePayment([
            'mchTransactionRef' => md5(time()),
            'mobileWalletNumber' => '237674000002',
            'amount' => 300,
            'currencyCode' => 'XAF',
            'description' => 'Test payment',
            'logoUrl' => 'logoUrl',
            'title' => 'Japap',
        ]);
        
    } catch (\Throwable $ex) {
        $jsonErrorData = json_decode($ex->getMessage());
        if (json_last_error() === JSON_ERROR_NONE) {
            if ($jsonErrorData->errorCode == '401') {
                $tranzak->refreshAuthToken();
                try {
                    $accountData = $tranzak->createMobilePayment([
                        'mchTransactionRef' => md5(time()),
                        'mobileWalletNumber' => '8801773433320',
                        'amount' => 300,
                        'currencyCode' => 'XAF',
                        'description' => 'Test payment',
                        'returnUrl' => 'http://localhost/tranzak/returnUrl',
                        'cancelUrl' => 'http://localhost/tranzak/cancelUrl',
                        'logoUrl' => 'logoUrl',
                        'title' => 'Japap',
                    ]);
                } catch (\Throwable $th) {
                    echo $ex->getMessage();
                }
            }
        } else {
            echo $ex->getMessage();
        }
    }

    echo "<pre>";
    print_r($accountData);
    
} catch (\Throwable $th) {
    echo $th->getMessage();
}

// $tranzak->setAuthToken('YYXM111H2K1H1WRUTKKC2KUYRW1M5HXRD8DCPPM5YTY104ED');
// $accountData = $tranzak->createMobilePayment([
//     'mchTransactionRef' => md5(time()),
//     'mobileWalletNumber' => '237680657567',
//     'amount' => 300,
//     'currencyCode' => 'XAF',
//     'description' => 'Test payment',
//     'returnUrl' => 'http://localhost/tranzak/returnUrl',
//     'cancelUrl' => 'http://localhost/tranzak/cancelUrl',
//     'logoUrl' => 'logoUrl',
//     'title' => 'Japap',
// ]);
// echo "<pre>";
// print_r($accountData);

// $tranzak->setAuthToken('K2YYEKMKK1MX50DRPE8X84HM4UD82UTYXTDXXWEHTCYDCCW2');
// $transferData = $tranzak->transferMobileMoney([
//     'customTransactionRef' => 'transfer08',
//     'amount' => 10,
//     'currencyCode' => 'XAF',
//     'description' => 'Test payment',
//     'payeeAccountId' => '237674460261',
// ]);
// echo "<pre>";
// print_r($transferData);

