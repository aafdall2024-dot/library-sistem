@extends('layouts.app')

@section('title', 'Data Petugas — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    <div class="kt" id="kt"
        data-base="{{ url('/admin/petugas') }}"
        data-has-errors="{{ $errors->any() ? '1' : '0' }}"
        data-old-mode="{{ old('_mode', 'create') }}"
        data-old-id="{{ old('_id') }}">

        <style>
            .kt {
                --ink: #0f172a;
                --muted: #64748b;
                --line: #e8ecf4;
                --brand: #0a2a63;
                --brand-hover: #071d46;
                --brand-soft: #e8eefb;
                --amber: #b45309;
                --amber-soft: #fff7e6;
                --danger: #dc2626;
                --danger-soft: #fef2f2;
                --ok: #047857;
                --ok-soft: #ecfdf5;
                color: var(--ink);
            }

            .kt * { box-sizing: border-box; }

            .kt-head h1 { font-size: 1.6rem; font-weight: 700; margin: 0; letter-spacing: -.01em; }
            .kt-head p { margin: .25rem 0 0; color: var(--muted); font-size: .92rem; }

            .kt-card {
                background: #fff;
                border-radius: 20px;
                box-shadow: 0 0 0 1px rgba(15, 23, 42, .05), 0 1px 3px rgba(15, 23, 42, .06), 0 10px 24px -14px rgba(15, 23, 42, .14);
            }

            .kt-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1.25rem;
                flex-wrap: wrap;
                padding: 1.5rem 1.75rem;
                margin: 1.5rem 0;
            }
            .kt-top h2 { margin: 0; font-size: 1.1rem; font-weight: 700; }

            .kt-stats { display: flex; gap: .5rem; flex-wrap: wrap; margin-top: .6rem; }
            .kt-chip {
                font-size: .8rem;
                font-weight: 600;
                padding: .3rem .8rem;
                border-radius: 999px;
                background: #f1f5f9;
                color: #475569;
            }
            .kt-chip.ok { background: var(--ok-soft); color: var(--ok); }
            .kt-chip.off { background: var(--danger-soft); color: var(--danger); }

            .kt-btn {
                display: inline-flex;
                align-items: center;
                gap: .5rem;
                border: 0;
                cursor: pointer;
                font: inherit;
                font-weight: 600;
                border-radius: 12px;
                padding: .7rem 1.2rem;
                transition: background .15s, transform .15s, box-shadow .15s;
            }
            .kt-btn:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }
            .kt-btn-primary { background: var(--brand); color: #fff; box-shadow: 0 8px 20px rgba(10, 42, 99, .28); }
            .kt-btn-primary:hover { background: var(--brand-hover); transform: translateY(-1px); }
            .kt-btn-ghost { background: #f1f5f9; color: var(--ink); }
            .kt-btn-ghost:hover { background: #e2e8f0; }
            .kt-btn-danger { background: var(--danger); color: #fff; }
            .kt-btn-danger:hover { background: #b91c1c; }

            .kt-bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                padding: 1.1rem 1.75rem;
                border-bottom: 1px solid var(--line);
            }
            .kt-bar strong { font-size: .8rem; letter-spacing: .06em; color: var(--muted); }

            .kt-badge {
                background: var(--brand-soft);
                color: var(--brand);
                font-weight: 600;
                font-size: .82rem;
                padding: .35rem .9rem;
                border-radius: 999px;
            }

            .kt-search { display: flex; gap: .5rem; flex: 1 1 260px; max-width: 380px; }

            .kt-input {
                width: 100%;
                font: inherit;
                padding: .65rem .9rem;
                border: 1px solid #dfe3ee;
                border-radius: 12px;
                background: #fff;
                color: var(--ink);
                transition: border-color .15s, box-shadow .15s;
            }
            .kt-input:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(10, 42, 99, .12); }
            .kt-input.is-invalid { border-color: var(--danger); }

            .kt-error { color: var(--danger); font-size: .84rem; margin: .4rem 0 0; }

            .kt-flash { margin: 0 0 1.25rem; padding: .9rem 1.1rem; border-radius: 14px; font-weight: 500; }
            .kt-flash.ok { background: var(--ok-soft); color: var(--ok); }
            .kt-flash.err { background: var(--danger-soft); color: var(--danger); }

            .kt-scroll { overflow-x: auto; }
            .kt-table { width: 100%; border-collapse: collapse; min-width: 640px; }
            .kt-table th {
                text-align: left;
                font-size: .72rem;
                letter-spacing: .06em;
                text-transform: uppercase;
                color: var(--muted);
                padding: .9rem 1.75rem;
                background: #f8fafc;
            }
            .kt-table th.r { text-align: right; }
            .kt-table td { padding: 1rem 1.75rem; border-top: 1px solid var(--line); vertical-align: middle; }
            .kt-table tbody tr { transition: background .12s; }
            .kt-table tbody tr:hover { background: #f8fafc; }

            .kt-no { color: var(--muted); font-weight: 600; font-variant-numeric: tabular-nums; width: 1%; }

            .kt-person { display: flex; align-items: center; gap: .8rem; }
            .kt-avatar {
                width: 38px; height: 38px; flex-shrink: 0;
                display: grid; place-items: center;
                border-radius: 50%;
                background: linear-gradient(135deg, #3b82f6, var(--brand));
                color: #fff; font-weight: 700; font-size: .9rem;
            }
            .kt-name { font-weight: 600; }

            .kt-status {
                display: inline-flex; align-items: center; gap: .4rem;
                padding: .25rem .7rem; border-radius: 999px;
                font-size: .78rem; font-weight: 600;
            }
            .kt-status::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
            .kt-status.active { background: var(--ok-soft); color: var(--ok); }
            .kt-status.inactive { background: var(--danger-soft); color: var(--danger); }

            .kt-actions { display: flex; gap: .4rem; justify-content: flex-end; }
            .kt-act {
                border: 0; cursor: pointer; font: inherit; font-weight: 600; font-size: .85rem;
                padding: .4rem .9rem; border-radius: 8px; transition: filter .15s;
            }
            .kt-act:hover { filter: brightness(.95); }
            .kt-act:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }
            .kt-act.edit { background: var(--amber-soft); color: var(--amber); }
            .kt-act.del { background: var(--danger-soft); color: var(--danger); }

            .kt-empty { padding: 3.5rem 1.5rem; text-align: center; color: var(--muted); }
            .kt-empty b { display: block; color: var(--ink); font-size: 1rem; }
            .kt-empty span { display: block; margin-top: .3rem; font-size: .88rem; }

            .kt-pager {
                display: flex; align-items: center; justify-content: space-between; gap: 1rem;
                padding: 1rem 1.75rem; border-top: 1px solid var(--line);
                color: var(--muted); font-size: .9rem;
            }
            .kt-pager a, .kt-pager span.dis {
                padding: .45rem .9rem; border-radius: 10px; background: #f1f5f9;
                color: var(--ink); text-decoration: none; font-weight: 600;
            }
            .kt-pager a:hover { background: #e2e8f0; }
            .kt-pager span.dis { opacity: .45; }

            .kt-dialog {
                border: 0; border-radius: 22px; padding: 0;
                width: min(500px, calc(100% - 2rem));
                margin: auto;
                box-shadow: 0 30px 80px rgba(15, 23, 42, .35);
                background: #fff; color: var(--ink);
            }
            .kt-dialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(3px); }
            .kt-dialog form { padding: 1.75rem; }
            .kt-dialog h3 { margin: 0; font-size: 1.2rem; font-weight: 700; }

            .kt-label { display: block; font-weight: 600; font-size: .88rem; margin-bottom: .4rem; margin-top: .9rem; }
            .kt-foot { display: flex; justify-content: flex-end; gap: .6rem; margin-top: 1.5rem; }
        </style>

        <div class="kt-head">
            <h1>Manajemen Data Petugas</h1>
            <p>Kelola akun petugas perpustakaan dan status aksesnya.</p>
        </div>

        <div class="kt-card kt-top">
            <div>
                <h2>Daftar Petugas</h2>
                <div class="kt-stats">
                    <span class="kt-chip">{{ number_format($totalPetugas ?? 0) }} total</span>
                    <span class="kt-chip ok">{{ number_format($totalAktif ?? 0) }} aktif</span>
                    <span class="kt-chip off">{{ number_format($totalNonaktif ?? 0) }} nonaktif</span>
                </div>
            </div>
            <button type="button" class="kt-btn kt-btn-primary" data-open="create">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Petugas
            </button>
        </div>

        @if (session('success')) <div class="kt-flash ok" role="status">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="kt-flash err" role="alert">{{ session('error') }}</div> @endif

        <div class="kt-card" style="overflow:hidden">
            <div class="kt-bar">
                <strong>TABEL PETUGAS</strong>
                <form method="GET" class="kt-search" role="search">
                    <input type="search" name="q" value="{{ $q ?? '' }}" class="kt-input" placeholder="Cari nama / email..." aria-label="Cari petugas">
                    <button class="kt-btn kt-btn-ghost" type="submit">Cari</button>
                </form>
                <span class="kt-badge">Menampilkan: {{ isset($petugas) && method_exists($petugas, 'total') ? $petugas->total() : count($petugas ?? []) }} Petugas</span>
            </div>

            @if (isset($petugas) && count($petugas))
            <div class="kt-scroll">
                <table class="kt-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Petugas</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="r">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($petugas as $row)
                        @php
                            $nama   = $row->name ?? $row->nama_lengkap ?? '-';
                            $status = $row->status ?? 'active';
                            $nomor  = method_exists($petugas, 'firstItem') ? $petugas->firstItem() + $loop->index : $loop->iteration;
                        @endphp
                        <tr>
                            <td class="kt-no">{{ $nomor }}</td>
                            <td>
                                <div class="kt-person">
                                    <span class="kt-avatar" aria-hidden="true">{{ strtoupper(mb_substr($nama, 0, 1)) }}</span>
                                    <span class="kt-name">{{ $nama }}</span>
                                </div>
                            </td>
                            <td>{{ $row->email }}</td>
                            <td>
                                <span class="kt-status {{ $status === 'active' ? 'active' : 'inactive' }}">{{ ucfirst($status) }}</span>
                            </td>
                            <td>
                                <div class="kt-actions">
                                    <button type="button" class="kt-act edit" data-open="edit"
                                        data-id="{{ $row->id }}" data-nama="{{ $nama }}"
                                        data-email="{{ $row->email }}" data-status="{{ $status }}">Edit</button>
                                    <button type="button" class="kt-act del" data-delete
                                        data-id="{{ $row->id }}" data-nama="{{ $nama }}">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (method_exists($petugas, 'hasPages') && $petugas->hasPages())
            <div class="kt-pager">
                <span>Halaman {{ $petugas->currentPage() }} dari {{ $petugas->lastPage() }}</span>
                <div style="display:flex; gap:.5rem">
                    @if ($petugas->onFirstPage()) <span class="dis">Sebelumnya</span>
                    @else <a href="{{ $petugas->previousPageUrl() }}">Sebelumnya</a> @endif
                    @if ($petugas->hasMorePages()) <a href="{{ $petugas->nextPageUrl() }}">Berikutnya</a>
                    @else <span class="dis">Berikutnya</span> @endif
                </div>
            </div>
            @endif
            @else
            <div class="kt-empty">
                <b>{{ !empty($q) ? 'Petugas tidak ditemukan' : 'Belum ada data petugas' }}</b>
                <span>{{ !empty($q) ? 'Coba kata kunci lain.' : 'Klik "Tambah Petugas" untuk membuat akun pertama.' }}</span>
            </div>
            @endif
        </div>

        {{-- Modal Tambah / Edit --}}
        <dialog class="kt-dialog" id="dlgForm" aria-labelledby="fTitle">
            <form method="POST" id="formUser" action="{{ route('petugas.store') }}" novalidate>
                @csrf
                <input type="hidden" name="_method" id="fMethod" value="{{ old('_mode') === 'edit' ? 'PUT' : 'POST' }}">
                <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'create') }}">
                <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
                <h3 id="fTitle">Tambah Petugas</h3>

                <label class="kt-label" for="fNama">Nama Lengkap <span style="color:#dc2626">*</span></label>
                <input type="text" name="name" id="fNama" maxlength="255"
                    class="kt-input @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" placeholder="Nama lengkap petugas">
                @error('name') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fEmail">Email <span style="color:#dc2626">*</span></label>
                <input type="email" name="email" id="fEmail" maxlength="255"
                    class="kt-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="email@domain.com">
                @error('email') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fPassword">Password <span style="color:#dc2626">*</span> <small id="passInfo" style="color:gray; font-weight:400"></small></label>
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

        
    </div>
</div>

<script>
    (function() {
        const root = document.getElementById('kt');
        if (!root) return;
        const base = root.dataset.base;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const dlgForm = document.getElementById('dlgForm');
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
            document.getElementById('fTitle').textContent = edit ? 'Edit Petugas' : 'Tambah Petugas';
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
            const closeBtn = e.target.closest('[data-close]');
            if (closeBtn) return closeBtn.closest('dialog').close();

            const openBtn = e.target.closest('[data-open]');
            if (openBtn) {
                const d = openBtn.dataset;
                if (d.open === 'create') openForm('create');
                if (d.open === 'edit') openForm('edit', d);
                return;
            }

            const delBtn = e.target.closest('[data-delete]');
            if (delBtn) {
                const { id, nama } = delBtn.dataset;
                const delForm = document.createElement('form');
                delForm.method = 'POST';
                delForm.action = base + '/' + encodeURIComponent(id);
                delForm.dataset.confirmDelete = nama || '';
                delForm.style.display = 'none';

                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = csrf;

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                delForm.append(tokenInput, methodInput);
                document.body.appendChild(delForm);
                delForm.requestSubmit();
            }
        });

        dlgForm.addEventListener('click', e => {
            if (e.target === dlgForm) dlgForm.close();
        });

        // Validasi dari controller gagal: buka lagi form dengan isian & pesan error
        if (root.dataset.hasErrors === '1') {
            setMode(root.dataset.oldMode, root.dataset.oldId);
            dlgForm.showModal();
        }
    })();
</script>
@endsection