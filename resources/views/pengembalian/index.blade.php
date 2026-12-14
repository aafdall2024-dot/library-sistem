@extends('layouts.app')

@section('title', 'Pengembalian Buku — Library Sistem')

@section('content')
<div class="max-w-7xl w-full mx-auto pb-12 space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900">Pengembalian Buku</h3>
        <p class="text-sm text-slate-500">Proses pengembalian dan lihat riwayat buku yang sudah kembali.</p>
    </div>

    @if(session('success'))
    <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <!-- Belum dikembalikan -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h4 class="text-sm font-bold text-slate-900">Menunggu pengembalian</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                @forelse($belumKembali as $b)
                    @php
                        $telat = \Carbon\Carbon::parse($b->tanggal_jatuh_tempo)->lt(today());
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-indigo-700">{{ $b->kode_transaksi }}</td>
                        <td class="py-3.5 px-5">
                            <p class="font-semibold text-slate-900">{{ $b->nama_anggota }}</p>
                            <p class="text-xs text-slate-500">{{ $b->nomor_kartu_anggota }}</p>
                        </td>
                        <td class="py-3.5 px-5 text-slate-600">
                            Jatuh tempo {{ \Carbon\Carbon::parse($b->tanggal_jatuh_tempo)->locale('id')->translatedFormat('d M Y') }}
                            @if($telat)<span class="ml-2 px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">Terlambat</span>@endif
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <a href="{{ route('peminjaman.kembali.form', $b->id) }}"
                               class="inline-flex rounded-lg bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition">Kembalikan</a>
                        </td>
                    </tr>
                @empty
                    <tr><td class="py-10 text-center text-sm text-slate-500">Semua buku sudah dikembalikan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Riwayat -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <form method="GET" class="px-5 py-4 border-b border-slate-200 flex gap-3 items-center">
            <div class="relative flex-1 max-w-sm">
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari kode, nama, atau nomor kartu anggota" aria-label="Cari pengembalian"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
            </div>
            <button type="submit" class="rounded-lg bg-slate-100 hover:bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-800">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-medium text-slate-500">
                        <th class="py-3 px-5">Kode pengembalian</th>
                        <th class="py-3 px-5">Transaksi</th>
                        <th class="py-3 px-5">Anggota</th>
                        <th class="py-3 px-5">Buku</th>
                        <th class="py-3 px-5">Tgl kembali</th>
                        <th class="py-3 px-5">Petugas</th>
                        <th class="py-3 px-5">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($riwayat as $r)
                    @php $dn = $denda[$r->loan_id] ?? null; @endphp
                    <tr class="hover:bg-slate-50/70 align-top">
                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-indigo-700">{{ $r->code_pengembalian }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs text-slate-600">{{ $r->kode_transaksi }}</td>
                        <td class="py-3.5 px-5">
                            <p class="font-semibold text-slate-900">{{ $r->nama_anggota }}</p>
                            <p class="text-xs text-slate-500">{{ $r->nomor_kartu_anggota }}</p>
                        </td>
                        <td class="py-3.5 px-5">
                            <ul class="space-y-1">
                                @foreach($detail[$r->loan_id] ?? [] as $d)
                                <li class="flex items-center gap-2">
                                    <span class="text-slate-800">{{ $d->judul }}</span>
                                    <span class="font-mono text-[11px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded">{{ $d->kode_barcode }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ \Carbon\Carbon::parse($r->tanggal_kembali)->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="py-3.5 px-5 text-slate-600">{{ $r->nama_petugas ?? '-' }}</td>
                        <td class="py-3.5 px-5">
                            @if($dn)
                                <p class="text-xs {{ $dn->status === 'LUNAS' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    Rp {{ number_format($dn->jumlah_denda, 0, ',', '.') }} · {{ $dn->status === 'LUNAS' ? 'Lunas' : 'Belum bayar' }}
                                </p>
                                @if($dn->status === 'BELUM_BAYAR')
                                <form method="POST" action="{{ route('peminjaman.denda.lunas', $r->loan_id) }}" class="mt-1.5">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Tandai lunas</button>
                                </form>
                                @endif
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-14 text-center">
                            <p class="font-semibold text-slate-900">{{ $q ? 'Pengembalian tidak ditemukan' : 'Belum ada pengembalian' }}</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($riwayat->hasPages())
        <div class="px-5 py-4 border-t border-slate-200">{{ $riwayat->links() }}</div>
        @endif
    </section>
</div>
@endsection