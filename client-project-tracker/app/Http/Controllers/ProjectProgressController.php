<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectProgress;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectProgressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ProjectProgress::query()->with(['project','user']);
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }
        if ($projectId = $request->query('project_id')) {
            $query->where('project_id', $projectId);
        }
        return $query->latest()->paginate(15);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'note' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['pending','in_progress','completed','on_hold'])],
        ]);

        // Employees can only add progress for assigned projects
        $project = Project::findOrFail($validated['project_id']);
        if (! $request->user()->isAdmin() && $project->assigned_to !== $request->user()->id) {
            abort(403, 'Forbidden');
        }

        $progress = ProjectProgress::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'note' => $validated['note'],
            'status' => $validated['status'] ?? null,
        ]);

        if (isset($validated['status'])) {
            $project->update(['status' => $validated['status']]);
        }

        return response()->json($progress->load(['project','user']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ProjectProgress $projectProgress)
    {
        if (! request()->user()->isAdmin() && $projectProgress->user_id !== request()->user()->id) {
            abort(403, 'Forbidden');
        }
        return $projectProgress->load(['project','user']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProjectProgress $projectProgress)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProjectProgress $projectProgress)
    {
        if (! $request->user()->isAdmin() && $projectProgress->user_id !== $request->user()->id) {
            abort(403, 'Forbidden');
        }
        $validated = $request->validate([
            'note' => ['sometimes', 'string'],
            'status' => ['nullable', Rule::in(['pending','in_progress','completed','on_hold'])],
        ]);
        $projectProgress->update($validated);
        return $projectProgress->load(['project','user']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProjectProgress $projectProgress)
    {
        if (! request()->user()->isAdmin()) {
            abort(403, 'Forbidden');
        }
        $projectProgress->delete();
        return response()->noContent();
    }
}
