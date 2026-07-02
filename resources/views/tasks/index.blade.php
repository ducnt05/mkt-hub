<x-app-layout>
    <x-slot name="header">Tasks</x-slot>

    <div class="flex flex-col gap-6">
        @if (session('status'))
            <div class="rounded-2xl border border-cyan-400/30 bg-cyan-400/10 px-4 py-3 text-sm text-cyan-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.24em] text-cyan-300">Phase 1</p>
                <h2 class="text-3xl font-semibold text-white">Task Overview</h2>
                <p class="mt-2 text-sm text-slate-400">Danh sách task đầu tiên để nối sang report tuần và Kanban sau này.</p>
            </div>
            @if (Auth::user()->isAdmin() || Auth::user()->isEditor())
                <a href="{{ route('tasks.create') }}" class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">+ New Task</a>
            @endif
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Tasks</div>
                <div class="mt-2 text-3xl font-semibold text-white">{{ $tasks->count() }}</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Done</div>
                <div class="mt-2 text-3xl font-semibold text-white">{{ $tasks->where('status', 'done')->count() }}</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Backlog</div>
                <div class="mt-2 text-3xl font-semibold text-white">{{ $tasks->where('status', 'backlog')->count() }}</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Unassigned</div>
                <div class="mt-2 text-3xl font-semibold text-white">{{ $tasks->whereNull('assignee_id')->count() }}</div>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70">
            <table class="min-w-full divide-y divide-white/10 text-sm text-slate-200">
                <thead class="bg-white/5 text-left text-xs uppercase tracking-[0.2em] text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Task</th>
                        <th class="px-6 py-4">Project</th>
                        <th class="px-6 py-4">Assignee</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Priority</th>
                        <th class="px-6 py-4">Due date</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($tasks as $task)
                        <tr class="hover:bg-white/5">
                            <td class="px-6 py-4 font-medium text-white">{{ $task->task_name }}</td>
                            <td class="px-6 py-4">{{ $task->project?->name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $task->assignee?->full_name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $task->status }}</td>
                            <td class="px-6 py-4">{{ $task->priority }}</td>
                            <td class="px-6 py-4">{{ optional($task->due_date)->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                @if (Auth::user()->isAdmin() || Auth::user()->isEditor())
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('tasks.edit', $task) }}" class="rounded-lg border border-white/10 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-white/5">Edit</a>
                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-red-400/20 px-3 py-2 text-xs font-semibold text-red-300 hover:bg-red-400/10">Delete</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500">View only</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">No tasks yet. Create the first task to start the workflow.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>