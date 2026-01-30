# SMM (SOCIAL MEDIA MARKETING) - PHP

A lightweight, zero-dependency PHP client for connecting to compatible SMM (Social Media Marketing) Panels.

## Features
- **Zero Dependencies**: Uses native `curl` extension.
- **Universal**: Works in PHP 7.4+.

## Installation

```bash
composer require vanixjnk/smm
```

## Usage

```php
require_once 'vendor/autoload.php';

use vanixjnk\smm\smm;

// Initialize
$client = new smm('https://smm-provider.com/api/v2', 'YOUR_API_KEY');

// Get Balance
try {
    $balance = $client->getBalance();
    print_r($balance);
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}

// Add Order
// $order = $client->addOrder(123, 'https://example.com', 1000);
// print_r($order);

// Get Status
// $status = $client->getStatus($order['order']);
```

## API Reference
- `getServices()`
- `addOrder($service, $link, $quantity, $comments = null, $runs = null, $interval = null)`
- `getStatus($orderId)`
- `getMultiStatus($orderIds)`
- `createRefill($orderId)`
- `getRefillStatus($refillId)`
- `cancelOrders($orderIds)`
- `getBalance()`

## License
MIT
