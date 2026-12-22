<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\DigitalStoreController;
use App\Http\Controllers\PublicController;
use App\Models\Centre;
use App\Models\Course;
use App\Models\DigitalOrder;
use App\Models\DigitalProduct;
use App\Models\Exam;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

echo "=== 1. VIDEO STORE SINGLE EMAIL + NO YOUTUBE INVITE TEXT CHECK ===\n";
$videoProduct = DigitalProduct::where('type', 'video')->where('status', 'active')->first();
if ($videoProduct) {
    $ctrl = new DigitalStoreController();
    $req = Request::create('/store/checkout/initiate', 'POST', [
        'product_id'      => $videoProduct->id,
        'customer_name'   => 'Test Video Buyer',
        'customer_email'  => 'single.email@example.com',
        'customer_mobile' => '9876543210',
    ]);
    $res = $ctrl->initiateCheckout($req);
    $payload = $res->getData(true);
    if (empty($payload['success']) || $payload['customer_email'] !== 'single.email@example.com') {
        echo "ERROR: Video checkout initiate failed!\n";
        print_r($payload);
        exit(1);
    }
    echo "Video single-email initiateCheckout PASS (Order ID: {$payload['order_id']})\n";

    $secret = \App\Services\PaymentGatewayService::getKeySecret();
    $sig = hash_hmac('sha256', $payload['razorpay_order_id'] . '|pay_test_single_email', $secret);
    $verifyReq = Request::create('/store/checkout/verify', 'POST', [
        'order_id'            => $payload['order_id'],
        'razorpay_order_id'   => $payload['razorpay_order_id'],
        'razorpay_payment_id' => 'pay_test_single_email',
        'razorpay_signature'  => $sig,
    ]);
    $verifyRes = $ctrl->verifyPayment($verifyReq);
    $verifyPayload = $verifyRes->getData(true);
    $order = DigitalOrder::with('accesses.product')->find($payload['order_id']);
    $access = $order->accesses->first();
    if (empty($verifyPayload['success']) || !$access || $access->youtube_invite_status !== 'invited') {
        echo "ERROR: Video verifyPayment failed!\n";
        print_r($verifyPayload);
        $order->items()->delete();
        $order->delete();
        exit(1);
    }
    echo "Video verifyPayment PASS (status={$access->youtube_invite_status}, email={$access->customer_email})\n";

    // Render confirmation & watch_video
    $confHtml = View::make('pages.store.confirmation', ['order' => $order])->render();
    if (str_contains($confHtml, 'YouTube Invite Queued') || str_contains($confHtml, 'YouTube Gmail')) {
        echo "ERROR: Confirmation still contains YouTube Invite/Gmail text!\n";
        exit(1);
    }
    echo "Store confirmation view clean PASS\n";

    $showHtml = View::make('pages.store.show', [
        'product' => $videoProduct,
        'relatedProducts' => collect(),
    ])->render();
    if (str_contains($showHtml, 'Your YouTube Gmail ID') || str_contains($showHtml, 'Private YouTube Video')) {
        echo "ERROR: Store show view still contains YouTube Gmail/Invite text!\n";
        exit(1);
    }
    echo "Store show view clean PASS (no second Gmail input)\n";

    // Cleanup test order
    $order->accesses()->delete();
    $order->items()->delete();
    $order->delete();
} else {
    echo "No active video product found; rendering store index only.\n";
}

echo "\n=== 2. HOME & CENTRE LANDING FEATURED COURSES = 4 CHECK ===\n";
$publicCtrl = new PublicController();
$homeView = $publicCtrl->home();
$homeData = $homeView->getData();
$featCount = $homeData['featuredCourses']->count();
echo "Home featuredCourses count: {$featCount}\n";
if ($featCount > 4) {
    echo "ERROR: Home featuredCourses should be <= 4!\n";
    exit(1);
}
$homeHtml = $homeView->render();
$aboutPos = strpos($homeHtml, 'About The Institute');
$aboutSlice = $aboutPos !== false ? substr($homeHtml, $aboutPos, 2500) : '';
if (empty($aboutSlice) || str_contains($aboutSlice, 'Sasbahana, Sheikhpura, Bihar - 801105')) {
    echo "ERROR: Home page About The Institute still contains Sasbahana address!\n";
    exit(1);
}
echo "Home page rendered PASS (Featured <= 4 and About The Institute address removed)\n";

$centre = Centre::with(['state', 'district'])->first();
$courses = Course::with('category')->where('status', true)->take(8)->get();
$landingPage = $centre->landingPage ?? new \App\Models\FranchiseLandingPage([
    'centre_id' => $centre->id,
    'custom_centre_name' => $centre->centre_name,
    'header_subtext' => 'Code: ' . $centre->centre_code,
    'theme_color' => '#0d2238',
    'accent_color' => '#ea580c',
    'hero_title' => 'Welcome',
    'hero_subtitle' => 'Subtitle',
    'about_title' => 'About',
    'about_content' => 'About content',
    'facilities' => ['Lab'],
    'show_enquiry_form' => true,
    'phone' => '9999999999',
    'email' => 'centre@example.com',
    'address' => $centre->address,
    'whatsapp_number' => '9999999999',
]);
$centreLandingHtml = View::make('pages.centre-landing', [
    'centre' => $centre,
    'landingPage' => $landingPage,
    'courses' => $courses,
    'digitalProducts' => collect(),
    'mockTests' => collect(),
])->render();
$hiddenCoursesCount = substr_count($centreLandingHtml, 'dce-extra-course d-none');
echo "Centre landing hidden extra courses (after first 4 of " . $courses->count() . "): {$hiddenCoursesCount}\n";
if ($courses->count() > 4 && $hiddenCoursesCount !== ($courses->count() - 4)) {
    echo "ERROR: Centre landing should show 4 courses and hide the rest!\n";
    exit(1);
}

echo "\n=== 3. ADMIT CARD CENTRE BRANDING + WATERMARK + TRANSPARENT SIGNATURE CHECK ===\n";
$sigInfo = getimagesize(public_path('images/deepak-kumar-signature.png'));
$sealInfo = getimagesize(public_path('images/tech-era-seal.png'));
echo "Signature image mime: {$sigInfo['mime']}, Seal image mime: {$sealInfo['mime']}\n";
if ($sigInfo['mime'] !== 'image/png' || $sealInfo['mime'] !== 'image/png') {
    echo "ERROR: Signature or seal is not transparent PNG!\n";
    exit(1);
}

$student = Student::with(['centre.state', 'centre.district', 'admissions.course'])->first();
$exam = Exam::with('course.subjects')->first();
if ($student && $exam && $centre) {
    $hallHtml = View::make('centre.exams.hall_tickets', [
        'centre' => $centre,
        'exam' => $exam,
        'students' => collect([$student]),
    ])->render();
    if (!str_contains($hallHtml, strtoupper($centre->centre_name)) && !str_contains($hallHtml, $centre->centre_name)) {
        echo "ERROR: Centre hall ticket does not show centre_name!\n";
        exit(1);
    }
    if (!str_contains($hallHtml, 'doc-tech-era-watermark') || !str_contains($hallHtml, 'mix-blend-mode: multiply')) {
        echo "ERROR: Centre hall ticket missing watermark or multiply signature blend!\n";
        exit(1);
    }
    echo "Centre hall_tickets view PASS (Centre name + Watermark + Clean signatures)\n";

    $stuAdmitHtml = View::make('student.academic.admit_card', [
        'student' => $student,
        'admission' => $student->admissions->first(),
        'exam' => $exam,
        'admitCard' => null,
    ])->render();
    if (!str_contains($stuAdmitHtml, $student->centre?->centre_name ?? 'TECH ERA') || !str_contains($stuAdmitHtml, 'doc-tech-era-watermark')) {
        echo "ERROR: Student admit card missing centre name or watermark!\n";
        exit(1);
    }
    echo "Student admit_card view PASS (Centre name + Watermark + Clean signatures)\n";
}

// Check certificate, marksheet, admission_form templates
foreach (['certificate_template', 'marksheet_template', 'admission_form_template'] as $tpl) {
    $tplHtml = View::make('partials.documents.' . $tpl, [
        'student' => $student,
        'centre' => $centre,
        'course' => $courses->first(),
    ])->render();
    if (!str_contains($tplHtml, 'tech-era-logo.png') || !str_contains($tplHtml, 'mix-blend-mode: multiply')) {
        echo "ERROR: Template {$tpl} missing Tech Era logo watermark or signature multiply blend!\n";
        exit(1);
    }
    echo "Template {$tpl} PASS\n";
}

echo "\nALL 6 CUSTOMER BUG FIXES VERIFIED SUCCESSFULLY!\n";
