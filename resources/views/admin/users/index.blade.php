<x-app-layout>
    <x-slot name="header">Admin Users</x-slot>

    <div class="flex flex-col gap-6">
        @if (session('status'))
            <div class="rounded-2xl border border-cyan-400/30 bg-cyan-400/10 px-4 py-3 text-sm text-cyan-200">
                {{ session('status') }}
            </div>
        @endif

        <div>
            <p class="text-sm uppercase tracking-[0.24em] text-cyan-300">Administration</p>
            <h2 class="text-3xl font-semibold text-white">User Management</h2>
            <p class="mt-2 text-sm text-slate-400">Kiểm tra và sửa thông tin user theo role admin / editor / viewer.</p>
        </div>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70">
            <table class="min-w-full divide-y divide-white/10 text-sm text-slate-200">
                <thead class="bg-white/5 text-left text-xs uppercase tracking-[0.2em] text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Last login</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($users as $user)
                        <tr class="hover:bg-white/5">
                            <td class="px-6 py-4 font-medium text-white">{{ $user->full_name }}</td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4">{{ $user->role?->name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-6 py-4">{{ $user->last_login_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg border border-white/10 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-white/5">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>