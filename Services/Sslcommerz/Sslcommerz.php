<?php

namespace Services\Sslcommerz;


class Sslcommerz
{

    /**
     * configuration for sslcommerz
     * @var array
     */
    private $config = [
        'base_url' => [
            'sandbox' => 'https://sandbox.sslcommerz.com',
            'live' => 'https://securepay.sslcommerz.com',
        ],
        'store_id' => null,
        'store_password' => null,
    ];

    /**
     * Mode of the sslcommerz
     * @var bool
     */
    private $mode = false;

    /**
     * Sslcommerz constructor.
     * @param array $config
     */
    public function __construct(array $config, bool $mode = false)
    {
        $this->config = array_merge($this->config, $config);
        $this->mode = $mode;
        // check if store_id and store_password is set
        if (empty($this->config['store_id']) || empty($this->config['store_password'])) {
            throw new \Exception('store_id and store_password is required');
        }
    }

    /**
     * Send request to SSLCommerz using cURL
     * 
     * @param string $url
     * @param string $method
     * @param array $params
     * @param array $payload
     * @return array
     */
    protected function sendRequest(string $url, string $method = 'GET', array $params = [], array $payload = [])
    {
        // Initialize cURL session
        $ch = curl_init();

        // Build the query string for GET requests
        if ($method === 'GET' && !empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            // Add more headers if required
        ]);

        // Handle POST, PUT, DELETE requests
        if ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            if (!empty($payload)) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            }
        }

        // Execute the request
        $response = curl_exec($ch);

        // Check for cURL errors
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            return [
                'status' => 'error',
                'message' => 'cURL Error: ' . $error
            ];
        }

        // Close cURL session
        curl_close($ch);

        // Decode the response
        $decodedResponse = json_decode($response, true);

        // Return response as array
        return [
            'status' => 'success',
            'data' => $decodedResponse ?? $response
        ];
    }
}
