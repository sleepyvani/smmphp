<?php

namespace vanixjnk\smm;

class smm
{
    private $apiKey;
    private $apiUrl;

    public function __construct($apiUrl, $apiKey)
    {
        $this->apiUrl = $apiUrl;
        $this->apiKey = $apiKey;
    }

    /**
     * Send a request to the SMM provider using curl
     */
    private function request($action, $data = [])
    {
        $formData = [
            'key' => $this->apiKey,
            'action' => $action
        ];

        if (!empty($data)) {
            foreach ($data as $key => $value) {
                if ($value !== null) {
                    $formData[$key] = $value;
                }
            }
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($formData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)');
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);

        if ($error) {
            throw new \Exception($error);
        }

        if ($httpCode >= 400) {
            throw new \Exception("HTTP Error: $httpCode");
        }

        $result = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // Some panels return HTML error pages or plain text
            throw new \Exception("Invalid JSON response: " . $response);
        }

        if (isset($result['error'])) {
            throw new \Exception($result['error']);
        }

        return $result;
    }

    /**
     * Service list
     */
    public function getServices()
    {
        return $this->request('services');
    }

    /**
     * Order status
     */
    public function getStatus($orderId)
    {
        return $this->request('status', ['order' => $orderId]);
    }

    /**
     * Multiple orders status
     */
    public function getMultiStatus($orderIds)
    {
        return $this->request('status', ['orders' => implode(',', $orderIds)]);
    }

    /**
     * Create refill
     */
    public function createRefill($orderId)
    {
        return $this->request('refill', ['order' => $orderId]);
    }

    /**
     * Create multiple refill
     */
    public function createMultiRefill($orderIds)
    {
        return $this->request('refill', ['orders' => implode(',', $orderIds)]);
    }

    /**
     * Get refill status
     */
    public function getRefillStatus($refillId)
    {
        return $this->request('refill_status', ['refill' => $refillId]);
    }

    /**
     * Get multiple refill status
     */
    public function getMultiRefillStatus($refillIds)
    {
        return $this->request('refill_status', ['refills' => implode(',', $refillIds)]);
    }

    /**
     * Create cancel
     */
    public function cancelOrders($orderIds)
    {
        return $this->request('cancel', ['orders' => implode(',', $orderIds)]);
    }

    /**
     * User balance
     */
    public function getBalance()
    {
        return $this->request('balance');
    }

    /**
     * Add a new order
     */
    public function addOrder($service, $link, $quantity, $comments = null, $runs = null, $interval = null)
    {
        $params = [
            'service' => $service,
            'link' => $link,
            'quantity' => $quantity
        ];

        if ($comments !== null) $params['comments'] = $comments;
        if ($runs !== null) $params['runs'] = $runs;
        if ($interval !== null) $params['interval'] = $interval;

        return $this->request('add', $params);
    }
}
