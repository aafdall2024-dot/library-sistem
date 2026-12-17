@extends('layouts.app')

@section('title', 'Manajemen Anggota — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    <div class="kt" id="kt"
        data-base="{{ url('/admin/anggota') }}"
        data-has-errors="{{ $errors->any() ? '1' : '0' }}"
        data-old-mode="{{ old('_mode', 'create') }}"
        data-old-id="{{ old('_id') }}"
        data-old-nomor="{{ old('_nomor') }}">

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
            .kt-top p { margin: .25rem 0 0; color: var(--muted); font-size: .9rem; }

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

            .kt-search { display: flex; gap: .5rem; flex: 1 1 260px; max-width: 400px; }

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
            .kt-input[readonly] { background: #f8fafc; color: var(--muted); cursor: not-allowed; font-weight: 600; }

            .kt-error { color: var(--danger); font-size: .84rem; margin: .4rem 0 0; }

            .kt-flash { margin: 0 0 1.25rem; padding: .9rem 1.1rem; border-radius: 14px; font-weight: 500; }
            .kt-flash.ok { background: var(--ok-soft); color: var(--ok); }
            .kt-flash.err { background: var(--danger-soft); color: var(--danger); }

            .kt-scroll { overflow-x: auto; }
            .kt-table { width: 100%; border-collapse: collapse; min-width: 960px; }
            .kt-table th {
                text-align: left;
                font-size: .72rem;
                letter-spacing: .06em;
                text-transform: uppercase;
                color: var(--muted);
                padding: .9rem 1.25rem;
                background: #f8fafc;
            }
            .kt-table th.r { text-align: right; }
            .kt-table td { padding: 1rem 1.25rem; border-top: 1px solid var(--line); vertical-align: middle; }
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

            .kt-card-no {
                display: inline-block;
                font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                font-size: .82rem;
                font-weight: 700;
                letter-spacing: .02em;
                padding: .25rem .65rem;
                border-radius: 8px;
                background: var(--brand-soft);
                color: var(--brand);
                white-space: nowrap;
            }

            .kt-status {
                display: inline-block;
                font-size: .8rem;
                font-weight: 600;
                padding: .25rem .75rem;
                border-radius: 999px;
            }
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
                max-height: calc(100% - 2rem);
                overflow-y: auto;
                box-shadow: 0 30px 80px rgba(15, 23, 42, .35);
                background: #fff; color: var(--ink);
            }
            .kt-dialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(3px); }
            .kt-dialog form { padding: 1.75rem; }
            .kt-dialog h3 { margin: 0; font-size: 1.2rem; font-weight: 700; }

            .kt-label { display: block; font-weight: 600; font-size: .88rem; margin-bottom: .4rem; margin-top: .9rem; }
            .kt-foot { display: flex; justify-content: flex-end; gap: .6rem; margin-top: 1.5rem; }

            .kt-section {
                margin: 1.25rem 0 0; padding-top: 1rem; border-top: 1px dashed var(--line);
                font-size: .72rem; font-weight: 700; letter-spacing: .06em;
                text-transform: uppercase; color: var(--muted);
            }
            .kt-section:first-of-type { margin-top: 1rem; border-top: 0; padding-top: 0; }

            .kt-note {
                display: flex; gap: .6rem; align-items: flex-start;
                margin-top: .9rem; padding: .75rem .9rem;
                border-radius: 12px; background: var(--brand-soft); color: var(--brand);
                font-size: .85rem; line-height: 1.4;
            }
            .kt-note svg { flex-shrink: 0; margin-top: .1rem; }
            [hidden] { display: none !important; }
        </style>

        <div class="kt-head">
            <h1>Manajemen Data Anggota</h1>
            <p>Kelola akun dan biodata anggota perpustakaan yang terdaftar.</p>
        </div>

        <div class="kt-card kt-top">
            <div>
                <h2>Daftar Anggota</h2>
                <p>Menambah anggota otomatis membuat akun (users) dan biodata (anggota). Nomor kartu dibuat otomatis.</p>
            </div>
            <button type="button" class="kt-btn kt-btn-primary" data-open="create">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Anggota
            </button>
        </div>

        @if (session('success')) <div class="kt-flash ok" role="status">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="kt-flash err" role="alert">{{ session('error') }}</div> @endif

        <div class="kt-card" style="overflow:hidden">
            <div class="kt-bar">
                <strong>TABEL ANGGOTA</strong>
                <form method="GET" class="kt-search" role="search">
                    <input type="search" name="q" value="{{ $q ?? '' }}" class="kt-input" placeholder="Cari nama / email / no. kartu / telepon..." aria-label="Cari anggota">
                    <button class="kt-btn kt-btn-ghost" type="submit">Cari</button>
                </form>
                <span class="kt-badge">Total: {{ isset($anggotaList) && method_exists($anggotaList, 'total') ? $anggotaList->total() : count($anggotaList ?? []) }} Anggota</span>
            </div>

            @if (isset($anggotaList) && count($anggotaList))
            <div class="kt-scroll">
                <table class="kt-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Email</th>
                            <th>No. Kartu</th>
                            <th>Telepon</th>
                            <th>Max Pinjam</th>
                            <th>Status</th>
                            <th class="r">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($anggotaList as $a)
                        @php
                            $nama   = $a->nama_user ?? '-';
                            $status = $a->status_user ?? 'inactive';
                            $nomor  = method_exists($anggotaList, 'firstItem') ? $anggotaList->firstItem() + $loop->index : $loop->iteration;
                        @endphp
                        <tr>
                            <td class="kt-no">{{ $nomor }}</td>
                            <td>
                                <div class="kt-person">
                                    <span class="kt-avatar" aria-hidden="true">{{ strtoupper(mb_substr($nama, 0, 1)) }}</span>
                                    <span class="kt-name">{{ $nama }}</span>
                                </div>
                            </td>
                            <td>{{ $a->email_user ?: '-' }}</td>
                            <td><span class="kt-card-no">{{ $a->nomor_kartu_anggota }}</span></td>
                            <td>{{ $a->nomor_telepon ?: '-' }}</td>
                            <td>{{ $a->maksimal_peminjaman }} Buku</td>
                            <td><span class="kt-status {{ $status }}">{{ ucfirst($status) }}</span></td>
                            <td>
                                <div class="kt-actions">
                                    <button type="button" class="kt-act edit" data-open="edit"
                                        data-id="{{ $a->id }}" data-nama="{{ $nama === '-' ? '' : $nama }}"
                                        data-email="{{ $a->email_user ?? '' }}"
                                        data-nomor="{{ $a->nomor_kartu_anggota }}" data-telepon="{{ $a->nomor_telepon ?? '' }}"
                                        data-alamat="{{ $a->alamat ?? '' }}" data-max="{{ $a->maksimal_peminjaman }}"
                                        data-status="{{ $status }}">Edit</button>
                                    <button type="button" class="kt-act del" data-delete
                                        data-id="{{ $a->id }}" data-nama="{{ $nama }}">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (method_exists($anggotaList, 'hasPages') && $anggotaList->hasPages())
            <div class="kt-pager">
                <span>Halaman {{ $anggotaList->currentPage() }} dari {{ $anggotaList->lastPage() }}</span>
                <div style="display:flex; gap:.5rem">
                    @if ($anggotaList->onFirstPage()) <span class="dis">Sebelumnya</span>
                    @else <a href="{{ $anggotaList->previousPageUrl() }}">Sebelumnya</a> @endif
                    @if ($anggotaList->hasMorePages()) <a href="{{ $anggotaList->nextPageUrl() }}">Berikutnya</a>
                    @else <span class="dis">Berikutnya</span> @endif
                </div>
            </div>
            @endif
            @else
            <div class="kt-empty">
                <b>{{ !empty($q) ? 'Anggota tidak ditemukan' : 'Belum ada data anggota' }}</b>
                <span>{{ !empty($q) ? 'Coba kata kunci lain.' : 'Klik "Tambah Anggota" untuk mendaftarkan anggota pertama.' }}</span>
            </div>
            @endif
        </div>

        {{-- Modal Tambah / Edit --}}
        <dialog class="kt-dialog" id="dlgForm" aria-labelledby="fTitle">
            <form method="POST" id="formAnggota" action="{{ route('anggota.store') }}" novalidate>
                @csrf
                <input type="hidden" name="_method" id="fMethod" value="{{ old('_mode') === 'edit' ? 'PUT' : 'POST' }}">
                <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'create') }}">
                <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
                <input type="hidden" name="_nomor" id="fNomorHidden" value="{{ old('_nomor') }}">
                <h3 id="fTitle">Tambah Anggota</h3>

                {{-- ===== Akun (tabel users) ===== --}}
                <p class="kt-section">Akun Login</p>

                <label class="kt-label" for="fUser">Nama Anggota <span style="color:#dc2626">*</span></label>
                <input type="text" name="nama_user" id="fUser" maxlength="255"
                    class="kt-input @error('nama_user') is-invalid @enderror"
                    value="{{ old('nama_user') }}" placeholder="Masukkan nama lengkap...">
                @error('nama_user') <p class="kt-error">{{ $message }}</p> @enderror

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

                <label class="kt-label" for="fStatus">Status <span style="color:#dc2626">*</span></label>
                <select name="status" id="fStatus" class="kt-input @error('status') is-invalid @enderror">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                </select>
                @error('status') <p class="kt-error">{{ $message }}</p> @enderror

                {{-- ===== Biodata (tabel anggota) ===== --}}
                <p class="kt-section">Biodata Anggota</p>

                {{-- Nomor kartu: tidak diinput. Saat tambah hanya info, saat edit tampil read-only --}}
                <div id="wrapNomorInfo" class="kt-note">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Nomor kartu anggota (mis. KRT-0001) dibuat otomatis setelah data disimpan.</span>
                </div>
                <div id="wrapNomorRead" hidden>
                    <label class="kt-label" for="fNomorRead">Nomor Kartu Anggota</label>
                    <input type="text" id="fNomorRead" class="kt-input" readonly tabindex="-1" aria-describedby="nomorHint">
                    <p id="nomorHint" style="margin:.4rem 0 0; font-size:.8rem; color:var(--muted)">Dibuat otomatis dan tidak dapat diubah.</p>
                </div>

                <label class="kt-label" for="fTelepon">Nomor Telepon</label>
                <input type="text" name="nomor_telepon" id="fTelepon" maxlength="20" inputmode="tel"
                    class="kt-input @error('nomor_telepon') is-invalid @enderror"
                    value="{{ old('nomor_telepon') }}" placeholder="Contoh: 08123456789">
                @error('nomor_telepon') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fAlamat">Alamat</label>
                <textarea name="alamat" id="fAlamat" rows="2"
                    class="kt-input @error('alamat') is-invalid @enderror"
                    placeholder="Alamat lengkap...">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fMax">Maksimal Peminjaman (Buku)</label>
                <input type="number" name="maksimal_peminjaman" id="fMax" min="1" max="20"
                    class="kt-input @error('maksimal_peminjaman') is-invalid @enderror"
                    value="{{ old('maksimal_peminjaman', 3) }}">
                @error('maksimal_peminjaman') <p class="kt-error">{{ $message }}</p> @enderror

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
        const form = document.getElementById('formAnggota');
        const infoBox = document.getElementById('wrapNomorInfo');
        const readBox = document.getElementById('wrapNomorRead');
        const readInput = document.getElementById('fNomorRead');
        const nomorHidden = document.getElementById('fNomorHidden');

        const f = {
            user: document.getElementById('fUser'),
            email: document.getElementById('fEmail'),
            password: document.getElementById('fPassword'),
            status: document.getElementById('fStatus'),
            telepon: document.getElementById('fTelepon'),
            alamat: document.getElementById('fAlamat'),
            max: document.getElementById('fMax'),
        };

        function setMode(mode, id, nomor) {
            const edit = mode === 'edit';
            form.action = edit ? base + '/' + id : base;
            document.getElementById('fMethod').value = edit ? 'PUT' : 'POST';
            document.getElementById('fMode').value = mode;
            document.getElementById('fId').value = id || '';
            document.getElementById('fTitle').textContent = edit ? 'Edit Anggota' : 'Tambah Anggota';
            document.getElementById('fSubmit').textContent = edit ? 'Simpan perubahan' : 'Simpan';
            document.getElementById('passInfo').textContent = edit ? '(Kosongkan jika tidak ingin mengubah password)' : '';

            infoBox.hidden = edit;
            readBox.hidden = !edit;
            readInput.value = edit ? (nomor || '') : '';
            nomorHidden.value = edit ? (nomor || '') : '';
        }

        function openForm(mode, d) {
            d = d || {};
            setMode(mode, d.id, d.nomor);
            f.user.value = d.nama || '';
            f.email.value = d.email || '';
            f.password.value = '';
            f.status.value = d.status || 'active';
            f.telepon.value = d.telepon || '';
            f.alamat.value = d.alamat || '';
            f.max.value = d.max || '3';

            Object.values(f).forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.kt-error').forEach(e => e.remove());
            dlgForm.showModal();
            f.user.focus();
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

        // Validasi gagal: buka lagi modal dengan isian lama & pesan error
        if (root.dataset.hasErrors === '1') {
            setMode(root.dataset.oldMode, root.dataset.oldId, root.dataset.oldNomor);
            dlgForm.showModal();
        }
    })();
</script>
@endsection