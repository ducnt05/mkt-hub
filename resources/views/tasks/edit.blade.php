<x-app-layout>
    <x-slot name="header">Edit Task</x-slot>

    <div class="max-w-5xl rounded-3xl border border-white/10 bg-slate-900/70 p-6">
        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')
            @include('tasks._form')
        </form>
    </div>
</x-app-layout>