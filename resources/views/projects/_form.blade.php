@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-slate-200" for="name">Project name</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="name" name="name" type="text" value="{{ old('name', $project?->name ?? '') }}" required>
        @error('name') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="project_type">Project type</label>
        <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="project_type" name="project_type" required>
            <option value="">Select type</option>
            @foreach ($projectTypes as $type)
                <option value="{{ $type }}" @selected(old('project_type', $project?->project_type ?? '') === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
        @error('project_type') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="status">Status</label>
        <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="status" name="status" required>
            <option value="">Select status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $project?->status ?? '') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="owner_id">Owner</label>
        <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="owner_id" name="owner_id" required>
            <option value="">Select owner</option>
            @foreach ($owners as $owner)
                <option value="{{ $owner->id }}" @selected((string) old('owner_id', $project?->owner_id ?? '') === (string) $owner->id)>{{ $owner->full_name }}</option>
            @endforeach
        </select>
        @error('owner_id') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="deadline">Deadline</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="deadline" name="deadline" type="date" value="{{ old('deadline', isset($project?->deadline) && $project?->deadline ? $project->deadline->format('Y-m-d') : '') }}">
        @error('deadline') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="budget_plan">Budget plan</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="budget_plan" name="budget_plan" type="number" min="0" step="0.01" value="{{ old('budget_plan', $project?->budget_plan ?? 0) }}" required>
        @error('budget_plan') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-200" for="actual_cost">Actual cost</label>
        <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white" id="actual_cost" name="actual_cost" type="number" min="0" step="0.01" value="{{ old('actual_cost', $project?->actual_cost ?? 0) }}" required>
        @error('actual_cost') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300" type="submit">Save</button>
    <a href="{{ route('projects.index') }}" class="rounded-xl border border-white/10 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/5">Cancel</a>
</div>