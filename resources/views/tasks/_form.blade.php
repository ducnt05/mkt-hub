@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-slate-200" for="task_name">Task name</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="task_name" name="task_name" type="text" value="{{ old('task_name', $task?->task_name ?? '') }}" required>
        @error('task_name') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="project_id">Project</label>
        <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="project_id" name="project_id" required>
            <option value="">Select project</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected((string) old('project_id', $task?->project_id ?? '') === (string) $project->id)>{{ $project->name }}</option>
            @endforeach
        </select>
        @error('project_id') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="assignee_id">Assignee</label>
        <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="assignee_id" name="assignee_id">
            <option value="">Select assignee</option>
            @foreach ($assignees as $assignee)
                <option value="{{ $assignee->id }}" @selected((string) old('assignee_id', $task?->assignee_id ?? '') === (string) $assignee->id)>{{ $assignee->full_name }}</option>
            @endforeach
        </select>
        @error('assignee_id') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="status">Status</label>
        <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="status" name="status" required>
            <option value="">Select status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $task?->status ?? '') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="priority">Priority</label>
        <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="priority" name="priority" required>
            <option value="">Select priority</option>
            @foreach ($priorities as $priority)
                <option value="{{ $priority }}" @selected(old('priority', $task?->priority ?? '') === $priority)>{{ ucfirst($priority) }}</option>
            @endforeach
        </select>
        @error('priority') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="start_date">Start date</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="start_date" name="start_date" type="date" value="{{ old('start_date', $task?->start_date?->format('Y-m-d') ?? '') }}">
        @error('start_date') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="due_date">Due date</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="due_date" name="due_date" type="date" value="{{ old('due_date', $task?->due_date?->format('Y-m-d') ?? '') }}">
        @error('due_date') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="completed_date">Completed date</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="completed_date" name="completed_date" type="date" value="{{ old('completed_date', $task?->completed_date?->format('Y-m-d') ?? '') }}">
        @error('completed_date') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-200" for="description">Description</label>
        <textarea class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="description" name="description" rows="4">{{ old('description', $task?->description ?? '') }}</textarea>
        @error('description') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-200" for="support_bod">Needed support BOD</label>
        <textarea class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="support_bod" name="support_bod" rows="3">{{ old('support_bod', $task?->support_bod ?? '') }}</textarea>
        @error('support_bod') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-200" for="remark">Remark</label>
        <textarea class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="remark" name="remark" rows="3">{{ old('remark', $task?->remark ?? '') }}</textarea>
        @error('remark') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300" type="submit">Save</button>
    <a href="{{ route('tasks.index') }}" class="rounded-xl border border-white/10 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/5">Cancel</a>
</div>