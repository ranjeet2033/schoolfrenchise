<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestPurchase;
use App\Models\MockTestQuestion;
use App\Services\MockTestQuestionImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminMockTestController extends Controller
{
    /**
     * Display listing of mock tests (packages & standalone tests).
     */
    public function index(Request $request)
    {
        $query = MockTest::whereNull('parent_id')
            ->with('course')
            ->withCount(['chapters', 'questions', 'attempts', 'purchases']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where('title', 'like', "%{$s}%");
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('type')) {
            if ($request->type === 'free') {
                $query->where('price', '<=', 0);
            } elseif ($request->type === 'paid') {
                $query->where('price', '>', 0);
            }
        }

        $mockTests = $query->latest()->paginate(15)->withQueryString();
        $courses = Course::where('status', true)->orderBy('course_name')->get();

        $stats = [
            'total'       => MockTest::whereNull('parent_id')->count(),
            'free'        => MockTest::whereNull('parent_id')->where('price', '<=', 0)->count(),
            'paid'        => MockTest::whereNull('parent_id')->where('price', '>', 0)->count(),
            'chapters'    => MockTest::whereNotNull('parent_id')->count(),
            'questions'   => MockTestQuestion::count(),
            'attempts'    => MockTestAttempt::count(),
        ];

        return view('admin.mock_tests.index', compact('mockTests', 'courses', 'stats'));
    }

    /**
     * Show form to create new mock test.
     */
    public function create()
    {
        $courses = Course::where('status', true)->orderBy('course_name')->get();
        return view('admin.mock_tests.create', compact('courses'));
    }

    /**
     * Store new mock test.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'              => 'required|string|max:191',
            'course_id'          => 'nullable|exists:courses,id',
            'duration_minutes'   => 'required|integer|min:1|max:300',
            'total_marks'        => 'nullable|integer|min:0',
            'passing_percentage' => 'required|integer|min:1|max:100',
            'price'              => 'required|numeric|min:0',
            'description'        => 'nullable|string',
            'instructions'       => 'nullable|string',
            'status'             => 'required|boolean',
            'thumbnail'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = 'mt_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('uploads/mock_tests');
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $filename);
            $validated['thumbnail_image'] = 'uploads/mock_tests/' . $filename;
        }

        $mockTest = MockTest::create($validated);

        AuditLog::record('mock_test_created', $mockTest, null, [
            'title' => $mockTest->title,
            'price' => $mockTest->price,
        ]);

        return redirect()->route('admin.mock-tests.index')
            ->with('success', "Mock Test '{$mockTest->title}' created successfully! You can now add chapters or questions.");
    }

    /**
     * Show form to edit mock test.
     */
    public function edit(MockTest $mockTest)
    {
        $courses = Course::where('status', true)->orderBy('course_name')->get();
        return view('admin.mock_tests.edit', compact('mockTest', 'courses'));
    }

    /**
     * Update mock test details.
     */
    public function update(Request $request, MockTest $mockTest)
    {
        $validated = $request->validate([
            'title'              => 'required|string|max:191',
            'course_id'          => 'nullable|exists:courses,id',
            'duration_minutes'   => 'required|integer|min:1|max:300',
            'total_marks'        => 'nullable|integer|min:0',
            'passing_percentage' => 'required|integer|min:1|max:100',
            'price'              => 'required|numeric|min:0',
            'description'        => 'nullable|string',
            'instructions'       => 'nullable|string',
            'status'             => 'required|boolean',
            'thumbnail'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = 'mt_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('uploads/mock_tests');
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $filename);
            $validated['thumbnail_image'] = 'uploads/mock_tests/' . $filename;
        }

        $old = $mockTest->toArray();
        $mockTest->update($validated);

        AuditLog::record('mock_test_updated', $mockTest, $old, $mockTest->toArray());

        return redirect()->route('admin.mock-tests.index')
            ->with('success', "Mock Test '{$mockTest->title}' updated successfully.");
    }

    /**
     * Delete mock test.
     */
    public function destroy(MockTest $mockTest)
    {
        $title = $mockTest->title;
        $mockTest->delete();

        AuditLog::record('mock_test_deleted', null, ['title' => $title]);

        return redirect()->route('admin.mock-tests.index')
            ->with('success', "Mock Test '{$title}' deleted successfully.");
    }

    /**
     * Chapter / Multiple Tests Management for a parent mock test.
     */
    public function chapters(MockTest $mockTest)
    {
        $mockTest->load(['chapters.questions', 'course']);
        $chapters = $mockTest->chapters()->withCount('questions')->get();

        return view('admin.mock_tests.chapters', compact('mockTest', 'chapters'));
    }

    /**
     * Store new Chapter under parent Mock Test.
     */
    public function storeChapter(Request $request, MockTest $mockTest)
    {
        $validated = $request->validate([
            'chapter_no'         => 'required|integer|min:1',
            'title'              => 'required|string|max:191',
            'duration_minutes'   => 'required|integer|min:1|max:300',
            'passing_percentage' => 'required|integer|min:1|max:100',
            'description'        => 'nullable|string',
            'instructions'       => 'nullable|string',
            'status'             => 'required|boolean',
            'thumbnail'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = 'chap_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('uploads/mock_tests');
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $filename);
            $thumbnailPath = 'uploads/mock_tests/' . $filename;
        }

        $chapter = MockTest::create([
            'parent_id'          => $mockTest->id,
            'chapter_no'         => $validated['chapter_no'],
            'title'              => $validated['title'],
            'course_id'          => $mockTest->course_id,
            'duration_minutes'   => $validated['duration_minutes'],
            'passing_percentage' => $validated['passing_percentage'],
            'price'              => 0.00, // Chapter unlocked via parent series
            'description'        => $validated['description'] ?? null,
            'instructions'       => $validated['instructions'] ?? $mockTest->instructions,
            'status'             => $validated['status'],
            'thumbnail_image'    => $thumbnailPath,
        ]);

        AuditLog::record('mock_test_chapter_created', $chapter, null, [
            'parent' => $mockTest->title,
            'chapter' => $chapter->title,
        ]);

        return redirect()->route('admin.mock-tests.chapters', $mockTest->id)
            ->with('success', "Chapter #{$chapter->chapter_no} '{$chapter->title}' added successfully! You can now add its questions.");
    }

    /**
     * Update Chapter under parent Mock Test.
     */
    public function updateChapter(Request $request, MockTest $mockTest, MockTest $chapter)
    {
        $validated = $request->validate([
            'chapter_no'         => 'required|integer|min:1',
            'title'              => 'required|string|max:191',
            'duration_minutes'   => 'required|integer|min:1|max:300',
            'passing_percentage' => 'required|integer|min:1|max:100',
            'description'        => 'nullable|string',
            'instructions'       => 'nullable|string',
            'status'             => 'required|boolean',
            'thumbnail'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = 'chap_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('uploads/mock_tests');
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $filename);
            $validated['thumbnail_image'] = 'uploads/mock_tests/' . $filename;
        }

        $chapter->update($validated);

        return redirect()->route('admin.mock-tests.chapters', $mockTest->id)
            ->with('success', "Chapter #{$chapter->chapter_no} updated successfully.");
    }

    /**
     * Delete Chapter.
     */
    public function destroyChapter(MockTest $mockTest, MockTest $chapter)
    {
        $chapterTitle = $chapter->title;
        $chapter->delete();

        return redirect()->route('admin.mock-tests.chapters', $mockTest->id)
            ->with('success', "Chapter '{$chapterTitle}' deleted successfully.");
    }

    /**
     * Questions management for a specific mock test / chapter.
     */
    public function questions(MockTest $mockTest)
    {
        $mockTest->load(['course', 'questions', 'parent']);
        return view('admin.mock_tests.questions', compact('mockTest'));
    }

    /**
     * Store single question in mock test.
     */
    public function storeQuestion(Request $request, MockTest $mockTest)
    {
        $validated = $request->validate([
            'question'       => 'required|string',
            'option_a'       => 'required|string',
            'option_b'       => 'required|string',
            'option_c'       => 'required|string',
            'option_d'       => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
            'marks'          => 'required|integer|min:1|max:100',
            'explanation'    => 'nullable|string',
        ]);

        $nextOrder = (int) $mockTest->questions()->max('sort_order') + 1;
        $validated['sort_order'] = $nextOrder;

        $question = $mockTest->questions()->create($validated);

        // Recalculate total marks
        $mockTest->update([
            'total_marks' => $mockTest->questions()->sum('marks'),
        ]);

        return back()->with('success', 'Question added successfully.');
    }

    /**
     * Download UTF-8 Sample CSV Template for Bulk Question Import.
     */
    public function downloadSampleCsv(MockTestQuestionImportService $importService)
    {
        $content = $importService->getSampleCsvContent();

        return response($content, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mock-test-questions-sample.csv"',
        ]);
    }

    /**
     * Preview parsed questions from CSV/XLSX or pasted text before importing.
     */
    public function previewBulkQuestions(Request $request, MockTest $mockTest, MockTestQuestionImportService $importService)
    {
        try {
            $result = $this->parseBulkPayload($request, $importService);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'errors'  => [$e->getMessage()],
            ], 422);
        }

        return response()->json([
            'success'      => empty($result['errors']) && !empty($result['questions']),
            'total_valid'  => count($result['questions']),
            'preview_rows' => array_slice($result['questions'], 0, 50),
            'errors'       => array_slice($result['errors'], 0, 20),
        ]);
    }

    /**
     * Import bulk questions from CSV/XLSX upload or pasted text into mock test.
     */
    public function bulkImportQuestions(Request $request, MockTest $mockTest, MockTestQuestionImportService $importService)
    {
        try {
            $result = $this->parseBulkPayload($request, $importService);
        } catch (\Throwable $e) {
            return back()->withErrors(['bulk_import' => $e->getMessage()])->withInput();
        }

        if (!empty($result['errors'])) {
            return back()
                ->withErrors(['bulk_import' => implode(' | ', array_slice($result['errors'], 0, 10))])
                ->withInput();
        }

        if (empty($result['questions'])) {
            return back()->withErrors(['bulk_import' => 'No valid questions found to import.'])->withInput();
        }

        $replaceExisting = $request->boolean('replace_existing');
        $importedCount = $importService->importIntoMockTest($mockTest, $result['questions'], $replaceExisting);

        $actionLabel = $replaceExisting ? 'replaced existing questions and imported' : 'imported';
        return back()->with('success', "Successfully {$actionLabel} {$importedCount} question(s)! Total marks updated to {$mockTest->fresh()->total_marks}.");
    }

    /**
     * Shared parser helper for file upload or pasted text bulk import.
     */
    private function parseBulkPayload(Request $request, MockTestQuestionImportService $importService): array
    {
        $importMode = $request->input('import_mode', 'file');

        if ($importMode === 'text') {
            $request->validate([
                'raw_text' => 'required|string|min:10',
            ]);
            return $importService->parsePastedText((string) $request->input('raw_text'));
        }

        $request->validate([
            'import_file' => 'required|file|mimes:csv,txt,xlsx|max:5120',
        ]);

        return $importService->parseUploadedFile($request->file('import_file'));
    }

    /**
     * Update question in mock test.
     */
    public function updateQuestion(Request $request, MockTest $mockTest, MockTestQuestion $question)
    {
        $validated = $request->validate([
            'question'       => 'required|string',
            'option_a'       => 'required|string',
            'option_b'       => 'required|string',
            'option_c'       => 'required|string',
            'option_d'       => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
            'marks'          => 'required|integer|min:1|max:100',
            'explanation'    => 'nullable|string',
        ]);

        $question->update($validated);

        // Recalculate total marks
        $mockTest->update([
            'total_marks' => $mockTest->questions()->sum('marks'),
        ]);

        return back()->with('success', 'Question updated successfully.');
    }

    /**
     * Delete question from mock test.
     */
    public function destroyQuestion(MockTest $mockTest, MockTestQuestion $question)
    {
        $question->delete();

        // Recalculate total marks
        $mockTest->update([
            'total_marks' => $mockTest->questions()->sum('marks'),
        ]);

        return back()->with('success', 'Question deleted successfully.');
    }

    /**
     * View student attempts for this mock test.
     */
    public function attempts(MockTest $mockTest)
    {
        $mockTest->load(['course', 'parent']);
        $attempts = MockTestAttempt::with('student')
            ->where('mock_test_id', $mockTest->id)
            ->latest('completed_at')
            ->latest('id')
            ->paginate(20);

        return view('admin.mock_tests.attempts', compact('mockTest', 'attempts'));
    }

    /**
     * Admin Orders & Revenue Hub for Mock Tests (Point 6).
     */
    public function orders(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = MockTestPurchase::with(['mockTest', 'student'])->latest('id');

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhere('payment_id', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_mobile', 'like', "%{$search}%")
                  ->orWhere('access_token', 'like', "%{$search}%")
                  ->orWhereHas('mockTest', function ($mq) use ($search) {
                      $mq->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        $totalRevenue = (float) MockTestPurchase::where('status', 'completed')->sum('amount_paid');
        $totalOrders = MockTestPurchase::where('status', 'completed')->count();
        $todayRevenue = (float) MockTestPurchase::where('status', 'completed')
            ->whereDate('created_at', now()->today())
            ->sum('amount_paid');
        $todayOrders = MockTestPurchase::where('status', 'completed')
            ->whereDate('created_at', now()->today())
            ->count();

        return view('admin.mock_tests.orders', compact(
            'orders',
            'status',
            'search',
            'totalRevenue',
            'totalOrders',
            'todayRevenue',
            'todayOrders'
        ));
    }
}
