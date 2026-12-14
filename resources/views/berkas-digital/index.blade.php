@extends('layouts.app')

@section('title', 'Manajemen File Digital — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    <div class="kt" id="kt"
        data-base="{{ url('/admin/file-digital') }}"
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

            .kt-top h2 {
                margin: 0;
                font-size: 1.25rem;
                font-weight: 700;
            }

            .kt-top p {
                margin: .25rem 0 0;
                color: var(--muted);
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
                transition: transform .15s, box-shadow .15s, background .15s;
            }

            .kt-btn:focus-visible,
            .kt-input:focus-visible,
            .kt-act:focus-visible {
                outline: 3px solid #c7d2fe;
                outline-offset: 2px;
            }

            .kt-btn-primary {
                background: var(--brand);
                color: #fff;
                box-shadow: 0 8px 20px rgba(79, 70, 229, .3);
            }

            .kt-btn-primary:hover {
                transform: translateY(-1px);
                box-shadow: 0 10px 24px rgba(79, 70, 229, .38);
            }

            .kt-btn-ghost {
                background: #f1f5f9;
                color: var(--ink);
            }

            .kt-btn-ghost:hover {
                background: #e2e8f0;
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

            .kt-bar strong {
                font-size: .85rem;
                letter-spacing: .02em;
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
                border-color: var(--brand);
            }

            .kt-input.is-invalid {
                border-color: var(--danger);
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

            .kt-table tbody tr:hover {
                background: #fafbff;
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

            .kt-act:hover {
                filter: brightness(.95);
            }

            .kt-table .r {
                text-align: right;
            }

            .kt-empty {
                padding: 3.5rem 1.5rem;
                text-align: center;
                color: var(--muted);
            }

            .kt-empty b {
                display: block;
                color: var(--ink);
                font-size: 1.05rem;
                margin-bottom: .35rem;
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
                width: min(480px, calc(100% - 2rem));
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

            .kt-dialog h3 {
                margin: 0 0 .25rem;
                font-size: 1.2rem;
            }

            .kt-dialog .sub {
                margin: 0 0 1.25rem;
                color: var(--muted);
                font-size: .9rem;
            }

            .kt-label {
                display: block;
                font-weight: 600;
                font-size: .88rem;
                margin-bottom: .4rem;
                margin-top: .75rem;
            }

            .kt-label:first-of-type {
                margin-top: 0;
            }

            .kt-error {
                color: var(--danger);
                font-size: .84rem;
                margin: .4rem 0 0;
            }

            .kt-foot {
                display: flex;
                justify-content: flex-end;
                gap: .6rem;
                margin-top: 1.5rem;
            }
        </style>

        <div class="kt-head">
            <h1>Manajemen File Digital</h1>
            <p>Kelola arsip berkas e-book dan dokumen digital perpustakaan.</p>
        </div>
        <div class="kt-card kt-top">
            <div>
                <h2>Daftar Berkas Digital</h2>
                <p>Total seluruh berkas digital terdaftar di sistem.</p>
            </div>
            <button type="button" class="kt-btn kt-btn-primary" data-open="create">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Berkas Baru
            </button>
        </div>

        @if (session('success')) <div class="kt-flash ok" role="status">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="kt-flash err" role="alert">{{ session('error') }}</div> @endif

        <div class="kt-card" style="overflow:hidden">
            <div class="kt-bar">
                <strong>TABEL BERKAS DIGITAL</strong>
                <form method="GET" class="kt-search" role="search">
                    <input type="search" name="q" value="{{ $q ?? '' }}" class="kt-input" placeholder="Cari buku / format / lokasi" aria-label="Cari berkas">
                    <button class="kt-btn kt-btn-ghost" type="submit">Cari</button>
                </form>
                <span class="kt-badge">Total: {{ isset($berkasList) && method_exists($berkasList, 'total') ? $berkasList->total() : count($berkasList ?? []) }} Berkas</span>
            </div>

            @if (isset($berkasList) && count($berkasList))
            <table class="kt-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Format</th>
                        <th>Ukuran (MB)</th>
                        <th>Lokasi / Link Berkas</th>
                        <th class="r">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($berkasList as $b)
                    <tr>
                        <td class="c-id kt-id">{{ $loop->iteration }}</td>
                        <td class="c-buku kt-name">{{ $b->judul_buku ?? 'Buku ID: ' . $b->buku_id }}</td>
                        <td class="c-format">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 uppercase">
                                {{ $b->file_format }}
                            </span>
                        </td>
                        <td class="c-ukuran text-slate-600">{{ $b->ukuran_berkas }} MB</td>
                        <td class="c-lokasi font-mono text-xs text-slate-600 max-w-xs truncate">
                            @if($b->lokasi_berkas)
                            <a href="{{ asset($b->lokasi_berkas) }}" target="_blank" type="application/pdf" class="text-indigo-600 hover:underline">{{ $b->lokasi_berkas }}</a>
                            @else
                            -
                            @endif
                        </td>
                        <td class="c-act">
                            <div class="kt-actions">
                                <button type="button" class="kt-act edit"
                                    data-open="edit"
                                    data-id="{{ $b->id }}"
                                    data-buku_id="{{ $b->buku_id }}"
                                    data-format="{{ $b->file_format }}"
                                    data-ukuran="{{ $b->ukuran_berkas }}"
                                    data-lokasi="{{ $b->lokasi_berkas }}">Edit</button>

                                <form action="{{ url('/admin/file-digital/' . $b->id) }}" method="POST" data-confirm-delete="Berkas {{ $b->judul_buku ?? 'ID #' . $b->id }}">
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

            @if (method_exists($berkasList, 'hasPages') && $berkasList->hasPages())
            <div class="kt-pager">
                <span>Halaman {{ $berkasList->currentPage() }} dari {{ $berkasList->lastPage() }}</span>
                <div style="display:flex; gap:.5rem">
                    @if ($berkasList->onFirstPage()) <span class="dis">Sebelumnya</span>
                    @else <a href="{{ $berkasList->previousPageUrl() }}">Sebelumnya</a> @endif
                    @if ($berkasList->hasMorePages()) <a href="{{ $berkasList->nextPageUrl() }}">Berikutnya</a>
                    @else <span class="dis">Berikutnya</span> @endif
                </div>
            </div>
            @endif
            @else
            <div class="kt-empty">
                <b>{{ isset($q) && $q ? 'Berkas tidak ditemukan' : 'Belum ada data berkas digital' }}</b>
                {{ isset($q) && $q ? 'Coba kata kunci lain.' : 'Klik "Tambah Berkas Baru" untuk mengunggah arsip pertama.' }}
            </div>
            @endif
        </div>

        {{-- Modal Tambah / Edit dengan dukungan Upload File --}}
        <dialog class="kt-dialog" id="dlgForm">
            <form method="POST" id="formBerkas" action="{{ route('file-digital.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="_method" id="fMethod" value="{{ old('_mode') === 'edit' ? 'PUT' : 'POST' }}">
                <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'create') }}">
                <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
                <h3 id="fTitle">Tambah Berkas Baru</h3>
                <p class="sub">Pilih buku dan unggah dokumen digital (PDF, EPUB, MOBI).</p>

                  <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Judul Buku<span class="text-rose-600">*</span></label>
                <select name="buku_id" id="fBuku" class="kt-input @error('buku_id') is-invalid @enderror">
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($bukuList ?? [] as $bk)
                    <option value="{{ $bk->id }}" {{ (string) old('buku_id') === (string) $bk->id ? 'selected' : '' }}>{{ $bk->judul }}</option>
                    @endforeach
                </select>
                @error('buku_id') <p class="kt-error">{{ $message }}</p> @enderror

               <label class="kt-label" for="fLokasi">Upload File Berkas <span style="color:#dc2626">*</span></label>
                <input type="file" name="lokasi_berkas" id="fLokasi" accept=".pdf,.epub,.mobi"
                    class="kt-input @error('lokasi_berkas') is-invalid @enderror"
                    style="padding: .5rem; background: #fff;">
                <small id="fHint" style="color: var(--muted); font-size: .78rem; display: block; margin-top: .3rem;">Format & ukuran file akan dihitung otomatis oleh sistem.</small>
                @error('lokasi_berkas') <p class="kt-error">{{ $message }}</p> @enderror

                <div class="kt-foot">
                    <button type="button" class="kt-btn kt-btn-ghost" data-close>Batal</button>
                    <button type="submit" class="kt-btn kt-btn-primary" id="fSubmit">Simpan berkas</button>
                </div>
            </form>
        </dialog>

        {{-- Modal Hapus --}}
        <dialog class="kt-dialog" id="dlgDelete">
            <form method="POST" id="formDelete">
                @csrf @method('DELETE')
                <h3>Hapus berkas digital?</h3>
                <p class="sub" id="delText"></p>
                <div class="kt-foot">
                    <button type="button" class="kt-btn kt-btn-ghost" data-close>Batal</button>
                    <button type="submit" class="kt-btn kt-btn-danger">Hapus berkas</button>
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
        const form = document.getElementById('formBerkas');
        const fBuku = document.getElementById('fBuku');
        const fLokasi = document.getElementById('fLokasi');
        const fHint = document.getElementById('fHint');

        function setMode(mode, id) {
            const edit = mode === 'edit';
            form.action = edit ? base + '/' + id : base;
            document.getElementById('fMethod').value = edit ? 'PUT' : 'POST';
            document.getElementById('fMode').value = mode;
            document.getElementById('fId').value = id || '';
            document.getElementById('fTitle').textContent = edit ? 'Edit Berkas Digital' : 'Tambah Berkas Baru';
            document.getElementById('fSubmit').textContent = edit ? 'Simpan perubahan' : 'Simpan berkas';
            fHint.textContent = edit ?
                'Biarkan kosong jika tidak ingin mengganti file. Format & ukuran dihitung otomatis.' :
                'Format & ukuran file akan dihitung otomatis oleh sistem.';
        }

        function openForm(mode, id, buku_id) {
            setMode(mode, id);
            fBuku.value = buku_id || '';
            fLokasi.value = ''; // Reset input file

            [fBuku, fLokasi].forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.kt-error').forEach(e => e.remove());
            dlgForm.showModal();
            fBuku.focus();
        }

        document.addEventListener('click', e => {
            const b = e.target.closest('[data-open], [data-close]');
            if (!b) return;
            if (b.hasAttribute('data-close')) return b.closest('dialog').close();

            const {
                open,
                id,
                buku_id,
                nama
            } = b.dataset;
            if (open === 'create') openForm('create');
            if (open === 'edit') openForm('edit', id, buku_id);
            if (open === 'delete') {
                document.getElementById('formDelete').action = base + '/' + id;
                document.getElementById('delText').textContent = 'Berkas digital ' + nama + ' akan dihapus permanen.';
                dlgDel.showModal();
            }
        });

        [dlgForm, dlgDel].forEach(d => d.addEventListener('click', e => {
            if (e.target === d) d.close();
        }));

        // Validasi dari controller gagal: buka lagi form dengan pesan error
        if (root.dataset.hasErrors === '1') {
            setMode(root.dataset.oldMode, root.dataset.oldId);
            dlgForm.showModal();
        }
    })();
</script>
@endsection