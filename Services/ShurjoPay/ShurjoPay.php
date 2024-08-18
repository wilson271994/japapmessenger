<?php

require_once __DIR__ . '/ShurjoPayAbstract.php';


/**
 * Class ShurjoPay
 *
 * This class implements the ShurjoPay payment gateway service
 * by extending the ShurjoPayAbstract class.
 */
class ShurjoPay extends ShurjoPayAbstract
{
    /**
     * Constructor.
     *
     * @throws \Exception
     */
    public function __construct($config = [])
    {
        parent::__construct($config);
    }

    /**
     * Request payment through SecretPay.
     *
     * @param  string  $txn  Unique Invoice ID to identify your order.
     * @param  float  $amount  Total amount of your order to be paid.
     * @param  string  $callbackUrl  URL of your website. After cancellation, success, and other status, SecretPay will redirect to this URL.
     * @param  string  $customerName  Customer name.
     * @param  string  $customerAddress  Address of your customer.
     * @param  string  $customerPhone  The phone/mobile number of your customer for contact in case of any issues.
     * @param  string  $customerCity  City of the customer.
     * @param  ?string  $customerPostCode  Postal code of the customer.
     * @param  ?string  $clientIp  Client's IP address.
     * @param  ?float  $discountAmount  Discount amount for the order.
     * @param  ?float  $discPercent  Discount percentage for the order.
     * @param  ?string  $customerEmail  Valid email address of your customer to send payment receipt from SecretPay.
     * @param  ?string  $customerState  State of the customer.
     * @param  ?string  $customerCountry  Country of the customer, e.g., 'BD'.
     * @param  ?string  $shippingAddress  Shipping address for the order.
     * @param  ?string  $shippingCity  Shipping city.
     * @param  ?string  $shippingCountry  Shipping country.
     * @param  ?string  $receivedPersonName  Name of the person receiving the order.
     * @param  ?string  $shippingPhoneNumber  Phone number for shipping contact.
     * @param  string  $currency  Currency of the mentioned amount. Currently, only "BDT" is acceptable.
     * @param  ?string  $extraValue1  Custom value 1.
     * @param  ?string  $extraValue2  Custom value 2.
     * @param  ?string  $extraValue3  Custom value 3.
     * @param  ?string  $extraValue4  Custom value 4.
     * @return $this
     *
     * @throws \Exception
     */
    public function checkout(
        string $txn,
        float $amount,
        string $callbackUrl,
        string $customerName = 'Waking User',
        string $customerEmail = 'example@domain.com',
        string $customerPhone = '01xxxxxxxxx',
        string $customerCity = 'Dhaka',
        string $customerAddress = 'Dhaka',
        ?string $customerPostCode = null,
        ?string $clientIp = null,
        float $discountAmount = 0.00,
        float $discPercent = 0.00,
        ?string $customerState = null,
        ?string $customerCountry = 'BD',
        ?string $shippingAddress = null,
        ?string $shippingCity = null,
        ?string $shippingCountry = null,
        ?string $receivedPersonName = null,
        ?string $shippingPhoneNumber = null,
        string $currency = 'BDT',
        ?string $extraValue1 = null,
        ?string $extraValue2 = null,
        ?string $extraValue3 = null,
        ?string $extraValue4 = null
    ): self {
        $this->payload = [
            'prefix' => $this->config['merchant_prefix'],
            'token' => $this->token['token'],
            'return_url' => $callbackUrl,
            'cancel_url' => $callbackUrl,
            'store_id' => $this->token['store_id'],
            'amount' => $amount,
            'order_id' => $txn,
            'currency' => $currency,
            'customer_name' => $customerName,
            'customer_address' => $customerAddress,
            'customer_phone' => $customerPhone,
            'customer_city' => $customerCity,
            'customer_post_code' => $customerPostCode,
            'client_ip' => $clientIp ?? $this->getClientIp(),
            'discount_amount' => $discountAmount,
            'disc_percent' => $discPercent,
            'customer_email' => $customerEmail,
            'customer_state' => $customerState,
            'customer_country' => $customerCountry,
            'shipping_address' => $shippingAddress,
            'shipping_city' => $shippingCity,
            'shipping_country' => $shippingCountry,
            'received_person_name' => $receivedPersonName,
            'shipping_phone_number' => $shippingPhoneNumber,
            'value1' => $extraValue1,
            'value2' => $extraValue2,
            'value3' => $extraValue3,
            'value4' => $extraValue4,
        ];

        // Send request
        $this->responses['checkout'] = $this->sendRequest('secret-pay', payload: $this->payload);

        return $this;
    }

    /**
     * Verify the payment status.
     *
     * @param  string  $payment_ref  ShurjoPay payment_ref that is sent from ShurjoPay during callback.
     * @return array The response from the ShurjoPay service.
     *
     * @throws \Exception
     */
    public function verify(string $payment_ref): array
    {
        $this->responses['verify'] = $this->sendRequest('verification', payload: [
            'order_id' => $payment_ref,
        ]);

        if (is_array($this->responses['verify']) && !empty($this->responses['verify']) && is_object($this->responses['verify'][0])) {
            return (array) $this->responses['verify'][0];
        }

        throw new \Exception('Invalid response from ShurjoPay');
    }

    /**
     * Get the client's IP address.
     *
     * @return string
     */
    protected function getClientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}
