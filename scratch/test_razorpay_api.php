<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\PaymentGatewayService;
use Illuminate\Support\Facades\Http;

$key = PaymentGatewayService::getPublicKey();
$secret = PaymentGatewayService::getKeySecret();

echo "Testing Razorpay API with key: " . substr($key, 0, 12) . "... and secret: " . substr($secret, 0, 5) . "...\n";

try {
    $response = Http::withBasicAuth($key, $secret)
        ->timeout(10)
        ->post('https://api.razorpay.com/v1/orders', [
            'amount'   => 1000,
            'currency' => 'INR',
            'receipt'  => 'TEST_RECEIPT_001',
        ]);

    echo "Status: " . $response->status() . "\n";
    echo "Body: " . $response->body() . "\n";
} catch (\Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
