@extends('layouts.app')

@section('title', 'Riwayat Aktivitas — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    
    <!-- Header Page -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Riwayat Aktivitas Peminjaman</h3>
            <p class="text-sm text-slate-500">Log sirkulasi dan aktivitas peminjaman buku oleh anggota secara real-time.</p>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <h4 class="font-bold text-slate-800 text-xs tracking-wider uppercase">Tabel Log Aktivitas peminjaman</h4>
            
            <!-- Form Pencarian -->
            <form action="{{ route('riwayat-aktivitas.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari buku atau nama..." class="px-4 py-2 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full sm:w-64">
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-4 px-6">No</th>
                        <th class="py-4 px-6">Waktu / Tanggal</th>
                        <th class="py-4 px-6">Pengguna</th>
                        <th class="py-4 px-6">Judul Buku</th>
                        <th class="py-4 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($riwayatList ?? [] as $log)
                    <tr class="hover:bg-slate-50/50 transition-all">
                        <td class="py-4 px-6 font-semibold text-indigo-600">{{ $loop->iteration }}</td>
                        <td class="py-4 px-6 text-slate-500 text-xs font-medium">
                            {{ $log->created_at ?? 'Baru saja' }}
                        </td>
                        <td class="py-4 px-6 font-bold text-slate-900">
                            {{ $log->nama_pengguna ?? 'Anggota Sistem' }}
                        </td>
                        <td class="py-4 px-6 text-slate-700 font-medium">
                            {{ $log->judul_buku ?? 'Buku Perpustakaan' }}
                        </td>
                        <td class="py-4 px-6">
                            @if(isset($log->status) && $log->status == 'dipinjam')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-600 border border-amber-500/30">Dipinjam</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-600 border border-emerald-500/30">Selesai / Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p>Belum ada catatan riwayat aktivitas peminjaman.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($riwayatList, 'hasPages') && $riwayatList->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $riwayatList->links() }}
        </div>
        @endif
    </div>

</div>
@endsection