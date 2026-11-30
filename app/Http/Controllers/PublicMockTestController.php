<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestPurchase;
use App\Services\PaymentGatewayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PublicMockTestController extends Controller
{
    /**
     * Determine layout based on user auth state.
     */
    protected function getLayout(): string
    {
        return (Auth::check() && Auth::user()->isStudent()) ? 'layouts.student' : 'layouts.app';
    }

    /**
     * Helper to verify if user has access to a mock test or its parent series.
     */
    protected function isTestUnlocked(Request $request, MockTest $mockTest, &$matchedPurchase = null): bool
    {
        if ($mockTest->isFree()) {
            return true;
        }

        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;

        // Check student enrolment purchase
        if ($student && $mockTest->isPurchasedByStudent($student->id)) {
            return true;
        }

        // Check direct or parent session unlock
        if ($request->session()->has('mock_test_unlocked_' . $mockTest->id)) {
            return true;
        }
        if ($mockTest->parent_id && $request->session()->has('mock_test_unlocked_' . $mockTest->parent_id)) {
            return true;
        }

        // Check token from request
        $token = $request->query('token');
        if ($token) {
            $testIds = [$mockTest->id];
            if ($mockTest->parent_id) {
                $testIds[] = $mockTest->parent_id;
            }

            $purchase = MockTestPurchase::whereIn('mock_test_id', $testIds)
                ->where('access_token', $token)
                ->where('status', 'completed')
                ->first();

            if ($purchase) {
                $matchedPurchase = $purchase;
                $request->session()->put('mock_test_unlocked_' . $mockTest->id, $token);
                if ($mockTest->parent_id) {
                    $request->session()->put('mock_test_unlocked_' . $mockTest->parent_id, $token);
                }
                $request->session()->put('mock_test_user_' . $mockTest->id, [
                    'name'   => $purchase->customer_name,
                    'email'  => $purchase->customer_email,
                    'mobile' => $purchase->customer_mobile,
                ]);
                return true;
            }
        }

        return false;
    }

    /**
     * Public Catalog of Mock Tests.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'all');
        $search = trim((string) $request->query('q', ''));

        // Display top-level test series & standalone tests
        $query = MockTest::whereNull('parent_id')
            ->where('status', true)
            ->with(['course', 'chapters.questions'])
            ->withCount(['questions', 'chapters']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($tab === 'free') {
            $query->where('price', '<=', 0);
        } elseif ($tab === 'paid') {
            $query->where('price', '>', 0);
        }

        $mockTests = $query->latest()->paginate(12)->withQueryString();

        // Get student purchases if logged in
        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;
        $purchasedTestIds = [];
        $studentAttempts = collect();

        if ($student) {
            $purchasedTestIds = MockTestPurchase::where('student_id', $student->id)
                ->where('status', 'completed')
                ->pluck('mock_test_id')
                ->toArray();

            $studentAttempts = MockTestAttempt::where('student_id', $student->id)
                ->get()
                ->groupBy('mock_test_id');
        }

        $stats = [
            'total_available' => MockTest::whereNull('parent_id')->where('status', true)->count(),
            'free_count'      => MockTest::whereNull('parent_id')->where('status', true)->where('price', '<=', 0)->count(),
            'paid_count'      => MockTest::whereNull('parent_id')->where('status', true)->where('price', '>', 0)->count(),
            'my_attempts'     => $student ? MockTestAttempt::where('student_id', $student->id)->count() : 0,
            'passed_tests'    => $student ? MockTestAttempt::where('student_id', $student->id)->where('is_passed', true)->count() : 0,
        ];

        $layout = $this->getLayout();

        return view('pages.mock_tests.index', compact(
            'mockTests',
            'tab',
            'search',
            'stats',
            'purchasedTestIds',
            'studentAttempts',
            'student',
            'layout'
        ));
    }

    /**
     * Public Mock Test / Series Overview & Chapter Listing.
     */
    public function show(Request $request, $idOrSlug)
    {
        $mockTest = MockTest::where('status', true)
            ->where(function ($q) use ($idOrSlug) {
                $q->where('id', $idOrSlug)->orWhere('slug', $idOrSlug);
            })
            ->with(['course', 'questions', 'chapters.questions', 'parent'])
            ->firstOrFail();

        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;

        // Check if unlocked / purchased
        $isUnlocked = $this->isTestUnlocked($request, $mockTest);

        // Student's previous attempts if logged in
        $attempts = collect();
        if ($student) {
            $testIds = [$mockTest->id];
            if ($mockTest->chapters->isNotEmpty()) {
                $testIds = array_merge($testIds, $mockTest->chapters->pluck('id')->toArray());
            }

            $attempts = MockTestAttempt::whereIn('mock_test_id', $testIds)
                ->where('student_id', $student->id)
                ->latest('id')
                ->get();
        }

        $latestAttempt = $attempts->first();
        $bestAttempt = $attempts->sortByDesc('score')->first();

        $razorpayKey = PaymentGatewayService::getPublicKey();
        $layout = $this->getLayout();

        return view('pages.mock_tests.show', compact(
            'mockTest',
            'isUnlocked',
            'attempts',
            'latestAttempt',
            'bestAttempt',
            'student',
            'razorpayKey',
            'layout'
        ));
    }

    /**
     * Guest Start for Free Mock Test (stores guest details in session).
     */
    public function guestStart(Request $request, MockTest $mockTest)
    {
        if ($mockTest->isPaid()) {
            return redirect()->route('mock-tests.show', $mockTest->id)
                ->with('error', 'This is a premium mock test. Please complete checkout to unlock.');
        }

        $validated = $request->validate([
            'customer_name'   => 'required|string|max:191',
            'customer_mobile' => 'required|string|size:10',
            'customer_email'  => 'nullable|email|max:191',
        ]);

        $request->session()->put('mock_test_user_' . $mockTest->id, [
            'name'   => $validated['customer_name'],
            'mobile' => $validated['customer_mobile'],
            'email'  => $validated['customer_email'] ?? '',
        ]);

        if ($mockTest->parent_id) {
            $request->session()->put('mock_test_user_' . $mockTest->parent_id, [
                'name'   => $validated['customer_name'],
                'mobile' => $validated['customer_mobile'],
                'email'  => $validated['customer_email'] ?? '',
            ]);
        }

        return redirect()->route('mock-tests.start', $mockTest->id);
    }

    /**
     * Initiate Razorpay checkout for Paid Mock Test (Guest or Student).
     */
    public function checkoutInitiate(Request $request, MockTest $mockTest)
    {
        if ($mockTest->isFree()) {
            return response()->json([
                'success'      => true,
                'is_free'      => true,
                'redirect_url' => route('mock-tests.start', $mockTest->id),
            ]);
        }

        $validated = $request->validate([
            'customer_name'   => 'required|string|max:191',
            'customer_email'  => 'required|email|max:191',
            'customer_mobile' => 'required|string|size:10',
        ]);

        $amount = (float) $mockTest->price;
        $orderNumber = 'MT' . date('Ymd') . rand(1000, 9999);
        $razorpayOrderId = 'order_' . date('Ymd') . '_' . strtolower(Str::random(14));

        $publicKey = PaymentGatewayService::getPublicKey();
        $secret = PaymentGatewayService::getKeySecret();

        // Create order via Razorpay API if live credentials exist
        if (str_starts_with($publicKey, 'rzp_') && !empty($secret) && $secret !== 'TECH_ERA_SECURE_SALT_KEY_2026') {
            try {
                $response = Http::withBasicAuth($publicKey, $secret)
                    ->timeout(10)
                    ->post('https://api.razorpay.com/v1/orders', [
                        'amount'   => (int) round($amount * 100),
                        'currency' => 'INR',
                        'receipt'  => $orderNumber,
                        'notes'    => [
                            'mock_test_id'  => (string) $mockTest->id,
                            'customer_name' => $validated['customer_name'],
                        ],
                    ]);

                if ($response->successful() && !empty($response->json('id'))) {
                    $razorpayOrderId = $response->json('id');
                }
            } catch (\Throwable $e) {
                Log::warning('Razorpay Order API creation warning: ' . $e->getMessage());
            }
        }

        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;

        $purchase = MockTestPurchase::create([
            'mock_test_id'    => $mockTest->id,
            'student_id'      => $student?->id,
            'customer_name'   => $validated['customer_name'],
            'customer_email'  => strtolower(trim($validated['customer_email'])),
            'customer_mobile' => trim($validated['customer_mobile']),
            'order_id'        => $razorpayOrderId,
            'amount_paid'     => $amount,
            'status'          => 'pending',
        ]);

        return response()->json([
            'success'           => true,
            'purchase_id'       => $purchase->id,
            'order_id'          => $razorpayOrderId,
            'razorpay_order_id' => $razorpayOrderId,
            'amount_paise'      => (int) round($amount * 100),
            'amount'            => $amount,
            'currency'          => 'INR',
            'key_id'            => $publicKey,
            'test_title'        => $mockTest->title,
            'customer_name'     => $purchase->customer_name,
            'customer_email'    => $purchase->customer_email,
            'customer_mobile'   => $purchase->customer_mobile,
            'is_sandbox'        => PaymentGatewayService::isSandbox(),
        ]);
    }

    /**
     * Verify payment signature and grant immediate access.
     */
    public function checkoutVerify(Request $request, MockTest $mockTest)
    {
        $validated = $request->validate([
            'purchase_id'         => 'required|exists:mock_test_purchases,id',
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'nullable|string',
        ]);

        $purchase = MockTestPurchase::findOrFail($validated['purchase_id']);

        // Check signature if not in sandbox
        if (!PaymentGatewayService::isSandbox()) {
            $isValid = PaymentGatewayService::verifySignature(
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature'] ?? ''
            );

            if (!$isValid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment signature verification failed. Please contact support.',
                ], 400);
            }
        }

        $accessToken = Str::random(40);

        $purchase->update([
            'payment_id'   => $validated['razorpay_payment_id'],
            'access_token' => $accessToken,
            'status'       => 'completed',
        ]);

        // Save session unlock for this mock test
        $request->session()->put('mock_test_unlocked_' . $mockTest->id, $accessToken);
        $request->session()->put('mock_test_user_' . $mockTest->id, [
            'name'   => $purchase->customer_name,
            'email'  => $purchase->customer_email,
            'mobile' => $purchase->customer_mobile,
        ]);

        // Also unlock child chapters if this is a series
        foreach ($mockTest->chapters as $chap) {
            $request->session()->put('mock_test_unlocked_' . $chap->id, $accessToken);
            $request->session()->put('mock_test_user_' . $chap->id, [
                'name'   => $purchase->customer_name,
                'email'  => $purchase->customer_email,
                'mobile' => $purchase->customer_mobile,
            ]);
        }

        // Determine destination: If series with chapters, redirect to package overview with chapters unlocked, else to start
        $destUrl = ($mockTest->chapters()->count() > 0)
            ? route('mock-tests.show', $mockTest->id)
            : route('mock-tests.start', $mockTest->id);

        return response()->json([
            'success'      => true,
            'redirect_url' => $destUrl,
        ]);
    }

    /**
     * Interactive Quiz Screen (Taking the mock test / chapter).
     */
    public function start(Request $request, MockTest $mockTest)
    {
        $mockTest->load(['parent', 'course']);

        // If this mock test is a package containing chapters and has NO direct questions, redirect to chapter selection
        if ($mockTest->chapters()->count() > 0 && $mockTest->questions()->count() === 0) {
            return redirect()->route('mock-tests.show', $mockTest->id)
                ->with('info', 'Please choose a chapter below to start the test.');
        }

        if (!$this->isTestUnlocked($request, $mockTest)) {
            $parentTest = $mockTest->parent ?: $mockTest;
            return redirect()->route('mock-tests.show', $parentTest->id)
                ->with('error', 'This is a premium mock test. Please complete payment to unlock.');
        }

        $questions = $mockTest->questions()
            ->select('id', 'mock_test_id', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'marks')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($questions->isEmpty()) {
            $backRoute = $mockTest->parent_id ? route('mock-tests.show', $mockTest->parent_id) : route('mock-tests.show', $mockTest->id);
            return redirect($backRoute)
                ->with('error', 'This mock test does not have any questions yet. Please check back later.');
        }

        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;

        // Candidate details
        $guestUser = $request->session()->get('mock_test_user_' . $mockTest->id)
            ?? ($mockTest->parent_id ? $request->session()->get('mock_test_user_' . $mockTest->parent_id) : []);

        $candidateName = $student?->full_name ?? ($guestUser['name'] ?? 'Candidate');

        $attemptNumber = 1;
        if ($student) {
            $attemptNumber = (int) MockTestAttempt::where('mock_test_id', $mockTest->id)
                ->where('student_id', $student->id)
                ->count() + 1;
        }

        $layout = $this->getLayout();

        return view('pages.mock_tests.quiz', compact(
            'mockTest',
            'questions',
            'candidateName',
            'student',
            'attemptNumber',
            'layout'
        ));
    }

    /**
     * Submit mock test answers and compute result.
     */
    public function submit(Request $request, MockTest $mockTest)
    {
        if (!$this->isTestUnlocked($request, $mockTest)) {
            abort(403, 'Unauthorized access to mock test.');
        }

        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;

        $studentAnswers = $request->input('answers', []);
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

        $guestUser = $request->session()->get('mock_test_user_' . $mockTest->id)
            ?? ($mockTest->parent_id ? $request->session()->get('mock_test_user_' . $mockTest->parent_id) : []);

        $customerName = $student?->full_name ?? ($guestUser['name'] ?? 'Candidate');
        $customerEmail = $student?->email ?? ($guestUser['email'] ?? null);
        $customerMobile = $student?->mobile_number ?? ($guestUser['mobile'] ?? null);

        $attemptNumber = 1;
        if ($student) {
            $attemptNumber = (int) MockTestAttempt::where('mock_test_id', $mockTest->id)
                ->where('student_id', $student->id)
                ->count() + 1;
        }

        $accessToken = $request->session()->get('mock_test_unlocked_' . $mockTest->id)
            ?? ($mockTest->parent_id ? $request->session()->get('mock_test_unlocked_' . $mockTest->parent_id) : null);

        $attempt = MockTestAttempt::create([
            'mock_test_id'        => $mockTest->id,
            'student_id'          => $student?->id,
            'customer_name'       => $customerName,
            'customer_email'      => $customerEmail,
            'customer_mobile'     => $customerMobile,
            'access_token'        => $accessToken,
            'attempt_number'      => $attemptNumber,
            'total_questions'     => $totalQuestions,
            'attempted_questions' => $attemptedQuestions,
            'correct_answers'     => $correctAnswers,
            'wrong_answers'       => $wrongAnswers,
            'score'               => $totalScore,
            'percentage'          => $percentage,
            'is_passed'           => $isPassed,
            'answers_payload'     => $detailedReview,
            'started_at'          => $request->input('started_at') ? Carbon::parse($request->input('started_at')) : now()->subMinutes($mockTest->duration_minutes),
            'completed_at'        => now(),
        ]);

        $request->session()->put('mock_test_attempt_access_' . $attempt->id, true);

        return redirect()->route('mock-tests.result', $attempt->id);
    }

    /**
     * Display instant score card and question review.
     */
    public function result(Request $request, MockTestAttempt $attempt)
    {
        $attempt->load(['mockTest.course', 'student.centre', 'mockTest.parent']);
        $mockTest = $attempt->mockTest;
        $student = $attempt->student;

        $layout = $this->getLayout();

        return view('pages.mock_tests.result', compact('attempt', 'mockTest', 'student', 'layout'));
    }

    /**
     * My Purchases Portal for Mock Tests (Point 3).
     * Candidates can enter Mobile, Email, or Access Token to see all their purchased mock tests.
     */
    public function myPurchases(Request $request)
    {
        $student = (Auth::check() && Auth::user()->isStudent()) ? Auth::user()->student : null;
        $query = trim((string) $request->input('query', ''));

        // If query is empty and logged in as student, pre-fill with mobile or email
        if (empty($query) && $student) {
            $query = $student->mobile_number ?: $student->email;
        }

        $purchases = collect();

        if (!empty($query)) {
            $purchases = MockTestPurchase::with(['mockTest.chapters', 'mockTest.course'])
                ->where('status', 'completed')
                ->where(function ($q) use ($query, $student) {
                    $q->where('customer_mobile', $query)
                      ->orWhere('customer_email', $query)
                      ->orWhere('access_token', $query)
                      ->orWhere('order_id', $query)
                      ->orWhere('payment_id', $query);

                    if ($student) {
                        $q->orWhere('student_id', $student->id);
                    }
                })
                ->latest()
                ->get();

            if ($purchases->isEmpty()) {
                session()->flash('not_found', "No mock test purchases found matching '{$query}'. Please check your mobile number or email address.");
            }
        }

        $layout = $this->getLayout();

        return view('pages.mock_tests.my_purchases', compact('purchases', 'query', 'student', 'layout'));
    }
}
