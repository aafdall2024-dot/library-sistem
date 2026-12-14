@extends('layouts.app')

@section('title', 'Manajemen Anggota — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    <div class="kt" id="kt"
        data-base="{{ url('/admin/anggota') }}"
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
            <h1>Manajemen Data Anggota</h1>
            <p>Kelola data anggota perpustakaan yang terdaftar.</p>
        </div>

        <div class="kt-card kt-top">
            <div>
                <h2>Daftar Anggota</h2>
                <p>Total seluruh anggota aktif.</p>
            </div>
            <button type="button" class="kt-btn kt-btn-primary" data-open="create">Tambah Anggota Baru</button>
        </div>

        @if (session('success')) <div class="kt-flash ok">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="kt-flash err">{{ session('error') }}</div> @endif

        <div class="kt-card" style="overflow:hidden">
            <div class="kt-bar">
                <strong>TABEL ANGGOTA</strong>
                <form method="GET" class="kt-search">
                    <input type="search" name="q" value="{{ $q ?? '' }}" class="kt-input" placeholder="Cari anggota...">
                    <button class="kt-btn kt-btn-ghost" type="submit">Cari</button>
                </form>
                <span class="kt-badge">Total: {{ isset($anggotaList) && method_exists($anggotaList, 'total') ? $anggotaList->total() : count($anggotaList ?? []) }} Anggota</span>
            </div>

            @if (isset($anggotaList) && count($anggotaList))
            <table class="kt-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>No. Kartu</th>
                        <th>Telepon</th>
                        <th>Max Pinjam</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggotaList as $a)
                    <tr>
                        <td class="kt-id">{{ $loop->iteration }}</td>
                        <td class="kt-name">{{ $a->nama_user ?? '-' }}</td>
                        <td>{{ $a->nomor_kartu_anggota }}</td>
                        <td>{{ $a->nomor_telepon ?? '-' }}</td>
                        <td>{{ $a->maksimal_peminjaman }} Buku</td>
                        <td class="text-right">
                            <div class="kt-actions">
                                <button type="button" class="kt-act edit" data-open="edit"
                                    data-id="{{ $a->id }}" data-nama_user="{{ $a->nama_user ?? '' }}"
                                    data-nomor="{{ $a->nomor_kartu_anggota }}" data-telepon="{{ $a->nomor_telepon ?? '' }}"
                                    data-alamat="{{ $a->alamat ?? '' }}" data-max="{{ $a->maksimal_peminjaman }}">Edit</button>

                                <form action="{{ url('/admin/anggota/' . $a->id) }}" method="POST" data-confirm-delete="{{ $a->nama_user ?? $a->nomor_kartu_anggota }}">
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
            <div class="kt-empty"><b>{{ !empty($q) ? 'Anggota tidak ditemukan' : 'Belum ada data anggota' }}</b></div>
            @endif
        </div>

        {{-- Modal Tambah / Edit --}}
        <dialog class="kt-dialog" id="dlgForm">
            <form method="POST" id="formAnggota" action="{{ route('anggota.store') }}" novalidate>
                @csrf
                <input type="hidden" name="_method" id="fMethod" value="{{ old('_mode') === 'edit' ? 'PUT' : 'POST' }}">
                <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'create') }}">
                <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
                <h3 id="fTitle" style="font-size:1.2rem; font-weight:700;">Tambah Anggota Baru</h3>

                <label class="kt-label" for="fUser">Nama Pengguna / Anggota</label>
                <input type="text" name="nama_user" id="fUser" maxlength="255"
                    class="kt-input @error('nama_user') is-invalid @enderror"
                    value="{{ old('nama_user') }}" placeholder="Masukkan nama lengkap...">
                @error('nama_user') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fNomor">Nomor Kartu Anggota</label>
                <input type="text" name="nomor_kartu_anggota" id="fNomor" maxlength="30"
                    class="kt-input @error('nomor_kartu_anggota') is-invalid @enderror"
                    value="{{ old('nomor_kartu_anggota') }}" placeholder="Contoh: KRT-001">
                @error('nomor_kartu_anggota') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fTelepon">Nomor Telepon</label>
                <input type="text" name="nomor_telepon" id="fTelepon" maxlength="20"
                    class="kt-input @error('nomor_telepon') is-invalid @enderror"
                    value="{{ old('nomor_telepon') }}" placeholder="Contoh: 08123456789">
                @error('nomor_telepon') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fAlamat">Alamat</label>
                <textarea name="alamat" id="fAlamat" rows="2"
                    class="kt-input @error('alamat') is-invalid @enderror"
                    placeholder="Alamat lengkap...">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fMax">Maksimal Peminjaman (Buku)</label>
                <input type="number" name="maksimal_peminjaman" id="fMax"
                    class="kt-input @error('maksimal_peminjaman') is-invalid @enderror"
                    value="{{ old('maksimal_peminjaman', 3) }}">
                @error('maksimal_peminjaman') <p class="kt-error">{{ $message }}</p> @enderror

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
                <h3 style="font-size:1.2rem; font-weight:700;">Hapus Anggota?</h3>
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
        const form = document.getElementById('formAnggota');

        const f = {
            user: document.getElementById('fUser'),
            nomor: document.getElementById('fNomor'),
            telepon: document.getElementById('fTelepon'),
            alamat: document.getElementById('fAlamat'),
            max: document.getElementById('fMax'),
        };

        function setMode(mode, id) {
            const edit = mode === 'edit';
            form.action = edit ? base + '/' + id : base;
            document.getElementById('fMethod').value = edit ? 'PUT' : 'POST';
            document.getElementById('fMode').value = mode;
            document.getElementById('fId').value = id || '';
            document.getElementById('fTitle').textContent = edit ? 'Edit Anggota' : 'Tambah Anggota Baru';
            document.getElementById('fSubmit').textContent = edit ? 'Simpan perubahan' : 'Simpan';
        }

        function openForm(mode, d) {
            d = d || {};
            setMode(mode, d.id);
            f.user.value = d.nama_user || '';
            f.nomor.value = d.nomor || '';
            f.telepon.value = d.telepon || '';
            f.alamat.value = d.alamat || '';
            f.max.value = d.max || '3';

            Object.values(f).forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.kt-error').forEach(e => e.remove());
            dlgForm.showModal();
            f.user.focus();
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
                document.getElementById('delText').textContent = 'Anggota "' + d.nama + '" akan dihapus permanen.';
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