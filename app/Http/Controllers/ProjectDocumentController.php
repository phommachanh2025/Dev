<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectDocumentController extends Controller
{
    /**
     * Display documents for a project
     */
    public function index(Project $project)
    {
        $documents = $project->documents()
            ->where('is_latest', true)
            ->with('uploadedBy')
            ->latest()
            ->paginate(20);

        $stats = [
            'total_documents' => $project->documents()->where('is_latest', true)->count(),
            'total_size' => $project->documents()->where('is_latest', true)->sum('file_size'),
        ];

        return view('projects.documents.index', compact('project', 'documents', 'stats'));
    }

    /**
     * Store a new document
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'document_type' => 'required|in:contract,proposal,report,specification,design,other',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|max:51200', // 50MB max
            'is_public' => 'boolean',
            'tags' => 'nullable|array',
        ]);

        // Upload file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('project-documents/' . $project->id, $fileName, 'public');

            // Mark previous versions as not latest
            ProjectDocument::where('project_id', $project->id)
                ->where('title', $validated['title'])
                ->update(['is_latest' => false]);

            // Create document record
            ProjectDocument::create([
                'project_id' => $project->id,
                'uploaded_by' => auth()->user()->employee->id ?? null,
                'document_type' => $validated['document_type'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'file_name' => $fileName,
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientMimeType(),
                'version' => $this->getNextVersion($project, $validated['title']),
                'is_latest' => true,
                'is_public' => $request->has('is_public'),
                'tags' => $validated['tags'] ?? null,
            ]);

            return back()->with('success', 'ອັບໂຫລດເອກະສານສຳເລັດ!');
        }

        return back()->with('error', 'ບໍ່ສາມາດອັບໂຫລດເອກະສານໄດ້!');
    }

    /**
     * Get next version number for a document
     */
    private function getNextVersion(Project $project, string $title): int
    {
        $latestVersion = ProjectDocument::where('project_id', $project->id)
            ->where('title', $title)
            ->max('version');

        return ($latestVersion ?? 0) + 1;
    }

    /**
     * Download document
     */
    public function download(Project $project, ProjectDocument $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'ບໍ່ພົບເອກະສານ!');
        }

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    /**
     * Delete document
     */
    public function destroy(Project $project, ProjectDocument $document)
    {
        // Delete file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'ລຶບເອກະສານສຳເລັດ!');
    }

    /**
     * View document versions
     */
    public function versions(Project $project, $title)
    {
        $documents = ProjectDocument::where('project_id', $project->id)
            ->where('title', $title)
            ->orderBy('version', 'desc')
            ->get();

        return view('projects.documents.versions', compact('project', 'documents', 'title'));
    }
}
