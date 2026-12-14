@extends('layouts.app')

@section('title', 'Manajemen Pengguna — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    <div class="kt" id="kt"
        data-base="{{ url('/admin/pengguna') }}"
        data-has-errors="{{ $errors->any() ? '1' : '0' }}"
        data-old-mode="{{ old('_mode', 'create') }}"
        data-old-id="{{ old('_id') }}">

        <style>
            .kt {
                --ink: #0f172a;
                --muted: #64748b;
                --line: #eef0f6;
                --brand: #4f46e5;
                --brand-soft: #eef2ff;
                --amber: #b45309;
                --amber-soft: #fff7e6;
                --danger: #dc2626;
                --danger-soft: #fef2f2;
                color: var(--ink);
            }

            .kt * {
                box-sizing: border-box;
            }

            .kt-head h1 {
                font-size: 1.45rem;
                font-weight: 700;
                margin: 0;
            }

            .kt-head p {
                margin: .2rem 0 0;
                color: var(--muted);
                font-size: .9rem;
            }

            .kt-card {
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            }

            .kt-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                padding: 1.5rem 1.75rem;
                margin: 1.5rem 0;
            }

            .kt-btn {
                display: inline-flex;
                align-items: center;
                gap: .5rem;
                border: 0;
                cursor: pointer;
                font: inherit;
                font-weight: 600;
                border-radius: 12px;
                padding: .75rem 1.25rem;
            }

            .kt-btn-primary {
                background: var(--brand);
                color: #fff;
                box-shadow: 0 8px 20px rgba(79, 70, 229, .3);
            }

            .kt-btn-ghost {
                background: #f1f5f9;
                color: var(--ink);
            }

            .kt-btn-danger {
                background: var(--danger);
                color: #fff;
            }

            .kt-bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                padding: 1.1rem 1.75rem;
                border-bottom: 1px solid var(--line);
            }

            .kt-badge {
                background: var(--brand-soft);
                color: var(--brand);
                font-weight: 600;
                font-size: .82rem;
                padding: .35rem .9rem;
                border-radius: 999px;
            }

            .kt-search {
                display: flex;
                gap: .5rem;
                flex: 1 1 260px;
                max-width: 360px;
            }

            .kt-input {
                width: 100%;
                font: inherit;
                padding: .65rem .9rem;
                border: 1px solid #dfe3ee;
                border-radius: 12px;
                background: #fff;
                color: var(--ink);
            }

            .kt-input:focus {
                outline: none;
                border-color: var(--brand);
            }

            .kt-input.is-invalid {
                border-color: var(--danger);
            }

            .kt-error {
                color: var(--danger);
                font-size: .84rem;
                margin: .4rem 0 0;
            }

            .kt-flash {
                margin: 0 0 1.25rem;
                padding: .9rem 1.1rem;
                border-radius: 14px;
                font-weight: 500;
            }

            .kt-flash.ok {
                background: #ecfdf5;
                color: #047857;
            }

            .kt-flash.err {
                background: var(--danger-soft);
                color: var(--danger);
            }

            .kt-table {
                width: 100%;
                border-collapse: collapse;
            }

            .kt-table th {
                text-align: left;
                font-size: .75rem;
                letter-spacing: .06em;
                text-transform: uppercase;
                color: var(--muted);
                padding: 1rem 1.75rem;
                background: #fafbff;
            }

            .kt-table td {
                padding: 1.1rem 1.75rem;
                border-top: 1px solid var(--line);
                vertical-align: middle;
            }

            .kt-id {
                color: var(--brand);
                font-weight: 700;
            }

            .kt-name {
                font-weight: 600;
            }

            .kt-actions {
                display: flex;
                gap: .4rem;
                justify-content: flex-end;
            }

            .kt-act {
                border: 0;
                cursor: pointer;
                font: inherit;
                font-weight: 600;
                font-size: .85rem;
                padding: .4rem .9rem;
                border-radius: 8px;
            }

            .kt-act.edit {
                background: var(--amber-soft);
                color: var(--amber);
            }

            .kt-act.del {
                background: var(--danger-soft);
                color: var(--danger);
            }

            .kt-empty {
                padding: 3rem;
                text-align: center;
                color: var(--muted);
            }

            .kt-empty b {
                color: var(--ink);
            }

            .kt-pager {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                padding: 1rem 1.75rem;
                border-top: 1px solid var(--line);
                color: var(--muted);
                font-size: .9rem;
            }

            .kt-pager a,
            .kt-pager span.dis {
                padding: .45rem .9rem;
                border-radius: 10px;
                background: #f1f5f9;
                color: var(--ink);
                text-decoration: none;
                font-weight: 600;
            }

            .kt-pager span.dis {
                opacity: .45;
            }

            .kt-dialog {
                border: 0;
                border-radius: 22px;
                padding: 0;
                width: min(500px, calc(100% - 2rem));
                box-shadow: 0 30px 80px rgba(15, 23, 42, .35);
                background: #fff;
            }

            .kt-dialog::backdrop {
                background: rgba(15, 23, 42, .55);
                backdrop-filter: blur(3px);
            }

            .kt-dialog form {
                padding: 1.75rem;
            }

            .kt-label {
                display: block;
                font-weight: 600;
                font-size: .88rem;
                margin-bottom: .4rem;
                margin-top: .75rem;
            }

            .kt-foot {
                display: flex;
                justify-content: flex-end;
                gap: .6rem;
                margin-top: 1.5rem;
            }
        </style>

        <div class="kt-head">
            <h1>Manajemen Data Pengguna</h1>
            <p>Kelola akun user dan hak akses sistem.</p>
        </div>
        <div class="kt-card kt-top">
            <div>
                <h2>Daftar Pengguna</h2>
                <p>Total seluruh akun terdaftar.</p>
            </div>
            <button type="button" class="kt-btn kt-btn-primary" data-open="create">Tambah Pengguna Baru</button>
        </div>

        @if (session('success')) <div class="kt-flash ok">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="kt-flash err">{{ session('error') }}</div> @endif

        <div class="kt-card" style="overflow:hidden">
            <div class="kt-bar">
                <strong>TABEL PENGGUNA</strong>
                <form method="GET" class="kt-search">
                    <input type="search" name="q" value="{{ $q ?? '' }}" class="kt-input" placeholder="Cari nama / email...">
                    <button class="kt-btn kt-btn-ghost" type="submit">Cari</button>
                </form>
                <span class="kt-badge">Total: {{ isset($users) && method_exists($users, 'total') ? $users->total() : count($users ?? []) }} Pengguna</span>
            </div>

            @if (isset($users) && count($users))
            <table class="kt-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $usr)
                    <tr>
                        <td class="kt-id">{{ $loop->iteration }}</td>
                        <td class="kt-name">{{ $usr->nama_lengkap ?? $usr->name ?? '-' }}</td>
                        <td>{{ $usr->email }}</td>
                        <td>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ ($usr->status ?? 'active') == 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ ucfirst($usr->status ?? 'active') }}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="kt-actions">
                                <button type="button" class="kt-act edit" data-open="edit"
                                    data-id="{{ $usr->id }}" data-nama="{{ $usr->nama_lengkap ?? $usr->name ?? '' }}"
                                    data-email="{{ $usr->email }}" data-status="{{ $usr->status ?? 'active' }}">Edit</button>

                                <form action="{{ url('/admin/pengguna/' . $usr->id) }}" method="POST" data-confirm-delete="{{ $usr->nama_lengkap ?? $usr->name ?? $usr->email }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="kt-act del">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if (method_exists($users, 'hasPages') && $users->hasPages())
            <div class="kt-pager">
                <span>Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}</span>
                <div style="display:flex; gap:.5rem">
                    @if ($users->onFirstPage()) <span class="dis">Sebelumnya</span>
                    @else <a href="{{ $users->previousPageUrl() }}">Sebelumnya</a> @endif
                    @if ($users->hasMorePages()) <a href="{{ $users->nextPageUrl() }}">Berikutnya</a>
                    @else <span class="dis">Berikutnya</span> @endif
                </div>
            </div>
            @endif
            @else
            <div class="kt-empty"><b>{{ !empty($q) ? 'Pengguna tidak ditemukan' : 'Belum ada data pengguna' }}</b></div>
            @endif
        </div>

        {{-- Modal Tambah / Edit --}}
        <dialog class="kt-dialog" id="dlgForm">
            <form method="POST" id="formUser" action="{{ route('pengguna.store') }}" novalidate>
                @csrf
                <input type="hidden" name="_method" id="fMethod" value="{{ old('_mode') === 'edit' ? 'PUT' : 'POST' }}">
                <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'create') }}">
                <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
                <h3 id="fTitle" style="font-size:1.2rem; font-weight:700;">Tambah Pengguna Baru</h3>

                <label class="kt-label" for="fNama">Nama Lengkap</label>
                <input type="text" name="name" id="fNama" maxlength="255"
                    class="kt-input @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" placeholder="Nama lengkap">
                @error('name') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fEmail">Email</label>
                <input type="email" name="email" id="fEmail" maxlength="255"
                    class="kt-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="email@domain.com">
                @error('email') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fPassword">Password <small id="passInfo" style="color:gray;"></small></label>
                <input type="password" name="password" id="fPassword" autocomplete="new-password"
                    class="kt-input @error('password') is-invalid @enderror"
                    placeholder="Minimal 6 karakter">
                @error('password') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fStatus">Status</label>
                <select name="status" id="fStatus" class="kt-input @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <p class="kt-error">{{ $message }}</p> @enderror

                <div class="kt-foot">
                    <button type="button" class="kt-btn kt-btn-ghost" data-close>Batal</button>
                    <button type="submit" class="kt-btn kt-btn-primary" id="fSubmit">Simpan</button>
                </div>
            </form>
        </dialog>

        {{-- Modal Hapus --}}
        <dialog class="kt-dialog" id="dlgDelete">
            <form method="POST" id="formDelete">
                @csrf @method('DELETE')
                <h3 style="font-size:1.2rem; font-weight:700;">Hapus Pengguna?</h3>
                <p id="delText" style="margin:1rem 0; color:#64748b;"></p>
                <div class="kt-foot">
                    <button type="button" class="kt-btn kt-btn-ghost" data-close>Batal</button>
                    <button type="submit" class="kt-btn kt-btn-danger">Hapus</button>
                </div>
            </form>
        </dialog>
    </div>
</div>

<script>
    (function() {
        const root = document.getElementById('kt');
        if (!root) return;
        const base = root.dataset.base;
        const dlgForm = document.getElementById('dlgForm');
        const dlgDel = document.getElementById('dlgDelete');
        const form = document.getElementById('formUser');

        const f = {
            nama: document.getElementById('fNama'),
            email: document.getElementById('fEmail'),
            password: document.getElementById('fPassword'),
            status: document.getElementById('fStatus'),
        };

        function setMode(mode, id) {
            const edit = mode === 'edit';
            form.action = edit ? base + '/' + id : base;
            document.getElementById('fMethod').value = edit ? 'PUT' : 'POST';
            document.getElementById('fMode').value = mode;
            document.getElementById('fId').value = id || '';
            document.getElementById('fTitle').textContent = edit ? 'Edit Pengguna' : 'Tambah Pengguna Baru';
            document.getElementById('fSubmit').textContent = edit ? 'Simpan perubahan' : 'Simpan';
            document.getElementById('passInfo').textContent = edit ? '(Kosongkan jika tidak ingin mengubah password)' : '';
        }

        function openForm(mode, d) {
            d = d || {};
            setMode(mode, d.id);
            f.nama.value = d.nama || '';
            f.email.value = d.email || '';
            f.password.value = '';
            f.status.value = d.status || 'active';

            Object.values(f).forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.kt-error').forEach(e => e.remove());
            dlgForm.showModal();
            f.nama.focus();
        }

        document.addEventListener('click', e => {
            const b = e.target.closest('[data-open], [data-close]');
            if (!b) return;
            if (b.hasAttribute('data-close')) return b.closest('dialog').close();

            const d = b.dataset;
            if (d.open === 'create') openForm('create');
            if (d.open === 'edit') openForm('edit', d);
            if (d.open === 'delete') {
                document.getElementById('formDelete').action = base + '/' + d.id;
                document.getElementById('delText').textContent = 'Pengguna "' + d.nama + '" akan dihapus permanen.';
                dlgDel.showModal();
            }
        });
        [dlgForm, dlgDel].forEach(d => d.addEventListener('click', e => {
            if (e.target === d) d.close();
        }));

        // Validasi dari controller gagal: buka lagi form dengan isian & pesan error
        if (root.dataset.hasErrors === '1') {
            setMode(root.dataset.oldMode, root.dataset.oldId);
            dlgForm.showModal();
        }
    })();
</script>
@endsection