<?php

/**
 * Abstract Class ShurjoPayAbstract
 *
 * This abstract class provides common functionalities for the
 * ShurjoPay payment gateway service, including configuration
 * validation and HTTP client setup.
 */
abstract class ShurjoPayAbstract
{
    /**
     * Config Data
     *
     * @var array
     */
    protected $config = [];

    /**
     * Token response
     *
     * @var array
     */
    protected $token = [];

    /**
     * Responses
     *
     * @var array
     */
    protected $responses = [];

    /**
     * Payload
     *
     * @var array
     */
    protected $payload = []; // Declare the dynamic property here

    /**
     * Constructor
     */
    public function __construct($config = [])

    {
        $this->config = array_merge([
            'production_mode' => false,
            'base_uri' => [
                'sandbox' => 'https://sandbox.shurjopayment.com/api',
                'production' => 'https://engine.shurjopayment.com/api',
            ],
            'username' => 'sp_sandbox',
            'password' => 'pyyk97hu&6u6',
            'merchant_prefix' => 'NOK',
        ], $config);
        // Validate configuration
        $this->validateConfig();
        // Get grant token
        $this->token = $this->getToken();
    }

    /**
     * Validate configuration
     *
     * @throws Exception
     */
    protected function validateConfig(): void
    {
        if (!isset($this->config['username']) || !isset($this->config['password'])) {
            throw new Exception('Username and password are required');
        }

        if (!isset($this->config['merchant_prefix'])) {
            throw new Exception('Merchant prefix is required');
        }
    }

    /**
     * Get base URI
     */
    public function getBaseUri(): string
    {
        $baseUri = $this->config['base_uri'][$this->config['production_mode'] ? 'production' : 'sandbox'];
        return rtrim($baseUri, '/') . '/';
    }

    /**
     * Initialize cURL client
     */
    protected function client()
    {
        // Create a cURL handle
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $this->config['verify'] ?? false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
        ]);

        return $ch;
    }

    /**
     * Get Token for Pay Station
     *
     * @throws \Exception
     */
    public function getToken(): array
    {
        try {
            $ch = $this->client();
            curl_setopt($ch, CURLOPT_URL, $this->getBaseUri() . 'get_token');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'username' => $this->config['username'],
                'password' => $this->config['password'],
            ]));

            $response = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);

            if ($error) {
                throw new Exception($error);
            }

            return $this->parseResponse($response);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get the Bearer token.
     *
     * @throws \Exception
     */
    public function getBearerToken(): string
    {
        // Ensure the token array has the necessary data
        if (!isset($this->token['token_type']) || !isset($this->token['token'])) {
            throw new Exception('Token or token type is not available');
        }

        // Return the formatted Bearer token
        return $this->token['token_type'] . ' ' . trim($this->token['token']);
    }

    /**
     * Get responses
     */
    public function getResponses(): array
    {
        return $this->responses;
    }

    /**
     * Sanitize input
     *
     * @param  string|null  $input  Input string
     *
     * @throws \Exception
     */
    public function sanitizeInput(?string $input): ?string
    {
        if (!$input) {
            return $input;
        }
        $specialChars = ['<', '>', '&'];
        $output = str_replace($specialChars, '', $input);
        if (strlen($output) > 255) {
            throw new Exception('Input string length exceeds 255 characters');
        }

        return $output;
    }

    /**
     * Send request to the server
     *
     * @param  string  $url  URL to send the request
     * @param  array  $params  Query parameters
     * @param  array  $payload  Request payload
     * @param  array  $headers  Request headers
     * @param  string  $method  Request method
     * @param  bool  $parseResponse  Parse response
     *
     * @throws \Exception
     */
    public function sendRequest(string $url, array $params = [], array $payload = [], array $headers = [], string $method = 'POST', bool $parseResponse = true): array
    {
        try {
            $ch = $this->client();

            // Build the query string for the URL
            if (!empty($params)) {
                $queryString = http_build_query($params);
                $url .= '?' . $queryString;
            }
            $fullUrl = $this->getBaseUri() . $url;


            curl_setopt($ch, CURLOPT_URL, $fullUrl);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge([
                'Authorization: ' . $this->getBearerToken(),
            ], $headers));
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

            $response = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);
            if ($error) {
                throw new Exception($error);
            }

            return $parseResponse ? $this->parseResponse($response) : $response;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Parse response
     *
     * @param  mixed  $res
     *
     * @throws \Exception
     */
    protected function parseResponse($res): array
    {
        $res = json_decode($res);
        if (!isset($res->sp_code) || $res->sp_code == 200 || $res->sp_code == 1000) {
            return (array)$res;
        } else {
            if (isset($res->sp_message)) {
                $msg = $res->sp_message;
            } elseif (isset($res->message)) {
                $msg = $res->message;
            } else {
                $msg = 'Unknown error';
            }
            throw new Exception($msg);
        }
    }

    /**
     * Get the callback URL.
     *
     * @throws \Exception
     */
    public function getUrl(): ?string
    {
        if (array_key_exists('checkout', $this->responses)) {
            return $this->responses['checkout']['checkout_url'] ?? null;
        }

        throw new Exception('Callback URL is required');
    }

    /**
     * Redirect to the callback URL.
     *
     * @param  string|null  $callbackUrl  The callback url you want to redirect to. If not provided, it will use the last checkout response.
     *
     * @throws \Exception
     */
    public function redirect(?string $callbackUrl = null): never
    {

        if (!$callbackUrl && array_key_exists('checkout', $this->responses)) {
            $callbackUrl = $this->responses['checkout']['checkout_url'] ?? null;
        }

        if (!$callbackUrl) {
            throw new Exception('Callback URL is required');
        }

        header('Location: ' . $callbackUrl);
        exit;
    }

    /**
     * Common method to process verification.
     *
     * This method should be called before updating the merchant's database.
     * It checks the transaction response code provided by the payment gateway.
     *
     * 1000: A successful transaction.
     * 1001: Transaction is declined by customer's Issuer Bank.
     * 1002: Transaction is canceled by the customer.
     */
    protected function isTransactionSuccessful(int $responseCode): bool
    {
        return $responseCode === 1000;
    }
}
