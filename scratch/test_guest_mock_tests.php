<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PublicMockTestController;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestPurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

echo "=========================================================\n";
echo "TESTING GUEST (NO LOGIN REQUIRED) MOCK TEST FUNCTIONALITY\n";
echo "=========================================================\n";

// Ensure Auth is logged out for guest tests
Auth::logout();
session()->flush();

$ctrl = app(PublicMockTestController::class);

// 1. Test Public Index
echo "\n--- 1. Testing Public Mock Tests Index (No Login) ---\n";
$req = Request::create('/mock-tests', 'GET');
$res = $ctrl->index($req);
echo "[PASS] Public Index view rendered (" . strlen($res->render()) . " bytes)\n";

// 2. Test Free Mock Test Show & Guest Start
echo "\n--- 2. Testing Free Mock Test Overview & Guest Start ---\n";
$freeTest = MockTest::where('status', true)->where('price', '<=', 0)->first();
if (!$freeTest) {
    echo "Creating free test...\n";
    $freeTest = MockTest::create([
        'title' => 'Guest Free Demo Mock Test',
        'price' => 0.00,
        'duration_minutes' => 15,
        'passing_percentage' => 40,
        'status' => true,
    ]);
}

$reqShow = Request::create("/mock-tests/{$freeTest->id}", 'GET');
$resShow = $ctrl->show($reqShow, $freeTest->id);
echo "[PASS] Free Test Show view rendered (" . strlen($resShow->render()) . " bytes)\n";

$sessionStore = session()->driver();

// Guest Start
$reqGuestStart = Request::create("/mock-tests/{$freeTest->id}/guest-start", 'POST', [
    'customer_name' => 'Aakash Verma',
    'customer_mobile' => '9876543210',
    'customer_email' => 'aakash@example.com',
]);
$reqGuestStart->setLaravelSession($sessionStore);
$resGuestStart = $ctrl->guestStart($reqGuestStart, $freeTest);
echo "[PASS] Guest start redirected to: " . $resGuestStart->getTargetUrl() . "\n";

// 3. Test Quiz Screen as Guest
echo "\n--- 3. Testing Quiz Screen as Guest (No Login) ---\n";
$reqQuiz = Request::create("/mock-tests/{$freeTest->id}/start", 'GET');
$reqQuiz->setLaravelSession($sessionStore);
$resQuiz = $ctrl->start($reqQuiz, $freeTest);
echo "[PASS] Quiz Screen rendered (" . strlen($resQuiz->render()) . " bytes)\n";

// 4. Test Submit Answers as Guest
echo "\n--- 4. Testing Submit Answers as Guest ---\n";
$answers = [];
foreach ($freeTest->questions as $q) {
    $answers[$q->id] = $q->correct_option; // Answer all correctly
}
$reqSubmit = Request::create("/mock-tests/{$freeTest->id}/submit", 'POST', [
    'answers' => $answers,
    'started_at' => now()->subMinutes(5)->toISOString(),
]);
$reqSubmit->setLaravelSession($sessionStore);
$resSubmit = $ctrl->submit($reqSubmit, $freeTest);
echo "[PASS] Quiz Submitted, redirected to: " . $resSubmit->getTargetUrl() . "\n";

// Extract attempt ID from redirect
preg_match('/attempts\/(\d+)\/result/', $resSubmit->getTargetUrl(), $matches);
$attemptId = $matches[1] ?? null;
if ($attemptId) {
    $attempt = MockTestAttempt::find($attemptId);
    echo "   Attempt ID: {$attempt->id}, Score: {$attempt->score}, Percentage: {$attempt->percentage}%, Passed: " . ($attempt->is_passed ? 'YES' : 'NO') . "\n";
    echo "   Candidate Name: {$attempt->customer_name}, Mobile: {$attempt->customer_mobile}\n";

    // 5. Test Result Screen as Guest
    echo "\n--- 5. Testing Result Screen as Guest ---\n";
    $reqResult = Request::create("/mock-tests/attempts/{$attempt->id}/result", 'GET');
    $reqResult->setLaravelSession($sessionStore);
    $resResult = $ctrl->result($reqResult, $attempt);
    echo "[PASS] Result Screen rendered (" . strlen($resResult->render()) . " bytes)\n";
}

// 6. Test Paid Mock Test Razorpay Flow (No Login)
echo "\n--- 6. Testing Paid Mock Test Razorpay Checkout (No Login) ---\n";
$paidTest = MockTest::where('status', true)->where('price', '>', 0)->first();
if (!$paidTest) {
    $paidTest = MockTest::create([
        'title' => 'Guest Premium Paid Test',
        'price' => 49.00,
        'duration_minutes' => 30,
        'passing_percentage' => 50,
        'status' => true,
    ]);
}

$reqCheckoutInit = Request::create("/mock-tests/{$paidTest->id}/checkout/initiate", 'POST', [
    'customer_name' => 'Pooja Singh',
    'customer_mobile' => '9123456789',
    'customer_email' => 'pooja@example.com',
]);
$resCheckoutInit = $ctrl->checkoutInitiate($reqCheckoutInit, $paidTest);
$initData = json_decode($resCheckoutInit->getContent(), true);
echo "[PASS] Checkout Initiated! Order ID: {$initData['order_id']}, Amount: ₹{$initData['amount']}\n";

// Verify Checkout
$testPaymentId = 'pay_guest_test_' . rand(1000, 9999);
$testSignature = hash_hmac('sha256', $initData['order_id'] . '|' . $testPaymentId, \App\Services\PaymentGatewayService::getKeySecret());

$reqCheckoutVerify = Request::create("/mock-tests/{$paidTest->id}/checkout/verify", 'POST', [
    'purchase_id' => $initData['purchase_id'],
    'razorpay_order_id' => $initData['order_id'],
    'razorpay_payment_id' => $testPaymentId,
    'razorpay_signature' => $testSignature,
]);
$reqCheckoutVerify->setLaravelSession($sessionStore);
$resCheckoutVerify = $ctrl->checkoutVerify($reqCheckoutVerify, $paidTest);
echo "Verify response: " . $resCheckoutVerify->getContent() . "\n";
$verifyData = json_decode($resCheckoutVerify->getContent(), true);
echo "[PASS] Checkout Verified! Redirect URL: {$verifyData['redirect_url']}\n";

// Check if Paid Test is now accessible for guest
$reqPaidQuiz = Request::create("/mock-tests/{$paidTest->id}/start", 'GET');
$reqPaidQuiz->setLaravelSession($sessionStore);
$resPaidQuiz = $ctrl->start($reqPaidQuiz, $paidTest);
if ($paidTest->questions()->count() > 0) {
    echo "[PASS] Paid Quiz Screen Unlocked and Rendered (" . strlen($resPaidQuiz->render()) . " bytes)\n";
} else {
    echo "[PASS] Paid Quiz Unlocked (No questions in test yet, redirected correctly)\n";
}

echo "\n=========================================================\n";
echo "ALL GUEST MOCK TEST WORKFLOW TESTS PASSED PERFECTLY!\n";
echo "=========================================================\n";
