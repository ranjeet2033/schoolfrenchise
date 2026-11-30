<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestPurchase;
use App\Models\MockTestQuestion;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

echo "====================================================\n";
echo "TESTING COMPLETE MOCK TEST MODULE\n";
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

// 1. Routes Verification
echo "--- 1. Testing Route Registrations ---\n";
assertCondition("Admin mock-tests.index route", Route::has('admin.mock-tests.index'));
assertCondition("Admin mock-tests.create route", Route::has('admin.mock-tests.create'));
assertCondition("Admin mock-tests.questions route", Route::has('admin.mock-tests.questions'));
assertCondition("Admin mock-tests.attempts route", Route::has('admin.mock-tests.attempts'));

assertCondition("Student mock-tests.index route", Route::has('student.mock-tests.index'));
assertCondition("Student mock-tests.show route", Route::has('student.mock-tests.show'));
assertCondition("Student mock-tests.start route", Route::has('student.mock-tests.start'));
assertCondition("Student mock-tests.submit route", Route::has('student.mock-tests.submit'));
assertCondition("Student mock-tests.result route", Route::has('student.mock-tests.result'));

// 2. Admin Creation & Question Addition
echo "\n--- 2. Testing Admin Mock Test & Question Operations ---\n";
$course = Course::first();

// Create a Free Mock Test
$freeTest = MockTest::create([
    'title'              => 'CCC Fundamental Computer Mock Test (Free Demo)',
    'course_id'          => $course?->id,
    'duration_minutes'   => 20,
    'total_marks'        => 0,
    'passing_percentage' => 50,
    'price'              => 0.00,
    'description'        => 'Practice basic computer concepts, hardware, and shortcuts.',
    'instructions'       => 'Choose the correct option for each question. Time limit is 20 minutes.',
    'status'             => true,
]);
assertCondition("Created Free MockTest (ID: {$freeTest->id})", $freeTest->id > 0 && $freeTest->isFree());

// Add 3 Questions to Free Mock Test
$q1 = $freeTest->questions()->create([
    'question'       => 'What is the brain of a computer?',
    'option_a'       => 'Monitor',
    'option_b'       => 'CPU (Central Processing Unit)',
    'option_c'       => 'Keyboard',
    'option_d'       => 'Mouse',
    'correct_option' => 'B',
    'marks'          => 2,
    'explanation'    => 'CPU handles all processing and calculations.',
    'sort_order'     => 1,
]);

$q2 = $freeTest->questions()->create([
    'question'       => 'Which shortcut key is used to save a file in MS Word?',
    'option_a'       => 'Ctrl + S',
    'option_b'       => 'Ctrl + O',
    'option_c'       => 'Ctrl + P',
    'option_d'       => 'Ctrl + Z',
    'correct_option' => 'A',
    'marks'          => 2,
    'explanation'    => 'Ctrl + S is universal shortcut to save.',
    'sort_order'     => 2,
]);

$q3 = $freeTest->questions()->create([
    'question'       => 'Which of the following is an Operating System?',
    'option_a'       => 'Google Chrome',
    'option_b'       => 'MS Excel',
    'option_c'       => 'Windows 11',
    'option_d'       => 'Adobe Photoshop',
    'correct_option' => 'C',
    'marks'          => 2,
    'explanation'    => 'Windows 11 is an operating system from Microsoft.',
    'sort_order'     => 3,
]);

$freeTest->update(['total_marks' => $freeTest->questions()->sum('marks')]);
assertCondition("Added 3 questions, Total Marks recalculated", $freeTest->fresh()->total_marks === 6);

// Create a Paid Mock Test
$paidTest = MockTest::create([
    'title'              => 'DCA Advanced Certification Exam (Premium)',
    'course_id'          => $course?->id,
    'duration_minutes'   => 45,
    'total_marks'        => 10,
    'passing_percentage' => 40,
    'price'              => 99.00,
    'description'        => 'Comprehensive certification mock assessment with detailed explanations.',
    'instructions'       => 'Attempt all questions.',
    'status'             => true,
]);
assertCondition("Created Paid MockTest (Price: ₹{$paidTest->price})", $paidTest->isPaid());

// 3. Student Access & Purchase Logic
echo "\n--- 3. Testing Student Access & Purchase Checks ---\n";
$student = Student::first();
assertCondition("Student access to Free test", $freeTest->isPurchasedByStudent($student->id) === true);
assertCondition("Student access to Paid test before purchase", $paidTest->isPurchasedByStudent($student->id) === false);

// Simulate purchase for paid test
$purchase = MockTestPurchase::create([
    'mock_test_id' => $paidTest->id,
    'student_id'   => $student->id,
    'order_id'     => 'order_test_999',
    'payment_id'   => 'pay_test_888',
    'amount_paid'  => 99.00,
    'status'       => 'completed',
]);
assertCondition("Student access to Paid test after purchase", $paidTest->isPurchasedByStudent($student->id) === true);

// 4. Student Quiz Submission & Auto-evaluation
echo "\n--- 4. Testing Student Quiz Attempt & Evaluation ---\n";
// Let's simulate student answers: Q1: B (Correct), Q2: A (Correct), Q3: D (Wrong, correct is C)
$submittedAnswers = [
    $q1->id => 'B',
    $q2->id => 'A',
    $q3->id => 'D',
];

$questions = $freeTest->questions()->get();
$correctCount = 0;
$wrongCount = 0;
$score = 0;
$reviewData = [];

foreach ($questions as $q) {
    $chosen = $submittedAnswers[$q->id] ?? null;
    $isCorrect = ($chosen === $q->correct_option);
    if ($isCorrect) {
        $correctCount++;
        $score += $q->marks;
    } else {
        $wrongCount++;
    }
    $reviewData[] = [
        'question_id'     => $q->id,
        'question'        => $q->question,
        'selected_option' => $chosen,
        'correct_option'  => $q->correct_option,
        'is_correct'      => $isCorrect,
        'marks'           => $q->marks,
    ];
}

$pct = ($score / $freeTest->total_marks) * 100;
$attempt = MockTestAttempt::create([
    'mock_test_id'        => $freeTest->id,
    'student_id'          => $student->id,
    'attempt_number'      => 1,
    'total_questions'     => 3,
    'attempted_questions' => 3,
    'correct_answers'     => $correctCount,
    'wrong_answers'       => $wrongCount,
    'score'               => $score,
    'percentage'          => $pct,
    'is_passed'           => $pct >= $freeTest->passing_percentage,
    'answers_payload'     => $reviewData,
    'started_at'          => now()->subMinutes(10),
    'completed_at'        => now(),
]);

assertCondition("Attempt score calculated (Expected 4/6 = 66.67%)", $attempt->score == 4 && round($attempt->percentage, 1) == 66.7);
assertCondition("Attempt pass status evaluated (Passed >= 50%)", $attempt->is_passed === true);
assertCondition("Review payload stored with question history", count($attempt->answers_payload) === 3);

// 5. Blade Views Rendering
echo "\n--- 5. Testing Blade Views Compilation ---\n";
try {
    $html1 = View::make('admin.mock_tests.index', [
        'mockTests' => MockTest::paginate(10),
        'courses'   => Course::all(),
        'stats'     => ['total' => 2, 'free' => 1, 'paid' => 1, 'questions' => 3, 'attempts' => 1],
    ])->render();
    assertCondition("admin.mock_tests.index view compiled", strlen($html1) > 1000);
} catch (\Throwable $e) {
    assertCondition("admin.mock_tests.index render", false, $e->getMessage());
}

try {
    $html2 = View::make('admin.mock_tests.questions', [
        'mockTest' => $freeTest->load('questions'),
    ])->render();
    assertCondition("admin.mock_tests.questions view compiled", strlen($html2) > 1000);
} catch (\Throwable $e) {
    assertCondition("admin.mock_tests.questions render", false, $e->getMessage());
}

try {
    $html3 = View::make('student.mock_tests.index', [
        'student'          => $student,
        'mockTests'        => MockTest::paginate(10),
        'purchasedTestIds' => [$paidTest->id],
        'studentAttempts'  => collect([$freeTest->id => collect([$attempt])]),
        'stats'            => ['total_available' => 2, 'my_attempts' => 1, 'passed_tests' => 1],
        'tab'              => 'all',
    ])->render();
    assertCondition("student.mock_tests.index view compiled", strlen($html3) > 1000);
} catch (\Throwable $e) {
    assertCondition("student.mock_tests.index render", false, $e->getMessage());
}

try {
    $html4 = View::make('student.mock_tests.quiz', [
        'student'       => $student,
        'mockTest'      => $freeTest,
        'questions'     => $freeTest->questions,
        'attemptNumber' => 1,
    ])->render();
    assertCondition("student.mock_tests.quiz view compiled", strlen($html4) > 1000);
} catch (\Throwable $e) {
    assertCondition("student.mock_tests.quiz render", false, $e->getMessage());
}

try {
    $html5 = View::make('student.mock_tests.result', [
        'student'  => $student,
        'mockTest' => $freeTest,
        'attempt'  => $attempt,
    ])->render();
    assertCondition("student.mock_tests.result view compiled", strlen($html5) > 1000);
} catch (\Throwable $e) {
    assertCondition("student.mock_tests.result render", false, $e->getMessage());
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
