<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Public Key: " . \App\Services\PaymentGatewayService::getPublicKey() . "\n";
echo "Sandbox: " . (\App\Services\PaymentGatewayService::isSandbox() ? "YES" : "NO") . "\n";
