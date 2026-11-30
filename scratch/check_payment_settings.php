<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Setting;
use App\Services\PaymentGatewayService;

echo "payment_gateway_mode: " . var_export(Setting::get('payment_gateway_mode'), true) . "\n";
echo "isSandbox: " . var_export(PaymentGatewayService::isSandbox(), true) . "\n";
echo "getPublicKey: " . var_export(PaymentGatewayService::getPublicKey(), true) . "\n";
echo "getKeySecret: " . var_export(PaymentGatewayService::getKeySecret(), true) . "\n";
echo "config mode: " . var_export(config('services.payment.mode'), true) . "\n";
