<?php

namespace App\Http\Controllers;

use App\Models\ExitInterview;
use App\Models\Resignation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Department; // Added for filtering options

class ExitInterviewController extends Controller
{
    /**
     * Display a listing of exit interviews.
     */
    public function index(Request $request)
    {
        $departments = Department::all();
        $query = ExitInterview::whereHas('resignation.employee') // Ensure both exist
            ->with(['resignation.employee', 'interviewer'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('resignation', function ($q) use ($search) {
                $q->whereHas('employee', function ($q2) use ($search) {
                    $q2->where('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%")
                       ->orWhere('employee_code', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('department')) {
            $query->whereHas('resignation', function ($q) use ($request) {
                $q->whereHas('employee', function ($q2) use ($request) {
                    $q2->where('department_id', $request->department);
                });
            });
        }

        if ($request->filled('resignation_status')) {
            $query->whereHas('resignation', function ($q) use ($request) {
                $q->where('status', $request->resignation_status);
            });
        }

        if ($request->filled('overall_experience')) {
            $query->where('overall_experience', $request->overall_experience);
        }

        $exitInterviews = $query->paginate(15);
        
        // Get resignations without exit interviews for dropdown
        $pendingResignations = Resignation::doesntHave('exitInterview')
            ->with('employee')
            ->where('status', 'approved')
            ->get();

        return view('exit-interviews.index', compact('exitInterviews', 'departments', 'pendingResignations'));
    }

    /**
     * Show the form for creating exit interview
     */
    public function create(Resignation $resignation)
    {
        if ($resignation->exitInterview) {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ສາກສອບອອກມີຢູ່ແລ້ວ');
        }

        return view('exit-interviews.create', compact('resignation'));
    }

    /**
     * Store exit interview
     */
    public function store(Request $request, Resignation $resignation)
    {
        if ($resignation->exitInterview) {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ສາກສອບອອກມີຢູ່ແລ້ວ');
        }

        $validated = $request->validate([
            'interview_date' => 'required|date',
            'feedback' => 'nullable|string|max:2000',
            'suggestions' => 'nullable|string|max:2000',
            'would_rehire' => 'nullable|string|max:100',
            'overall_experience' => 'nullable|in:excellent,good,average,poor',
        ]);

        $exitInterview = $resignation->exitInterview()->create([
            ...$validated,
            'interviewed_by' => Auth::id(),
        ]);

        \App\Models\AuditLog::logAction(
            'create',
            'ExitInterview',
            $exitInterview->id,
            "Exit Interview for Resignation ID: {$resignation->id}",
            null,
            $validated
        );

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ສາກສອບອອກບັນທຶກສຳເລັດ');
    }

    /**
     * Show exit interview
     */
    public function show(ExitInterview $exitInterview)
    {
        $exitInterview->load(['resignation.employee', 'interviewer']);
        return view('exit-interviews.show', compact('exitInterview'));
    }

    /**
     * Edit exit interview
     */
    public function edit(ExitInterview $exitInterview)
    {
        $exitInterview->load(['resignation.employee']);
        return view('exit-interviews.edit', compact('exitInterview'));
    }

    /**
     * Update exit interview
     */
    public function update(Request $request, ExitInterview $exitInterview)
    {
        $validated = $request->validate([
            'interview_date' => 'required|date',
            'feedback' => 'nullable|string|max:2000',
            'suggestions' => 'nullable|string|max:2000',
            'would_rehire' => 'nullable|string|max:100',
            'overall_experience' => 'nullable|in:excellent,good,average,poor',
        ]);

        $oldValues = $exitInterview->only(['interview_date', 'feedback', 'suggestions', 'would_rehire', 'overall_experience']);
        $exitInterview->update($validated);

        \App\Models\AuditLog::logAction(
            'update',
            'ExitInterview',
            $exitInterview->id,
            null,
            $oldValues,
            $validated
        );

        return redirect()->route('resignations.show', $exitInterview->resignation)
            ->with('success', 'ແກ້ໄຂສາກສອບອອກສຳເລັດ');
    }

    /**
     * Delete exit interview
     */
    public function destroy(ExitInterview $exitInterview)
    {
        $resignation = $exitInterview->resignation;

        \App\Models\AuditLog::logAction(
            'delete',
            'ExitInterview',
            $exitInterview->id,
            "Exit Interview for Resignation ID: {$resignation->id}"
        );

        $exitInterview->delete();

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ສາກສອບອອກຖືກລຶບແລ້ວ');
    }
}
