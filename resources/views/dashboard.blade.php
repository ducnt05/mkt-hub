<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 lg:col-span-2">
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-300">Phase 1 base architecture</p>
            <h2 class="mt-3 text-3xl font-semibold text-white">MKT Hub workspace is live</h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                Đây là khung điều hướng ban đầu theo PRD: Dashboard, Projects & Tasks, Leads & KPIs, Expense Management và Data Management.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ([
                    ['Dashboard', 'Tổng quan KPI, cảnh báo, biểu đồ'],
                    ['Projects & Tasks', 'Project, task, kanban, weekly report'],
                    ['Leads & KPIs', 'Plan / actual, pipeline, won value'],
                    ['Expense Management', 'Budget, actual cost, CAC'],
                    ['Data Management', 'Import, export, members, dropdowns'],
                ] as [$title, $text])
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <div class="text-sm font-semibold text-white">{{ $title }}</div>
                        <div class="mt-2 text-sm text-slate-400">{{ $text }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-cyan-400/15 to-slate-900 p-6">
            <p class="text-xs uppercase tracking-[0.24em] text-cyan-200">Next step</p>
            <h3 class="mt-3 text-xl font-semibold text-white">Build CRUD màn hình đầu tiên</h3>
            <p class="mt-3 text-sm leading-6 text-slate-300">
                Bước tiếp theo hợp lý là tạo màn hình CRUD cho Projects hoặc Leads & KPIs để bắt đầu nhập dữ liệu thật.
            </p>
        </div>
    </div>
</x-app-layout>
