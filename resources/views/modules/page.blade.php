<x-app-layout>
    <x-slot name="header">{{ $title }}</x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 lg:col-span-2">
            <p class="text-xs uppercase tracking-[0.24em] text-cyan-300">Module shell</p>
            <h2 class="mt-3 text-3xl font-semibold text-white">{{ $headline }}</h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">{{ $description }}</p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach ($highlights as $highlight)
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4 text-sm text-slate-200">
                        {{ $highlight }}
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Roadmap</p>
            <div class="mt-4 space-y-3 text-sm text-slate-300">
                <div>1. Hoàn thiện CRUD và danh sách tổng quan</div>
                <div>2. Gắn bộ lọc thời gian / trạng thái / người phụ trách</div>
                <div>3. Thêm import/export và sync logic</div>
            </div>
        </div>
    </div>
</x-app-layout>