@extends('layouts.app')

@section('title', 'Manajemen Eksemplar Buku — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    <div class="kt" id="kt"
         data-base="{{ url('/admin/eksemplar') }}"
         data-has-errors="{{ $errors->any() ? '1' : '0' }}"
         data-old-mode="{{ old('_mode', 'create') }}"
         data-old-id="{{ old('_id') }}">

        <style>
            .kt { --ink:#0f172a; --muted:#64748b; --line:#eef0f6; --brand:#4f46e5; --brand-soft:#eef2ff; --amber:#b45309; --amber-soft:#fff7e6; --danger:#dc2626; --danger-soft:#fef2f2; color:var(--ink); }
            .kt * { box-sizing:border-box; }
            .kt-head h1 { font-size:1.45rem; font-weight:700; margin:0; }
            .kt-head p  { margin:.2rem 0 0; color:var(--muted); font-size:.9rem; }

            .kt-card { background:#fff; border:1px solid var(--line); border-radius:20px; box-shadow:0 1px 3px rgba(15,23,42,.04); }
            .kt-top  { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding:1.5rem 1.75rem; margin:1.5rem 0; }
            .kt-top h2 { margin:0; font-size:1.25rem; font-weight:700; }
            .kt-top p  { margin:.25rem 0 0; color:var(--muted); }

            .kt-btn { display:inline-flex; align-items:center; gap:.5rem; border:0; cursor:pointer; font:inherit; font-weight:600; border-radius:12px; padding:.75rem 1.25rem; transition:transform .15s, box-shadow .15s, background .15s; }
            .kt-btn:focus-visible, .kt-input:focus-visible, .kt-act:focus-visible { outline:3px solid #c7d2fe; outline-offset:2px; }
            .kt-btn-primary { background:var(--brand); color:#fff; box-shadow:0 8px 20px rgba(79,70,229,.3); }
            .kt-btn-primary:hover { transform:translateY(-1px); box-shadow:0 10px 24px rgba(79,70,229,.38); }
            .kt-btn-ghost { background:#f1f5f9; color:var(--ink); }
            .kt-btn-ghost:hover { background:#e2e8f0; }
            .kt-btn-danger { background:var(--danger); color:#fff; }

            .kt-bar { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding:1.1rem 1.75rem; border-bottom:1px solid var(--line); }
            .kt-bar strong { font-size:.85rem; letter-spacing:.04em; }
            .kt-badge { background:var(--brand-soft); color:var(--brand); font-weight:600; font-size:.82rem; padding:.35rem .9rem; border-radius:999px; }
            .kt-search { display:flex; gap:.5rem; flex:1 1 260px; max-width:380px; }
            .kt-search-wrap { position:relative; flex:1; }
            .kt-search-wrap svg { position:absolute; left:.85rem; top:50%; transform:translateY(-50%); color:#94a3b8; pointer-events:none; }
            .kt-search-wrap .kt-input { padding-left:2.5rem; }
            .kt-input { width:100%; font:inherit; padding:.65rem .9rem; border:1px solid #dfe3ee; border-radius:12px; background:#fff; color:var(--ink); }
            .kt-input:focus { border-color:var(--brand); }
            .kt-input.is-invalid { border-color:var(--danger); }

            .kt-flash { margin:0 0 1.25rem; padding:.9rem 1.1rem; border-radius:14px; font-weight:500; }
            .kt-flash.ok  { background:#ecfdf5; color:#047857; }
            .kt-flash.err { background:var(--danger-soft); color:var(--danger); }

            /* ===== Tabel ===== */
            .kt-scroll { overflow-x:auto; }
            .kt-table { width:100%; border-collapse:separate; border-spacing:0; min-width:860px; }
            .kt-table th { text-align:left; font-size:.72rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#94a3b8; padding:.9rem 1.25rem; background:#f8fafc; border-bottom:1px solid var(--line); white-space:nowrap; }
            .kt-table th:first-child, .kt-table td:first-child { padding-left:1.75rem; }
            .kt-table th:last-child,  .kt-table td:last-child  { padding-right:1.75rem; }
            .kt-table td { padding:.95rem 1.25rem; border-bottom:1px solid var(--line); vertical-align:middle; background:#fff; transition:background .15s; }
            .kt-table tbody tr:last-child td { border-bottom:0; }
            .kt-table tbody tr:hover td { background:#f8f9ff; }
            .kt-table .r { text-align:right; }

            .kt-no { display:inline-flex; align-items:center; justify-content:center; width:30px; height:30px; border-radius:10px; background:#f1f5f9; color:#475569; font-weight:700; font-size:.8rem; }

            .kt-book { display:flex; align-items:center; gap:.85rem; min-width:220px; }
            .kt-book-ico { flex:0 0 40px; width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg,#eef2ff,#e0e7ff); color:var(--brand); display:flex; align-items:center; justify-content:center; }
            .kt-book-name { font-weight:700; color:var(--ink); line-height:1.25; }

            .kt-rak { display:inline-flex; align-items:center; gap:.4rem; padding:.3rem .7rem; border-radius:8px; background:#f1f5f9; color:#475569; font-size:.82rem; font-weight:600; white-space:nowrap; }
            .kt-code { display:inline-flex; align-items:center; gap:.4rem; font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:.8rem; font-weight:700; letter-spacing:.04em; color:#334155; padding:.3rem .65rem; border:1px dashed #cbd5e1; border-radius:8px; background:#fcfcfd; }

            .kt-pill { display:inline-flex; align-items:center; gap:.4rem; padding:.3rem .75rem; border-radius:999px; font-size:.78rem; font-weight:700; white-space:nowrap; }
            .kt-pill::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
            .kt-pill.ok     { background:#ecfdf5; color:#047857; }
            .kt-pill.warn   { background:#fffbeb; color:#b45309; }
            .kt-pill.bad    { background:#fff1f2; color:#be123c; }
            .kt-pill.avail  { background:#eef2ff; color:#4338ca; }
            .kt-pill.borrow { background:#eff6ff; color:#1d4ed8; }
            .kt-pill.proc   { background:#faf5ff; color:#7e22ce; }

            .kt-actions { display:flex; gap:.4rem; justify-content:flex-end; }
            .kt-act { border:0; cursor:pointer; width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; border-radius:10px; transition:transform .15s, background .15s; }
            .kt-act:hover { transform:translateY(-1px); }
            .kt-act.edit { background:var(--amber-soft); color:var(--amber); }
            .kt-act.edit:hover { background:#fde9c0; }
            .kt-act.del  { background:var(--danger-soft); color:var(--danger); }
            .kt-act.del:hover { background:#fde2e2; }

            .kt-empty { padding:3.5rem 1.5rem; text-align:center; color:var(--muted); }
            .kt-empty b { display:block; color:var(--ink); font-size:1.05rem; margin-bottom:.35rem; }

            .kt-pager { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 1.75rem; border-top:1px solid var(--line); color:var(--muted); font-size:.9rem; }
            .kt-pager a, .kt-pager span.dis { padding:.45rem .9rem; border-radius:10px; background:#f1f5f9; color:var(--ink); text-decoration:none; font-weight:600; }
            .kt-pager a:hover { background:#e2e8f0; }
            .kt-pager span.dis { opacity:.45; }

            .kt-dialog { border:0; border-radius:22px; padding:0; width:min(480px, calc(100% - 2rem)); box-shadow:0 30px 80px rgba(15,23,42,.35); background:#fff; }
            .kt-dialog::backdrop { background:rgba(15,23,42,.55); backdrop-filter:blur(3px); }
            .kt-dialog form { padding:1.75rem; }
            .kt-dialog h3 { margin:0 0 .25rem; font-size:1.2rem; }
            .kt-dialog .sub { margin:0 0 1.25rem; color:var(--muted); font-size:.9rem; }
            .kt-label { display:block; font-weight:600; font-size:.88rem; margin-bottom:.4rem; margin-top:.75rem; }
            .kt-label:first-of-type { margin-top:0; }
            .kt-error { color:var(--danger); font-size:.84rem; margin:.4rem 0 0; }
            .kt-foot { display:flex; justify-content:flex-end; gap:.6rem; margin-top:1.5rem; }
        </style>

        <div class="kt-head">
            <h1>Manajemen Eksemplar Buku</h1>
            <p>Kelola inventaris fisik buku dan status ketersediaannya.</p>
        </div>
        <div class="kt-card kt-top">
            <div>
                <h2>Daftar Eksemplar Buku</h2>
                <p>Total seluruh eksemplar fisik terdaftar di sistem.</p>
            </div>
            <button type="button" class="kt-btn kt-btn-primary" data-open="create">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Eksemplar Baru
            </button>
        </div>

        @if (session('success')) <div class="kt-flash ok" role="status">{{ session('success') }}</div> @endif
        @if (session('error'))   <div class="kt-flash err" role="alert">{{ session('error') }}</div> @endif

        <div class="kt-card" style="overflow:hidden">
            <div class="kt-bar">
                <strong>TABEL EKSEMPLAR BUKU</strong>
                <form method="GET" class="kt-search" role="search">
                    <div class="kt-search-wrap">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input type="search" name="q" value="{{ $q ?? '' }}" class="kt-input" placeholder="Cari barcode / buku / rak" aria-label="Cari eksemplar">
                    </div>
                    <button class="kt-btn kt-btn-ghost" type="submit">Cari</button>
                </form>
                <span class="kt-badge">Total: {{ isset($eksemplarList) && method_exists($eksemplarList, 'total') ? $eksemplarList->total() : count($eksemplarList ?? []) }} Eksemplar</span>
            </div>

            @if (isset($eksemplarList) && count($eksemplarList))
                <div class="kt-scroll">
                <table class="kt-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Rak Buku</th>
                            <th>Barcode</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th class="r">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($eksemplarList as $e)
                        @php
                            $no = method_exists($eksemplarList, 'firstItem') ? $eksemplarList->firstItem() + $loop->index : $loop->iteration;
                            $kondisiCls = $e->kondisi == 'baik' ? 'ok' : ($e->kondisi == 'rusak' ? 'warn' : 'bad');
                            $statusCls  = $e->status == 'tersedia' ? 'avail' : ($e->status == 'dipinjam' ? 'borrow' : 'proc');
                        @endphp
                        <tr>
                            <td><span class="kt-no">{{ $no }}</span></td>
                            <td>
                                <div class="kt-book">
                                    <div class="kt-book-ico">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    </div>
                                    <span class="kt-book-name">{{ $e->judul_buku }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="kt-rak">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                                    {{ $e->nama_rak }}
                                </span>
                            </td>
                            <td>
                                <span class="kt-code">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 5v14M8 5v14M12 5v14M16 5v14M20 5v14"/></svg>
                                    {{ $e->kode_barcode }}
                                </span>
                            </td>
                            <td><span class="kt-pill {{ $kondisiCls }}">{{ ucfirst($e->kondisi) }}</span></td>
                            <td><span class="kt-pill {{ $statusCls }}">{{ ucfirst($e->status) }}</span></td>
                            <td>
                                <div class="kt-actions">
                                    <button type="button" class="kt-act edit" title="Edit" aria-label="Edit eksemplar {{ $e->kode_barcode }}"
                                            data-open="edit"
                                            data-id="{{ $e->id }}"
                                            data-buku_id="{{ $e->buku_id }}"
                                            data-rak_id="{{ $e->rak_id }}"
                                            data-barcode="{{ $e->kode_barcode }}"
                                            data-kondisi="{{ $e->kondisi }}"
                                            data-status="{{ $e->status }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button type="button" class="kt-act del" title="Hapus" aria-label="Hapus eksemplar {{ $e->kode_barcode }}"
                                            data-open="delete"
                                            data-id="{{ $e->id }}"
                                            data-nama="{{ $e->kode_barcode }}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2m2 0v14a2 2 0 01-2 2H8a2 2 0 01-2-2V6h12zM10 11v6M14 11v6"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                </div>

                @if (method_exists($eksemplarList, 'hasPages') && $eksemplarList->hasPages())
                    <div class="kt-pager">
                        <span>Halaman {{ $eksemplarList->currentPage() }} dari {{ $eksemplarList->lastPage() }}</span>
                        <div style="display:flex; gap:.5rem">
                            @if ($eksemplarList->onFirstPage()) <span class="dis">Sebelumnya</span>
                            @else <a href="{{ $eksemplarList->previousPageUrl() }}">Sebelumnya</a> @endif
                            @if ($eksemplarList->hasMorePages()) <a href="{{ $eksemplarList->nextPageUrl() }}">Berikutnya</a>
                            @else <span class="dis">Berikutnya</span> @endif
                        </div>
                    </div>
                @endif
            @else
                <div class="kt-empty">
                    <b>{{ isset($q) && $q ? 'Eksemplar tidak ditemukan' : 'Belum ada data eksemplar buku' }}</b>
                    {{ isset($q) && $q ? 'Coba kata kunci lain.' : 'Klik "Tambah Eksemplar Baru" untuk membuat inventaris pertama.' }}
                </div>
            @endif
        </div>

        {{-- Modal Tambah / Edit --}}
        <dialog class="kt-dialog" id="dlgForm">
            <form method="POST" id="formEksemplar" action="{{ route('eksemplar.store') }}">
                @csrf
                <input type="hidden" name="_method" id="fMethod" value="POST">
                <input type="hidden" name="_mode" id="fMode" value="{{ old('_mode', 'create') }}">
                <input type="hidden" name="_id" id="fId" value="{{ old('_id') }}">
                <h3 id="fTitle">Tambah Eksemplar Baru</h3>
                <p class="sub">Pilih buku, rak, dan tentukan barcode serta status.</p>

                <label class="kt-label" for="fBuku">Judul Buku</label>
                <select name="buku_id" id="fBuku" required class="kt-input @error('buku_id') is-invalid @enderror">
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($bukuList ?? [] as $b)
                        <option value="{{ $b->id }}">{{ $b->judul }}</option>
                    @endforeach
                </select>
                @error('buku_id') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fRak">Rak Buku</label>
                <select name="rak_id" id="fRak" required class="kt-input @error('rak_id') is-invalid @enderror">
                    <option value="">-- Pilih Rak --</option>
                    @foreach ($rakList ?? [] as $r)
                        <option value="{{ $r->id }}">{{ $r->kode_rak }} - {{ $r->nama_rak }}</option>
                    @endforeach
                </select>
                @error('rak_id') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fBarcode">Kode Barcode</label>
                <input type="text" name="kode_barcode" id="fBarcode" maxlength="50" required
                       class="kt-input @error('kode_barcode') is-invalid @enderror"
                       value="{{ old('kode_barcode') }}" placeholder="Contoh: BRK-001">
                @error('kode_barcode') <p class="kt-error">{{ $message }}</p> @enderror

                <label class="kt-label" for="fKondisi">Kondisi</label>
                <select name="kondisi" id="fKondisi" required class="kt-input">
                    <option value="baik">Baik</option>
                    <option value="rusak">Rusak</option>
                    <option value="hilang">Hilang</option>
                </select>

                <label class="kt-label" for="fStatus">Status</label>
                <select name="status" id="fStatus" required class="kt-input">
                    <option value="tersedia">Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="diproses">Diproses</option>
                </select>

                <div class="kt-foot">
                    <button type="button" class="kt-btn kt-btn-ghost" data-close>Batal</button>
                    <button type="submit" class="kt-btn kt-btn-primary" id="fSubmit">Simpan eksemplar</button>
                </div>
            </form>
        </dialog>

        {{-- Modal Hapus --}}
        <dialog class="kt-dialog" id="dlgDelete">
            <form method="POST" id="formDelete">
                @csrf @method('DELETE')
                <h3>Hapus eksemplar buku?</h3>
                <p class="sub" id="delText"></p>
                <div class="kt-foot">
                    <button type="button" class="kt-btn kt-btn-ghost" data-close>Batal</button>
                    <button type="submit" class="kt-btn kt-btn-danger">Hapus eksemplar</button>
                </div>
            </form>
        </dialog>
    </div>
</div>

<script>
(function () {
    const root = document.getElementById('kt');
    if (!root) return;
    const base = root.dataset.base;
    const dlgForm = document.getElementById('dlgForm');
    const dlgDel  = document.getElementById('dlgDelete');
    const form    = document.getElementById('formEksemplar');
    const fBuku   = document.getElementById('fBuku');
    const fRak    = document.getElementById('fRak');
    const fBarcode= document.getElementById('fBarcode');
    const fKondisi= document.getElementById('fKondisi');
    const fStatus = document.getElementById('fStatus');

    function setMode(mode, id) {
        const edit = mode === 'edit';
        form.action = edit ? base + '/' + id : base;
        document.getElementById('fMethod').value = edit ? 'PUT' : 'POST';
        document.getElementById('fMode').value = mode;
        document.getElementById('fId').value = id || '';
        document.getElementById('fTitle').textContent = edit ? 'Edit Eksemplar Buku' : 'Tambah Eksemplar Baru';
        document.getElementById('fSubmit').textContent = edit ? 'Simpan perubahan' : 'Simpan eksemplar';
    }

    function openForm(mode, id, buku_id, rak_id, barcode, kondisi, status) {
        setMode(mode, id);
        fBuku.value = buku_id || '';
        fRak.value = rak_id || '';
        fBarcode.value = barcode || '';
        fKondisi.value = kondisi || 'baik';
        fStatus.value = status || 'tersedia';

        fBarcode.classList.remove('is-invalid');
        form.querySelectorAll('.kt-error').forEach(e => e.remove());
        dlgForm.showModal();
        fBarcode.focus();
    }

    document.addEventListener('click', e => {
        const b = e.target.closest('[data-open], [data-close]');
        if (!b) return;
        if (b.hasAttribute('data-close')) return b.closest('dialog').close();

        const { open, id, buku_id, rak_id, barcode, kondisi, status, nama } = b.dataset;
        if (open === 'create') openForm('create');
        if (open === 'edit')   openForm('edit', id, buku_id, rak_id, barcode, kondisi, status);
        if (open === 'delete') {
            document.getElementById('formDelete').action = base + '/' + id;
            document.getElementById('delText').textContent = 'Eksemplar dengan barcode "' + nama + '" akan dihapus permanen.';
            dlgDel.showModal();
        }
    });

    [dlgForm, dlgDel].forEach(d => d.addEventListener('click', e => { if (e.target === d) d.close(); }));

    if (root.dataset.hasErrors === '1') {
        setMode(root.dataset.oldMode, root.dataset.oldId);
        dlgForm.showModal();
    }
})();
</script>
@endsection