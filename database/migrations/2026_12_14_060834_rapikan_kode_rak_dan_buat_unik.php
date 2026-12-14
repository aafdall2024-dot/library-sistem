<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $rows = DB::table('rak')->orderBy('id')->get();

            // Tahap 1: pindahkan semua kode ke nilai sementara supaya tidak bentrok
            foreach ($rows as $r) {
                DB::table('rak')->where('id', $r->id)->update([
                    'kode_rak' => 'TMP-' . $r->id,
                ]);
            }

            // Tahap 2: isi kode baru sesuai format RAK-XXX-NN
            $counter = [];
            foreach ($rows as $r) {
                $kata = preg_split('/\s+/', trim(Str::ascii($r->nama_rak)), -1, PREG_SPLIT_NO_EMPTY);
                if (count($kata) > 1 && strtolower($kata[0]) === 'rak') {
                    array_shift($kata);
                }
                $p = str_pad(
                    strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', implode('', $kata)), 0, 3)),
                    3,
                    'X'
                );

                $counter[$p] = ($counter[$p] ?? 0) + 1;

                DB::table('rak')->where('id', $r->id)->update([
                    'kode_rak' => 'RAK-' . $p . '-' . str_pad($counter[$p], 2, '0', STR_PAD_LEFT),
                ]);
            }
        });
    }

    public function down(): void
    {
        // Kode lama tidak bisa dikembalikan; sengaja dikosongkan.
    }
};