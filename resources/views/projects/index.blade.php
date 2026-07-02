<x-app-layout>
    <x-slot name="header">Projects & Tasks</x-slot>

    <div class="flex flex-col gap-6">
        @if (session('status'))
            <div class="rounded-2xl border border-cyan-400/30 bg-cyan-400/10 px-4 py-3 text-sm text-cyan-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.24em] text-cyan-300">Phase 1</p>
                <h2 class="text-3xl font-semibold text-white">Project Overview</h2>
                <p class="mt-2 text-sm text-slate-400">Danh sách project đầu tiên để chuẩn bị cho task, KPI và report tuần.</p>
            </div>
            @if (Auth::user()->isAdmin() || Auth::user()->isEditor())
                <a href="{{ route('projects.create') }}" class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">+ New Project</a>
            @endif
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Projects</div>
                <div class="mt-2 text-3xl font-semibold text-white">{{ $projects->count() }}</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Tasks linked</div>
                <div class="mt-2 text-3xl font-semibold text-white">{{ $projects->sum('tasks_count') }}</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Active owners</div>
                <div class="mt-2 text-3xl font-semibold text-white">{{ $projects->pluck('owner_id')->filter()->unique()->count() }}</div>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70">
            <table class="min-w-full divide-y divide-white/10 text-sm text-slate-200">
                <thead class="bg-white/5 text-left text-xs uppercase tracking-[0.2em] text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Project</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Owner</th>
                        <th class="px-6 py-4">Deadline</th>
                        <th class="px-6 py-4">Tasks</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($projects as $project)
                        <tr class="hover:bg-white/5">
                            <td class="px-6 py-4 font-medium text-white">{{ $project->name }}</td>
                            <td class="px-6 py-4">{{ $project->project_type }}</td>
                            <td class="px-6 py-4">{{ $project->status }}</td>
                            <td class="px-6 py-4">{{ $project->owner?->full_name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ optional($project->deadline)->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $project->tasks_count }}</td>
                            <td class="px-6 py-4 text-right">
                                @if (Auth::user()->isAdmin() || Auth::user()->isEditor())
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('projects.edit', $project) }}" class="rounded-lg border border-white/10 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-white/5">Edit</a>
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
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
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">No projects yet. Create the first project to start the workflow.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>