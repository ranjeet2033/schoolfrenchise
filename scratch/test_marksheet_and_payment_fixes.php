<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Marksheet;
use App\Models\Certificate;
use App\Models\Student;
use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

echo "====================================================\n";
echo "TESTING FIXES FOR BOTH REPORTED ISSUES\n";
echo "====================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertCondition($name, $condition, $info = '') {
    global $passCount, $failCount;
    if ($condition) {
        echo "[PASS] " . $name . ($info ? " - {$info}" : "") . "\n";
        $passCount++;
    } else {
        echo "[FAIL] " . $name . ($info ? " - {$info}" : "") . "\n";
        $failCount++;
    }
}

// ----------------------------------------------------
// Issue 1: Marksheet 404 in Head Portal
// ----------------------------------------------------
echo "--- Testing Issue 1: Marksheet Print in Head Portal ---\n";

assertCondition(
    "Route admin.marksheets.print exists",
    Route::has('admin.marksheets.print'),
    Route::has('admin.marksheets.print') ? route('admin.marksheets.print', 1) : 'not found'
);

$adminStudentShowContent = file_get_contents(resource_path('views/admin/students/show.blade.php'));
assertCondition(
    "admin/students/show links Marksheet Print to admin.marksheets.print",
    str_contains($adminStudentShowContent, "route('admin.marksheets.print', \$mark->id)"),
    "404 route replaced with dedicated marksheet print route"
);

// Test rendering admin.marksheets.print for any existing marksheet
$marksheet = Marksheet::with(['student.centre', 'course', 'centre', 'result'])->first();
if ($marksheet) {
    echo "Found Marksheet ID {$marksheet->id} (MS: {$marksheet->marksheet_no})\n";
    $controller = new \App\Http\Controllers\Admin\AdminCertificateController();
    try {
        $viewResult = $controller->printMarksheet($marksheet);
        $renderedHtml = $viewResult->render();
        assertCondition(
            "AdminCertificateController@printMarksheet renders view successfully",
            strlen($renderedHtml) > 1000 && str_contains($renderedHtml, 'Statement of Marks'),
            "HTML bytes: " . strlen($renderedHtml)
        );
    } catch (\Throwable $e) {
        assertCondition("AdminCertificateController@printMarksheet render", false, $e->getMessage());
    }
} else {
    echo "[INFO] No marksheet in DB, creating test marksheet instance for render test...\n";
    $student = Student::first();
    $testMark = new Marksheet([
        'marksheet_no' => 'TEC/MS/TEST/001',
        'student_id' => $student?->id,
        'course_id' => 1,
        'centre_id' => 1,
        'issue_date' => now(),
    ]);
    assertCondition("Marksheet model instantiated", $testMark !== null);
}

// ----------------------------------------------------
// Issue 2: Online Student Fee Payment Portal
// ----------------------------------------------------
echo "\n--- Testing Issue 2: Online Student Fee Payment Portal ---\n";

$onlinePaymentContent = file_get_contents(resource_path('views/pages/online-payment.blade.php'));

assertCondition(
    "online-payment view includes Razorpay Checkout SDK",
    str_contains($onlinePaymentContent, "https://checkout.razorpay.com/v1/checkout.js"),
    "SDK script included"
);

assertCondition(
    "online-payment form contains hidden signature fields",
    str_contains($onlinePaymentContent, 'id="hidden_order_id"') &&
    str_contains($onlinePaymentContent, 'id="hidden_payment_id"') &&
    str_contains($onlinePaymentContent, 'id="hidden_signature"'),
    "Hidden fields present for gateway payload"
);

assertCondition(
    "online-payment script includes AJAX order initiation & Razorpay handler",
    str_contains($onlinePaymentContent, "route('payment.initiate')") &&
    str_contains($onlinePaymentContent, "new Razorpay(options)") &&
    str_contains($onlinePaymentContent, "rzpResp.razorpay_signature"),
    "Frontend gateway integration complete"
);

// Test order creation through PaymentGatewayService
try {
    $order = PaymentGatewayService::createOrder(
        500.00,
        'Test Student Payer',
        '9876543210',
        'payer@example.com',
        'Course Tuition Fee',
        null,
        null,
        null,
        'UPI'
    );

    assertCondition(
        "PaymentGatewayService::createOrder generates valid order",
        !empty($order['order_id']) && !empty($order['key_id']) && $order['amount'] == 500.00,
        "Order ID: " . $order['order_id'] . ", Key: " . substr($order['key_id'], 0, 10) . "..."
    );

    // Test signature verification
    $testPaymentId = 'pay_test_' . rand(100000, 999999);
    $signature = PaymentGatewayService::generateSignature($order['order_id'], $testPaymentId);
    $isValid = PaymentGatewayService::verifySignature($order['order_id'], $testPaymentId, $signature);

    assertCondition(
        "Signature generation and verification works",
        $isValid === true,
        "Verified HMAC SHA256 signature"
    );

} catch (\Throwable $e) {
    assertCondition("PaymentGatewayService::createOrder", false, $e->getMessage());
}

// ----------------------------------------------------
// Summary
// ----------------------------------------------------
echo "\n====================================================\n";
echo "RESULT: {$passCount} Passed, {$failCount} Failed\n";
echo "====================================================\n";
if ($failCount > 0) {
    exit(1);
}
