<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestPurchase;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentMockTestController extends Controller
{
    use HasStudentContext;

    /**
     * Display listing of mock tests in Student Portal.
     */
    public function index(Request $request)
    {
        $student = $this->getStudent();
        $query = MockTest::whereNull('parent_id')
            ->where('status', true)
            ->with(['course', 'chapters.questions'])
            ->withCount(['questions', 'chapters']);

        $tab = $request->input('tab', 'all');

        if ($tab === 'free') {
            $query->where('price', '<=', 0);
        } elseif ($tab === 'paid') {
            $query->where('price', '>', 0);
        } elseif ($tab === 'my_tests') {
            $purchasedIds = MockTestPurchase::where('student_id', $student->id)
                ->where('status', 'completed')
                ->pluck('mock_test_id');
            $attemptedIds = MockTestAttempt::where('student_id', $student->id)
                ->pluck('mock_test_id');

            $allMyIds = $purchasedIds->merge($attemptedIds)->unique();
            $query->whereIn('id', $allMyIds);
        }

        $mockTests = $query->latest()->paginate(12)->withQueryString();

        // Get student purchases & attempts for badge indicators
        $purchasedTestIds = MockTestPurchase::where('student_id', $student->id)
            ->where('status', 'completed')
            ->pluck('mock_test_id')
            ->toArray();

        $studentAttempts = MockTestAttempt::where('student_id', $student->id)
            ->get()
            ->groupBy('mock_test_id');

        $stats = [
            'total_available' => MockTest::whereNull('parent_id')->where('status', true)->count(),
            'my_attempts'     => MockTestAttempt::where('student_id', $student->id)->count(),
            'passed_tests'    => MockTestAttempt::where('student_id', $student->id)->where('is_passed', true)->count(),
        ];

        return view('student.mock_tests.index', compact('student', 'mockTests', 'purchasedTestIds', 'studentAttempts', 'stats', 'tab'));
    }

    /**
     * View Mock Test overview and instructions before starting.
     */
    public function show(MockTest $mockTest)
    {
        $student = $this->getStudent();
        $mockTest->load(['course', 'questions', 'chapters.questions', 'parent']);

        $isPurchased = $mockTest->isPurchasedByStudent($student->id);
        $attempts = MockTestAttempt::where('mock_test_id', $mockTest->id)
            ->where('student_id', $student->id)
            ->latest('id')
            ->get();

        $latestAttempt = $attempts->first();
        $bestAttempt = $attempts->sortByDesc('score')->first();

        return view('student.mock_tests.show', compact('student', 'mockTest', 'isPurchased', 'attempts', 'latestAttempt', 'bestAttempt'));
    }

    /**
     * Initiate Razorpay payment order for paid mock test.
     */
    public function purchaseInitiate(Request $request, MockTest $mockTest)
    {
        $student = $this->getStudent();

        if ($mockTest->isFree()) {
            return response()->json(['success' => true, 'is_free' => true, 'redirect_url' => route('student.mock-tests.start', $mockTest->id)]);
        }

        if ($mockTest->isPurchasedByStudent($student->id)) {
            return response()->json(['success' => true, 'already_purchased' => true, 'redirect_url' => route('student.mock-tests.start', $mockTest->id)]);
        }

        try {
            $orderData = PaymentGatewayService::createOrder(
                (float) $mockTest->price,
                $student->full_name,
                $student->mobile,
                $student->email ?? null,
                "Mock Test Purchase: {$mockTest->title}",
                $student->roll_no,
                null,
                $student->id,
                'UPI'
            );

            return response()->json([
                'success'      => true,
                'order_id'     => $orderData['order_id'],
                'amount_paise' => $orderData['amount_paise'],
                'currency'     => $orderData['currency'],
                'key_id'       => $orderData['key_id'],
                'mock_test_id' => $mockTest->id,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Verify payment signature and grant access to paid mock test.
     */
    public function purchaseVerify(Request $request, MockTest $mockTest)
    {
        $student = $this->getStudent();

        $validated = $request->validate([
            'order_id'           => 'required|string',
            'gateway_payment_id' => 'required|string',
            'gateway_signature'  => 'required|string',
        ]);

        $orderId = $validated['order_id'];
        $paymentId = $validated['gateway_payment_id'];
        $signature = $validated['gateway_signature'];

        // Reconcile via PaymentGatewayService
        $transaction = PaymentGatewayService::reconcilePayment($orderId, $paymentId, $signature, $request->all());

        if ($transaction->status !== 'success') {
            return redirect()->route('student.mock-tests.show', $mockTest->id)
                ->with('error', 'Payment verification failed: ' . ($transaction->error_message ?? 'Invalid signature'));
        }

        // Record Mock Test Purchase
        MockTestPurchase::firstOrCreate(
            [
                'mock_test_id' => $mockTest->id,
                'student_id'   => $student->id,
            ],
            [
                'order_id'    => $orderId,
                'payment_id'  => $paymentId,
                'amount_paid' => $mockTest->price,
                'status'      => 'completed',
            ]
        );

        AuditLog::record('student_mock_test_purchased', $mockTest, null, [
            'student_id'   => $student->id,
            'mock_test_id' => $mockTest->id,
            'amount'       => $mockTest->price,
        ]);

        return redirect()->route('student.mock-tests.show', $mockTest->id)
            ->with('success', "Payment successful! '{$mockTest->title}' is now unlocked. You can start your test!");
    }

    /**
     * Interactive Quiz Screen (Taking the mock test).
     */
    public function start(MockTest $mockTest)
    {
        $student = $this->getStudent();

        // Security check: Must be free or purchased
        if (!$mockTest->isPurchasedByStudent($student->id)) {
            return redirect()->route('student.mock-tests.show', $mockTest->id)
                ->with('error', 'This is a premium mock test. Please complete payment to unlock.');
        }

        $questions = $mockTest->questions()
            ->select('id', 'mock_test_id', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'marks')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($questions->isEmpty()) {
            return redirect()->route('student.mock-tests.show', $mockTest->id)
                ->with('error', 'This mock test does not have any questions yet. Please check back later.');
        }

        $attemptNumber = (int) MockTestAttempt::where('mock_test_id', $mockTest->id)
            ->where('student_id', $student->id)
            ->count() + 1;

        return view('student.mock_tests.quiz', compact('student', 'mockTest', 'questions', 'attemptNumber'));
    }

    /**
     * Submit test answers and compute result.
     */
    public function submit(Request $request, MockTest $mockTest)
    {
        $student = $this->getStudent();

        if (!$mockTest->isPurchasedByStudent($student->id)) {
            abort(403, 'Unauthorized access to mock test.');
        }

        $studentAnswers = $request->input('answers', []); // [ question_id => 'A'|'B'|'C'|'D' ]
        $questions = $mockTest->questions()->get();

        $totalQuestions = $questions->count();
        $attemptedQuestions = 0;
        $correctAnswers = 0;
        $wrongAnswers = 0;
        $totalScore = 0.0;
        $maxPossibleScore = (float) $questions->sum('marks') ?: 1.0;

        $detailedReview = [];

        foreach ($questions as $q) {
            $selectedOpt = isset($studentAnswers[$q->id]) ? strtoupper(trim($studentAnswers[$q->id])) : null;
            $isAttempted = !empty($selectedOpt);
            $isCorrect = false;

            if ($isAttempted) {
                $attemptedQuestions++;
                if ($selectedOpt === $q->correct_option) {
                    $isCorrect = true;
                    $correctAnswers++;
                    $totalScore += (float) $q->marks;
                } else {
                    $wrongAnswers++;
                }
            }

            $detailedReview[] = [
                'question_id'     => $q->id,
                'question'        => $q->question,
                'option_a'        => $q->option_a,
                'option_b'        => $q->option_b,
                'option_c'        => $q->option_c,
                'option_d'        => $q->option_d,
                'selected_option' => $selectedOpt,
                'correct_option'  => $q->correct_option,
                'is_correct'      => $isCorrect,
                'marks'           => $q->marks,
                'explanation'     => $q->explanation,
            ];
        }

        $percentage = round(($totalScore / $maxPossibleScore) * 100, 2);
        $isPassed = $percentage >= $mockTest->passing_percentage;

        $attemptNumber = (int) MockTestAttempt::where('mock_test_id', $mockTest->id)
            ->where('student_id', $student->id)
            ->count() + 1;

        $attempt = MockTestAttempt::create([
            'mock_test_id'        => $mockTest->id,
            'student_id'          => $student->id,
            'attempt_number'      => $attemptNumber,
            'total_questions'     => $totalQuestions,
            'attempted_questions' => $attemptedQuestions,
            'correct_answers'     => $correctAnswers,
            'wrong_answers'       => $wrongAnswers,
            'score'               => $totalScore,
            'percentage'          => $percentage,
            'is_passed'           => $isPassed,
            'answers_payload'     => $detailedReview,
            'started_at'          => $request->input('started_at') ? \Carbon\Carbon::parse($request->input('started_at')) : now()->subMinutes($mockTest->duration_minutes),
            'completed_at'        => now(),
        ]);

        return redirect()->route('student.mock-tests.result', $attempt->id);
    }

    /**
     * Display instant score card and question-by-question review.
     */
    public function result(MockTestAttempt $attempt)
    {
        $student = $this->getStudent();

        if ($attempt->student_id !== $student->id) {
            abort(403, 'Unauthorized access to test result.');
        }

        $attempt->load(['mockTest.course', 'student.centre']);
        $mockTest = $attempt->mockTest;

        return view('student.mock_tests.result', compact('student', 'attempt', 'mockTest'));
    }
}
