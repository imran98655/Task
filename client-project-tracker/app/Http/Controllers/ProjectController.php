<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Project::query()->with(['client', 'assignee']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($deadline = $request->query('deadline_before')) {
            $query->whereDate('deadline', '<=', $deadline);
        }
        if ($deadlineAfter = $request->query('deadline_after')) {
            $query->whereDate('deadline', '>=', $deadlineAfter);
        }

        // Employees only see projects assigned to them
        if (! $request->user()->isAdmin()) {
            $query->where('assigned_to', $request->user()->id);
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
        Gate::authorize('admin-only');

        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['pending','in_progress','completed','on_hold'])],
            'deadline' => ['nullable', 'date'],
        ]);

        $project = Project::create($validated);
        return response()->json($project->load(['client', 'assignee']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load(['client', 'assignee', 'progressEntries.user']);
        if (! request()->user()->isAdmin() && $project->assigned_to !== request()->user()->id) {
            abort(403, 'Forbidden');
        }
        return $project;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        // Admins can edit any project. Employees can only update status/notes via progress controller.
        Gate::authorize('admin-only');

        $validated = $request->validate([
            'client_id' => ['sometimes', 'exists:clients,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', Rule::in(['pending','in_progress','completed','on_hold'])],
            'deadline' => ['nullable', 'date'],
        ]);

        $project->update($validated);
        return $project->load(['client','assignee']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        Gate::authorize('admin-only');
        $project->delete();
        return response()->noContent();
    }
}
