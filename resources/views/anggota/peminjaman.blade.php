@extends('layouts.anggota')

@section('title', 'Peminjaman Saya')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Peminjaman Saya</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau daftar buku yang sedang kamu pinjam dan riwayat peminjamanmu.</p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if(!empty($peminjamanList) && count($peminjamanList) > 0)
            <div class="divide-y divide-slate-100">
                @foreach($peminjamanList as $p)
                    <div class="p-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-slate-900">
                                {{ $p->kode_transaksi ?? ('Transaksi #' . $p->id) }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Status: {{ $p->status ?? '-' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-14 text-center">
                <p class="font-bold text-slate-800">Belum ada riwayat peminjaman</p>
                <p class="text-sm text-slate-400 mt-1">Buku yang kamu pinjam dari katalog akan muncul di sini.</p>
            </div>
        @endif
    </div>
</div>
@endsection