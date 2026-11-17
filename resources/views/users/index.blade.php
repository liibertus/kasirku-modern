@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('page_title', 'Data Pengguna')
@section('page_subtitle', 'Kelola akun Admin dan Kasir')

@section('content')
<div class="space-y-5">

    <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <form action="{{ route('users.index') }}" method="GET" class="flex flex-wrap items-end gap-3 flex-1">
            <div class="w-full sm:w-64">
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Pengguna</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau username..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs outline-none focus:border-amber-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Peran</label>
                <select name="role" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Peran</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ request('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Cari</button>
            <a href="{{ route('users.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Reset</a>
        </form>

        <button type="button" onclick="openCreateUserModal()"
                class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition">
            + Tambah Pengguna
        </button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-5">Nama Lengkap</th>
                        <th class="py-3.5 px-4">Username</th>
                        <th class="py-3.5 px-4 text-center">Peran</th>
                        <th class="py-3.5 px-4 text-center">Transaksi</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-5 font-semibold text-slate-900 text-xs">
                                {{ $user->nama_lengkap }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">{{ $user->username }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium capitalize {{ $user->role === 'admin' ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center text-xs text-slate-600">
                                {{ $user->orders_count }} transaksi
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right space-x-1 whitespace-nowrap">
                                <button type="button" onclick='openResetPasswordModal(@json($user))'
                                        class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                                    Ubah Password
                                </button>
                                <button type="button" onclick='openEditUserModal(@json($user))'
                                        class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-medium">
                                    Edit
                                </button>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('users.toggle-status', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">
                                            {{ $user->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500 text-sm">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200">
            {{ $users->links() }}
        </div>
    </div>
</div>
<div id="userModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 id="userModalTitle" class="text-base font-bold text-slate-900">Tambah Pengguna</h3>
            <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-slate-700 font-bold">&times;</button>
        </div>
        <form id="userForm" method="POST" action="{{ route('users.store') }}" class="space-y-3.5">
            @csrf
            <input type="hidden" id="userFormMethod" name="_method" value="POST">

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" id="usr_nama_lengkap" name="nama_lengkap" required placeholder="Nama lengkap"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Username</label>
                <input type="text" id="usr_username" name="username" required placeholder="Username login"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Peran</label>
                    <select id="usr_role" name="role" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                    <select id="usr_status" name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium bg-white">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label id="lblPassword" class="block text-xs font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" id="usr_password" name="password" placeholder="Min. 6 karakter"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Ulangi Password</label>
                    <input type="password" id="usr_password_confirmation" name="password_confirmation" placeholder="Konfirmasi password"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeUserModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
<div id="resetPasswordModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg border border-slate-200">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-bold text-slate-900">Ubah Password</h3>
            <button type="button" onclick="closeResetPasswordModal()" class="text-slate-400 hover:text-slate-700 font-bold">&times;</button>
        </div>
        <p id="resetPasswordUserLabel" class="text-xs font-semibold text-slate-700 mb-4"></p>
        <form id="resetPasswordForm" method="POST" class="space-y-3.5">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Password Baru</label>
                <input type="password" name="new_password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Ulangi Password Baru</label>
                <input type="password" name="new_password_confirmation" required minlength="6" placeholder="Konfirmasi password baru"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeResetPasswordModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">Simpan Password</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateUserModal() {
        document.getElementById('userModalTitle').textContent = 'Tambah Pengguna';
        document.getElementById('userForm').action = "{{ route('users.store') }}";
        document.getElementById('userFormMethod').value = 'POST';
        document.getElementById('usr_nama_lengkap').value = '';
        document.getElementById('usr_username').value = '';
        document.getElementById('usr_role').value = 'kasir';
        document.getElementById('usr_status').value = 'aktif';
        document.getElementById('usr_password').required = true;
        document.getElementById('lblPassword').textContent = 'Password';
        document.getElementById('userModal').classList.remove('hidden');
    }
    function openEditUserModal(user) {
        document.getElementById('userModalTitle').textContent = 'Edit Pengguna';
        document.getElementById('userForm').action = '/users/' + user.id;
        document.getElementById('userFormMethod').value = 'PUT';
        document.getElementById('usr_nama_lengkap').value = user.nama_lengkap;
        document.getElementById('usr_username').value = user.username;
        document.getElementById('usr_role').value = user.role;
        document.getElementById('usr_status').value = user.status;
        document.getElementById('usr_password').required = false;
        document.getElementById('lblPassword').textContent = 'Password Baru (Opsional)';
        document.getElementById('userModal').classList.remove('hidden');
    }
    function closeUserModal() {
        document.getElementById('userModal').classList.add('hidden');
    }
    function openResetPasswordModal(user) {
        document.getElementById('resetPasswordUserLabel').textContent = user.nama_lengkap + ' (' + user.username + ')';
        document.getElementById('resetPasswordForm').action = '/users/' + user.id + '/reset-password';
        document.getElementById('resetPasswordModal').classList.remove('hidden');
    }
    function closeResetPasswordModal() {
        document.getElementById('resetPasswordModal').classList.add('hidden');
    }
</script>
@endsection
