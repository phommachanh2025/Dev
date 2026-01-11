<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectComment;
use Illuminate\Http\Request;

class ProjectCommentController extends Controller
{
    /**
     * Store a new comment
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:5000',
            'parent_id' => 'nullable|exists:project_comments,id',
        ]);

        $comment = $project->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $validated['comment'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        // Load user relationship for response
        $comment->load('user');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'comment' => $comment,
                'message' => t('Comment added successfully'),
            ]);
        }

        return back()->with('success', t('Comment added successfully'));
    }

    /**
     * Update a comment
     */
    public function update(Request $request, Project $project, ProjectComment $comment)
    {
        // Check if user owns the comment
        if ($comment->user_id !== auth()->id() && !auth()->user()->hasRole(['admin', 'hr_manager'])) {
            abort(403, t('You are not authorized to edit this comment'));
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:5000',
        ]);

        $comment->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'comment' => $comment,
                'message' => t('Comment updated successfully'),
            ]);
        }

        return back()->with('success', t('Comment updated successfully'));
    }

    /**
     * Delete a comment
     */
    public function destroy(Request $request, Project $project, ProjectComment $comment)
    {
        // Check if user owns the comment or is admin
        if ($comment->user_id !== auth()->id() && !auth()->user()->hasRole(['admin', 'hr_manager'])) {
            abort(403, t('You are not authorized to delete this comment'));
        }

        $comment->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => t('Comment deleted successfully'),
            ]);
        }

        return back()->with('success', t('Comment deleted successfully'));
    }

    /**
     * Get comments for a project
     */
    public function index(Project $project)
    {
        $comments = $project->comments()
            ->with(['user', 'replies.user'])
            ->whereNull('parent_id')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'comments' => $comments,
        ]);
    }
}
