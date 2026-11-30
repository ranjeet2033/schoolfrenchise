<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "1. Testing PublicController::home()...\n";
$publicCtrl = app(\App\Http\Controllers\PublicController::class);
$homeView = $publicCtrl->home();
echo "   Home rendered length: " . strlen($homeView->render()) . " bytes\n";

echo "2. Testing FranchisePublicController::create()...\n";
$franchiseCtrl = app(\App\Http\Controllers\FranchisePublicController::class);
$applyView = $franchiseCtrl->create();
echo "   Franchise Apply rendered length: " . strlen($applyView->render()) . " bytes\n";

echo "3. Testing FranchiseLandingController::showByCode()...\n";
$centre = \App\Models\Centre::first();
if ($centre) {
    $landingCtrl = app(\App\Http\Controllers\FranchiseLandingController::class);
    $centreView = $landingCtrl->showByCode($centre->centre_code);
    echo "   Centre Landing ({$centre->centre_code}) rendered length: " . strlen($centreView->render()) . " bytes\n";
} else {
    echo "   No active centre found to test centre landing.\n";
}

echo "ALL CONTROLLER TESTS COMPLETED SUCCESSFULLY!\n";
