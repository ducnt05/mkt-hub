<x-app-layout>
    <x-slot name="header">Create Project</x-slot>

    <div class="max-w-4xl rounded-3xl border border-white/10 bg-slate-900/70 p-6">
        <form method="POST" action="{{ route('projects.store') }}">
            @include('projects._form')
        </form>
    </div>
</x-app-layout>