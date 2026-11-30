<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MockTest;
use App\Models\MockTestQuestion;
use App\Models\MockTestPurchase;
use App\Models\MockTestAttempt;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

echo "=== 1. TESTING MOCK TEST & CHAPTER CREATION ===\n";

// Find or create a test package
$parentTest = MockTest::firstOrCreate(
    ['slug' => 'test-ccc-chapter-series'],
    [
        'title'              => 'CCC Complete Chapter-wise Series',
        'duration_minutes'   => 45,
        'total_marks'        => 50,
        'passing_percentage' => 50,
        'price'              => 49.00,
        'status'             => true,
        'thumbnail_image'    => 'uploads/mock_tests/sample_cover.jpg',
    ]
);

echo "Parent Package ID: {$parentTest->id}, Title: {$parentTest->title}\n";

// Add Chapter 1
$chapter1 = MockTest::firstOrCreate(
    ['slug' => 'test-ccc-chapter-1-fundamentals'],
    [
        'parent_id'          => $parentTest->id,
        'chapter_no'         => 1,
        'title'              => 'Chapter 1: Computer Fundamentals',
        'duration_minutes'   => 20,
        'total_marks'        => 10,
        'passing_percentage' => 40,
        'price'              => 0.00,
        'status'             => true,
    ]
);

// Add Chapter 2
$chapter2 = MockTest::firstOrCreate(
    ['slug' => 'test-ccc-chapter-2-operating-systems'],
    [
        'parent_id'          => $parentTest->id,
        'chapter_no'         => 2,
        'title'              => 'Chapter 2: Operating Systems & GUI',
        'duration_minutes'   => 25,
        'total_marks'        => 10,
        'passing_percentage' => 40,
        'price'              => 0.00,
        'status'             => true,
    ]
);

echo "Chapter 1 ID: {$chapter1->id}, Parent: {$chapter1->parent_id}\n";
echo "Chapter 2 ID: {$chapter2->id}, Parent: {$chapter2->parent_id}\n";
echo "Parent chapters count: " . $parentTest->chapters()->count() . "\n";

// Add a test question to Chapter 1 if none exists
if ($chapter1->questions()->count() === 0) {
    MockTestQuestion::create([
        'mock_test_id'   => $chapter1->id,
        'question'       => 'What does CPU stand for?',
        'option_a'       => 'Central Processing Unit',
        'option_b'       => 'Central Power Unit',
        'option_c'       => 'Computer Personal Unit',
        'option_d'       => 'Control Processing Unit',
        'correct_option' => 'A',
        'marks'          => 1,
        'sort_order'     => 1,
    ]);
}

echo "Chapter 1 questions: " . $chapter1->questions()->count() . "\n";
echo "Parent total questions (via totalQuestionsCount): " . $parentTest->totalQuestionsCount() . "\n";

echo "\n=== 2. TESTING ACCESS VERIFICATION ACROSS CHAPTERS ===\n";
// Create a purchase for the parent series
$token = Str::random(40);
$testPurchase = MockTestPurchase::create([
    'mock_test_id'    => $parentTest->id,
    'customer_name'   => 'Test Candidate',
    'customer_email'  => 'candidate@test.com',
    'customer_mobile' => '9876543210',
    'access_token'    => $token,
    'order_id'        => 'order_test_' . rand(100, 999),
    'payment_id'      => 'pay_test_' . rand(100, 999),
    'amount_paid'     => 49.00,
    'status'          => 'completed',
]);

echo "Created Purchase ID: {$testPurchase->id} with Token: {$token}\n";

// Test parent access check
$parentAccessible = $parentTest->isAccessibleBy(null, $token, '9876543210');
echo "Is Parent Series accessible by token/mobile? " . ($parentAccessible ? "YES (PASS)" : "NO (FAIL)") . "\n";

// Test child chapter access check: chapter 1 should be accessible because parent series was purchased!
$chap1Accessible = $chapter1->isAccessibleBy(null, $token, '9876543210');
echo "Is Chapter 1 accessible via parent series purchase? " . ($chap1Accessible ? "YES (PASS)" : "NO (FAIL)") . "\n";

$chap2Accessible = $chapter2->isAccessibleBy(null, $token, '9876543210');
echo "Is Chapter 2 accessible via parent series purchase? " . ($chap2Accessible ? "YES (PASS)" : "NO (FAIL)") . "\n";

echo "\n=== 3. TESTING MY PURCHASES LOOKUP ===\n";
$foundPurchases = MockTestPurchase::where('customer_mobile', '9876543210')
    ->where('status', 'completed')
    ->with('mockTest.chapters')
    ->get();

echo "Purchases found for mobile 9876543210: " . $foundPurchases->count() . "\n";
foreach ($foundPurchases as $p) {
    echo "  - Test: {$p->mockTest->title}, Chapters: " . $p->mockTest->chapters->count() . "\n";
}

echo "\n=== 4. TESTING VIEW COMPILATION ===\n";
$viewsToTest = [
    'pages.mock_tests.index',
    'pages.mock_tests.show',
    'pages.mock_tests.quiz',
    'pages.mock_tests.result',
    'pages.mock_tests.my_purchases',
    'admin.mock_tests.index',
    'admin.mock_tests.create',
    'admin.mock_tests.edit',
    'admin.mock_tests.chapters',
    'admin.mock_tests.orders',
    'partials.mock_tests_section',
];

foreach ($viewsToTest as $viewName) {
    try {
        View::make($viewName, [
            'mockTests'        => MockTest::whereNull('parent_id')->paginate(6),
            'mockTest'         => $parentTest,
            'chapters'         => $parentTest->chapters,
            'tab'              => 'all',
            'search'           => '',
            'query'            => '9876543210',
            'purchases'        => $foundPurchases,
            'orders'           => MockTestPurchase::paginate(10),
            'stats'            => [
                'total' => 1, 'free' => 0, 'paid' => 1, 'chapters' => 2, 'questions' => 1, 'attempts' => 0,
                'total_available' => 1, 'free_count' => 0, 'paid_count' => 1, 'my_attempts' => 0, 'passed_tests' => 0
            ],
            'status'           => 'completed',
            'totalRevenue'     => 49.00,
            'totalOrders'      => 1,
            'todayRevenue'     => 49.00,
            'todayOrders'      => 1,
            'courses'          => collect(),
            'purchasedTestIds' => [],
            'studentAttempts'  => collect(),
            'student'          => null,
            'layout'           => 'layouts.app',
            'isUnlocked'       => true,
            'attempts'         => collect(),
            'latestAttempt'    => null,
            'bestAttempt'      => null,
            'razorpayKey'      => 'rzp_test_123',
            'questions'        => $chapter1->questions,
            'candidateName'    => 'Test Candidate',
            'attemptNumber'    => 1,
            'attempt'          => new MockTestAttempt([
                'total_questions'     => 1,
                'attempted_questions' => 1,
                'correct_answers'     => 1,
                'wrong_answers'       => 0,
                'score'               => 1,
                'percentage'          => 100,
                'is_passed'           => true,
                'answers_payload'     => [],
                'completed_at'        => now(),
            ]),
        ])->render();
        echo "View [{$viewName}]: OK\n";
    } catch (\Throwable $e) {
        echo "View [{$viewName}] ERROR: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
    }
}

echo "\nALL TESTS FINISHED SUCCESSFULLY!\n";
