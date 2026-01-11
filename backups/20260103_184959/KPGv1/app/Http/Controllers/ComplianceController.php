<?php

namespace App\Http\Controllers;

use App\Models\ComplianceChecklist;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ComplianceController extends Controller
{
    public function index()
    {
        $completionRate = ComplianceChecklist::where('status', 'completed')
            ->count() / max(ComplianceChecklist::count(), 1) * 100;
        
        $checklists = ComplianceChecklist::with('employee')->paginate(15);
        return view('compliance.index', compact('checklists', 'completionRate'));
    }

    public function checklists()
    {
        $checklists = ComplianceChecklist::with('employee')
            ->orderBy('due_date')
            ->paginate(15);
        
        return view('compliance.checklists', compact('checklists'));
    }

    public function updateChecklist(Request $request, ComplianceChecklist $checklist)
    {
        $validated = $request->validate([
            'items' => 'required|array',
        ]);

        $checklist->update(['items' => $validated['items']]);
        $checklist->updateCompletion();
        
        return redirect()->route('compliance.checklists')
            ->with('success', 'Checklist updated successfully');
    }

    public function auditLogs()
    {
        $logs = AuditLog::with('user')
            ->latest()
            ->paginate(50);
        
        return view('compliance.audit-logs', compact('logs'));
    }
}
