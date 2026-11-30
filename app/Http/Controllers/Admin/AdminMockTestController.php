<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\MockTestQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminMockTestController extends Controller
{
    /**
     * Display listing of mock tests.
     */
    public function index(Request $request)
    {
        $query = MockTest::with('course')->withCount(['questions', 'attempts', 'purchases']);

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
            'total'       => MockTest::count(),
            'free'        => MockTest::where('price', '<=', 0)->count(),
            'paid'        => MockTest::where('price', '>', 0)->count(),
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
        ]);

        $mockTest = MockTest::create($validated);

        AuditLog::record('mock_test_created', $mockTest, null, [
            'title' => $mockTest->title,
            'price' => $mockTest->price,
        ]);

        return redirect()->route('admin.mock-tests.questions', $mockTest->id)
            ->with('success', "Mock Test '{$mockTest->title}' created successfully! Now add questions below.");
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
        ]);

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
     * Questions management for a specific mock test.
     */
    public function questions(MockTest $mockTest)
    {
        $mockTest->load(['course', 'questions']);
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
        $mockTest->load('course');
        $attempts = MockTestAttempt::with('student')
            ->where('mock_test_id', $mockTest->id)
            ->latest('completed_at')
            ->latest('id')
            ->paginate(20);

        return view('admin.mock_tests.attempts', compact('mockTest', 'attempts'));
    }
}
