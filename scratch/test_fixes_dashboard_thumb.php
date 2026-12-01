<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MockTest;
use App\Models\Student;
use Illuminate\Support\Facades\View;

// 1. Verify top-level filtering vs child chapters
$allActive = MockTest::where('status', true)->count();
$topLevelActive = MockTest::whereNull('parent_id')->where('status', true)->count();
$chaptersActive = MockTest::whereNotNull('parent_id')->where('status', true)->count();

echo "All active rows: {$allActive}\n";
echo "Top-level active Mock Tests (shown on Dashboard/Home): {$topLevelActive}\n";
echo "Inner Chapters active (excluded from Dashboard/Home): {$chaptersActive}\n";

$availableMockTests = MockTest::whereNull('parent_id')
    ->where('status', true)
    ->with(['course', 'chapters.questions'])
    ->withCount(['questions', 'chapters'])
    ->latest()
    ->take(6)
    ->get();

foreach ($availableMockTests as $t) {
    if ($t->parent_id !== null) {
        echo "ERROR: Child chapter leaked into availableMockTests: ID {$t->id}\n";
        exit(1);
    }
    echo " - Top-level: {$t->title} (Chapters: {$t->chapters_count}, Total MCQs: " . $t->totalQuestionsCount() . ")\n";
}

// 2. Render updated views to ensure zero syntax/runtime errors
$student = Student::first();
if ($student) {
    $html = View::make('student.dashboard', [
        'student' => $student,
        'admission' => $student->admissions()->first(),
        'totalFees' => 0,
        'totalPaid' => 0,
        'totalDues' => 0,
        'recentPayments' => collect(),
        'studyMaterials' => collect(),
        'availableMockTests' => $availableMockTests,
        'totalMockTestsCount' => $topLevelActive,
        'recentNotifications' => collect(),
        'unreadNotificationsCount' => 0,
        'totalSessions' => 0,
        'presentSessions' => 0,
        'attendanceRate' => 0,
        'certificate' => null,
    ])->render();
    echo "Rendered student.dashboard successfully (bytes: " . strlen($html) . ")\n";
}

$htmlSection = View::make('partials.mock_tests_section', [
    'mockTests' => $availableMockTests,
])->render();
echo "Rendered partials.mock_tests_section successfully (bytes: " . strlen($htmlSection) . ")\n";

$htmlIndex = View::make('pages.mock_tests.index', [
    'mockTests' => MockTest::whereNull('parent_id')->where('status', true)->paginate(12),
    'tab' => 'all',
    'search' => '',
    'stats' => ['total_available' => $topLevelActive, 'free_count' => 0, 'paid_count' => 0, 'my_attempts' => 0, 'passed_tests' => 0],
    'purchasedTestIds' => [],
    'studentAttempts' => collect(),
    'student' => null,
    'layout' => 'layouts.app',
])->render();
echo "Rendered pages.mock_tests.index successfully (bytes: " . strlen($htmlIndex) . ")\n";
