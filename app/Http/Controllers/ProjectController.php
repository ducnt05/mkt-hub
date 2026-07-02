<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::query()
            ->with(['owner'])
            ->withCount('tasks')
            ->latest()
            ->get();

        return view('projects.index', [
            'projects' => $projects,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create', [
            'project' => new Project(),
            'projectTypes' => $this->projectTypes(),
            'statuses' => $this->projectStatuses(),
            'owners' => $this->owners(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'project_type' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:50'],
            'owner_id' => ['required', 'exists:users,id'],
            'deadline' => ['nullable', 'date'],
            'budget_plan' => ['required', 'numeric', 'min:0'],
            'actual_cost' => ['required', 'numeric', 'min:0'],
        ]);

        Project::create($data);

        return redirect()->route('projects.index')->with('status', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('projects.edit', [
            'project' => $project,
            'projectTypes' => $this->projectTypes(),
            'statuses' => $this->projectStatuses(),
            'owners' => $this->owners(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'project_type' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:50'],
            'owner_id' => ['required', 'exists:users,id'],
            'deadline' => ['nullable', 'date'],
            'budget_plan' => ['required', 'numeric', 'min:0'],
            'actual_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $project->update($data);

        return redirect()->route('projects.index')->with('status', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('status', 'Project deleted successfully.');
    }

    private function owners()
    {
        return User::query()->orderBy('full_name')->get(['id', 'full_name']);
    }

    private function projectTypes(): array
    {
        return [
            'workshop',
            'event',
            'exhibition',
            'webinar',
            'campaign',
            'other',
        ];
    }

    private function projectStatuses(): array
    {
        return [
            'planning',
            'active',
            'on-hold',
            'done',
            'cancelled',
        ];
    }
}
