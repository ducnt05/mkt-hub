<x-app-layout>
    <x-slot name="header">Edit User</x-slot>

    <div class="max-w-4xl rounded-3xl border border-white/10 bg-slate-900/70 p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-200" for="full_name">Full name</label>
                    <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white" id="full_name" name="full_name" type="text" value="{{ old('full_name', $user->full_name) }}" required>
                    @error('full_name') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200" for="email">Email</label>
                    <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200" for="role_id">Role</label>
                    <select class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white" id="role_id" name="role_id" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id) === (string) $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-end">
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200">
                        <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-600 bg-slate-950 text-cyan-400" @checked(old('is_active', $user->is_active))>
                        Active account
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200" for="password">New password</label>
                    <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white" id="password" name="password" type="password" placeholder="Leave blank to keep current password">
                    @error('password') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200" for="password_confirmation">Confirm password</label>
                    <input class="mt-2 w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white" id="password_confirmation" name="password_confirmation" type="password">
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300" type="submit">Save</button>
                <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-white/10 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/5">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>