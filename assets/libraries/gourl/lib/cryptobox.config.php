<?php
/**
 *  ... Please MODIFY this file ...
 *
 *
 *  YOUR MYSQL DATABASE DETAILS
 *
 */
require('config.php');
 define("DB_HOST", 	$sql_db_host);				// hostname
 define("DB_USER",  $sql_db_user);		// database username
 define("DB_PASSWORD", $sql_db_pass);		// database password
 define("DB_NAME", 	$sql_db_name);	// database name

/**
 *  ARRAY OF ALL YOUR CRYPTOBOX PRIVATE KEYS
 *  Place values from your gourl.io signup page
 *  array("your_privatekey_for_box1", "your_privatekey_for_box2 (otional)", "etc...");
 */
$cryptobox_private_keys = array("67819AAvJnrwBitcoin77BTCPRV8g9gA3K17VVHdfBgBBPcRfB");

//$cryptobox_private_keys = array("67819AAvJnrwBitcoin77BTCPRV8g9gA3K17VVHdfBgBBPcRfB");

 define("CRYPTOBOX_PRIVATE_KEYS", implode("^", $cryptobox_private_keys));
 unset($cryptobox_private_keys);
         
?>
