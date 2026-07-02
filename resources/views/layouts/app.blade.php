<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-slate-950 text-slate-100">
            <div class="flex min-h-screen flex-col lg:flex-row">
                <aside class="hidden lg:flex w-72 flex-col border-r border-white/10 bg-slate-950/95 px-6 py-6">
                    <div class="flex items-center gap-3 pb-8">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-cyan-400 text-slate-950 font-black">
                            MH
                        </div>
                        <div>
                            <div class="text-lg font-semibold tracking-wide">MKT Hub</div>
                            <div class="text-xs uppercase tracking-[0.25em] text-slate-400">Phase 1 Shell</div>
                        </div>
                    </div>

                    <nav class="space-y-2 text-sm font-medium">
                        <a href="{{ route('dashboard') }}" class="flex items-center rounded-xl px-4 py-3 transition {{ request()->routeIs('dashboard') ? 'bg-cyan-400 text-slate-950' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Dashboard</a>
                        <a href="{{ route('projects.index') }}" class="flex items-center rounded-xl px-4 py-3 transition {{ request()->routeIs('projects.*') ? 'bg-cyan-400 text-slate-950' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Projects & Tasks</a>
                        <a href="{{ route('leads-kpis.index') }}" class="flex items-center rounded-xl px-4 py-3 transition {{ request()->routeIs('leads-kpis.*') || request()->routeIs('kpi-plans.*') ? 'bg-cyan-400 text-slate-950' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Leads & KPIs</a>
                        <a href="{{ route('expenses.index') }}" class="flex items-center rounded-xl px-4 py-3 transition {{ request()->routeIs('expenses.*') ? 'bg-cyan-400 text-slate-950' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Expense Management</a>
                        <a href="{{ route('data-management.index') }}" class="flex items-center rounded-xl px-4 py-3 transition {{ request()->routeIs('data-management.*') || request()->routeIs('customers.*') ? 'bg-cyan-400 text-slate-950' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Data Management</a>
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.users.index') }}" class="flex items-center rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.users.*') ? 'bg-cyan-400 text-slate-950' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Admin Users</a>
                        @endif
                    </nav>

                    <div class="mt-auto rounded-2xl border border-white/10 bg-white/5 p-4 text-sm text-slate-300">
                        <div class="text-xs uppercase tracking-[0.2em] text-slate-500">Current user</div>
                        <div class="mt-2 font-semibold text-white">{{ Auth::user()->full_name }}</div>
                        <div class="text-xs text-slate-400">{{ Auth::user()->email }}</div>
                    </div>
                </aside>

                <div class="flex min-h-screen flex-1 flex-col">
                    <header class="border-b border-white/10 bg-slate-950/80 backdrop-blur">
                        <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                            <div>
                                <p class="text-xs uppercase tracking-[0.28em] text-slate-400">MKT Hub</p>
                                <h1 class="text-lg font-semibold text-white">{{ $header ?? 'Workspace' }}</h1>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="hidden rounded-full border border-cyan-400/40 bg-cyan-400/10 px-3 py-1 text-xs font-medium text-cyan-200 sm:inline-flex">
                                    MySQL connected
                                </span>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10">Log out</button>
                                </form>
                            </div>
                        </div>
                    </header>

                    <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
