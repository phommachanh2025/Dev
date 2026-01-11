<?php

namespace App\Http\Controllers;

use App\Models\PerformanceReview;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformanceReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = PerformanceReview::with(['employee', 'reviewer']);

        if ($user->role === 'employee') {
            $query->where('employee_id', $user->employee->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('period')) {
            $query->whereYear('review_period_start', $request->period);
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(10);
        $employees = Employee::select('id', 'first_name', 'last_name', 'employee_code')->get();

        return view('performance-reviews.index', compact('reviews', 'employees'));
    }

    public function create()
    {
        $employees = Employee::select('id', 'first_name', 'last_name', 'employee_code', 'manager_id')->get();
        $reviewers = Employee::whereHas('user', function($query) {
            $query->whereIn('role', ['admin', 'hr_manager', 'hr_staff', 'manager']);
        })->get();

        return view('performance-reviews.create', compact('employees', 'reviewers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'reviewer_id' => 'required|exists:employees,id',
            'review_period_start' => 'required|date',
            'review_period_end' => 'required|date|after:review_period_start',
            'overall_rating' => 'nullable|numeric|min:1|max:5',
            'goals_achievement' => 'nullable|numeric|min:1|max:5',
            'technical_skills' => 'nullable|numeric|min:1|max:5',
            'communication_skills' => 'nullable|numeric|min:1|max:5',
            'teamwork' => 'nullable|numeric|min:1|max:5',
            'leadership' => 'nullable|numeric|min:1|max:5',
            'initiative' => 'nullable|numeric|min:1|max:5',
            'strengths' => 'nullable|string|max:1000',
            'areas_for_improvement' => 'nullable|string|max:1000',
            'goals_next_period' => 'nullable|string|max:1000',
            'employee_comments' => 'nullable|string|max:1000',
            'status' => 'required|in:draft,pending_employee,pending_manager,completed',
        ]);

        PerformanceReview::create($validated);

        return redirect()->route('performance-reviews.index')
            ->with('success', 'ການປະເມີນຜົນການເຮັດວຽກໄດ້ຖືກສ້າງເລັດແລ້ວ');
    }

    public function show(PerformanceReview $performanceReview)
    {
        $performanceReview->load(['employee', 'reviewer']);
        
        $user = Auth::user();
        if ($user->role === 'employee') {
            if ($performanceReview->employee_id !== $user->employee->id) {
                abort(403);
            }
        }

        return view('performance-reviews.show', compact('performanceReview'));
    }

    public function edit(PerformanceReview $performanceReview)
    {
        $user = Auth::user();
        if ($performanceReview->status === 'completed') {
            return redirect()->route('performance-reviews.show', $performanceReview)
                ->with('error', 'ບໍ່ສາມາດແກ້ໄຂການປະເມີນທີ່ສຳເລັດແລ້ວໄດ້');
        }

        if ($user->role === 'employee') {
            if ($performanceReview->employee_id !== $user->employee->id) {
                abort(403);
            }
        }

        $employees = Employee::select('id', 'first_name', 'last_name', 'employee_code')->get();
        $reviewers = Employee::whereHas('user', function($query) {
            $query->whereIn('role', ['admin', 'hr_manager', 'hr_staff', 'manager']);
        })->get();

        return view('performance-reviews.edit', compact('performanceReview', 'employees', 'reviewers'));
    }

    public function update(Request $request, PerformanceReview $performanceReview)
    {
        if ($performanceReview->status === 'completed') {
            return redirect()->route('performance-reviews.show', $performanceReview)
                ->with('error', 'ບໍ່ສາມາດແກ້ໄຂການປະເມີນທີ່ສຳເລັດແລ້ວໄດ້');
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'reviewer_id' => 'required|exists:employees,id',
            'review_period_start' => 'required|date',
            'review_period_end' => 'required|date|after:review_period_start',
            'overall_rating' => 'nullable|numeric|min:1|max:5',
            'goals_achievement' => 'nullable|numeric|min:1|max:5',
            'technical_skills' => 'nullable|numeric|min:1|max:5',
            'communication_skills' => 'nullable|numeric|min:1|max:5',
            'teamwork' => 'nullable|numeric|min:1|max:5',
            'leadership' => 'nullable|numeric|min:1|max:5',
            'initiative' => 'nullable|numeric|min:1|max:5',
            'strengths' => 'nullable|string|max:1000',
            'areas_for_improvement' => 'nullable|string|max:1000',
            'goals_next_period' => 'nullable|string|max:1000',
            'employee_comments' => 'nullable|string|max:1000',
            'status' => 'required|in:draft,pending_employee,pending_manager,completed',
        ]);

        $performanceReview->update($validated);

        return redirect()->route('performance-reviews.index')
            ->with('success', 'ການປະເມີນຜົນການເຮັດວຽກໄດ້ຖືກອັບເດດແລ້ວ');
    }

    public function destroy(PerformanceReview $performanceReview)
    {
        if ($performanceReview->status === 'completed') {
            return redirect()->route('performance-reviews.index')
                ->with('error', 'ບໍ່ສາມາດລຶບການປະເມີນທີ່ສຳເລັດແລ້ວໄດ້');
        }

        $performanceReview->delete();

        return redirect()->route('performance-reviews.index')
            ->with('success', 'ການປະເມີນຜົນການເຮັດວຽກໄດ້ຖືກລຶບແລ້ວ');
    }

    public function updateStatus(Request $request, PerformanceReview $performanceReview)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,pending_employee,pending_manager,completed',
            'comments' => 'nullable|string|max:500'
        ]);

        $performanceReview->update([
            'status' => $validated['status'],
            'employee_comments' => $validated['comments'] ?? $performanceReview->employee_comments
        ]);

        $statusMessages = [
            'draft' => 'ການປະເມີນຖືກບັນທຶກເປັນຮ່າງ',
            'pending_employee' => 'ການປະເມີນຖືກສົ່ງໃຫ້ພະນັກງານກວດສອບ',
            'pending_manager' => 'ການປະເມີນຖືກສົ່ງໃຫ້ຜູ້ຈັດການກວດສອບ',
            'completed' => 'ການປະເມີນຖືກສຳເລັດແລ້ວ'
        ];

        return redirect()->route('performance-reviews.show', $performanceReview)
            ->with('success', $statusMessages[$validated['status']]);
    }

    public function exportPdf(PerformanceReview $performanceReview)
    {
        $performanceReview->load(['employee', 'reviewer']);
        
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('performance-reviews.pdf', compact('performanceReview'));
        
        $filename = 'performance_review_' . $performanceReview->employee->employee_code . '_' . $performanceReview->id . '.pdf';
        
        return $pdf->download($filename);
    }
}