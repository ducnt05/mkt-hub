<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::query()
            ->with(['project', 'assignee'])
            ->latest()
            ->get();

        return view('tasks.index', [
            'tasks' => $tasks,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create', [
            'task' => new Task(),
            'projects' => $this->projects(),
            'assignees' => $this->assignees(),
            'statuses' => $this->statuses(),
            'priorities' => $this->priorities(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'task_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'string', 'max:50'],
            'priority' => ['required', 'string', 'max:30'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'completed_date' => ['nullable', 'date'],
            'support_bod' => ['nullable', 'string'],
            'remark' => ['nullable', 'string'],
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('status', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', [
            'task' => $task,
            'projects' => $this->projects(),
            'assignees' => $this->assignees(),
            'statuses' => $this->statuses(),
            'priorities' => $this->priorities(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'task_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'string', 'max:50'],
            'priority' => ['required', 'string', 'max:30'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'completed_date' => ['nullable', 'date'],
            'support_bod' => ['nullable', 'string'],
            'remark' => ['nullable', 'string'],
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('status', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Task deleted successfully.');
    }

    private function projects()
    {
        return Project::query()->orderBy('name')->get(['id', 'name']);
    }

    private function assignees()
    {
        return User::query()->orderBy('full_name')->get(['id', 'full_name']);
    }

    private function statuses(): array
    {
        return [
            'planning',
            'processing',
            'done',
            'pending',
            'cancel',
            'backlog',
        ];
    }

    private function priorities(): array
    {
        return [
            'low',
            'medium',
            'high',
        ];
    }
}
