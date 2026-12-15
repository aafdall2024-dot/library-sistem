<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BerkasDigitalController extends Controller
{
    // Batas unggah langsung (MB). File lebih besar dari ini dimasukkan sebagai link.
    // Kalau diubah, ubah juga data-batas-mb di view.
    private const BATAS_UPLOAD_MB = 20;

    private const FORMAT_BOLEH = ['pdf', 'epub', 'mobi'];

    public function index(Request $request)
    {
        $q = $request->input('q');

        // Mengambil data berkas digital beserta judul buku
        $berkasList = DB::table('berkas_digital')
            ->join('buku', 'berkas_digital.buku_id', '=', 'buku.id')
            ->select(
                'berkas_digital.*',
                'buku.judul as judul_buku'
            )
            ->when($q, function ($query, $q) {
                // Dikelompokkan supaya orWhere tidak merusak kondisi lain
                return $query->where(function ($sub) use ($q) {
                    $sub->where('buku.judul', 'like', '%' . $q . '%')
                        ->orWhere('berkas_digital.lokasi_berkas', 'like', '%' . $q . '%')
                        ->orWhere('berkas_digital.file_format', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('berkas_digital.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Data buku untuk dropdown di Modal
        $bukuList = DB::table('buku')->select('id', 'judul')->get();

        return view('berkas-digital.index', [
            'berkasList' => $berkasList,
            'bukuList'   => $bukuList,
            'q'          => $q,
            'batasMb'    => self::BATAS_UPLOAD_MB,
        ]);
    }

    public function store(Request $request)
    {
        $sumber = $this->sumber($request);
        $request->validate($this->rules($sumber, true), $this->messages());

        if ($sumber === 'link') {
            $lokasi = trim($request->input('link_berkas'));

            if (!$this->hostAman($lokasi)) {
                return back()->withInput()->withErrors(['link_berkas' => 'Link tidak diizinkan.']);
            }

            // Format & ukuran dihitung otomatis dari link
            $info         = $this->analisisLink($lokasi);
            $fileFormat   = $info['format'];
            $ukuranBerkas = $info['ukuran'];
            $kunciError   = 'link_berkas';
        } else {
            $file         = $request->file('lokasi_berkas');
            $fileFormat   = strtolower($file->getClientOriginalExtension());
            $ukuranBerkas = round($file->getSize() / (1024 * 1024), 2);
            $lokasi       = null; // diisi setelah file dipindahkan
            $kunciError   = 'lokasi_berkas';
        }

        // Satu buku hanya boleh punya satu berkas per format
        if ($this->sudahAda($request->buku_id, $fileFormat)) {
            return back()->withInput()->withErrors([
                $kunciError => 'Buku ini sudah punya berkas ' . strtoupper($fileFormat) . '. Gunakan Edit untuk menggantinya.',
            ]);
        }

        if ($sumber === 'file') {
            $lokasi = $this->simpanFile($request->file('lokasi_berkas'));
        }

        DB::table('berkas_digital')->insert([
            'buku_id'       => $request->buku_id,
            'file_format'   => $fileFormat,
            'ukuran_berkas' => $ukuranBerkas,
            'lokasi_berkas' => $lokasi,
            'created_at'    => now(),
        ]);

        return redirect()->route('file-digital.index')->with(
            'success',
            $sumber === 'link' ? 'Link berkas digital berhasil disimpan!' : 'Berkas digital berhasil diunggah!'
        );
    }

    public function update(Request $request, $id)
    {
        $sumber = $this->sumber($request);
        $request->validate($this->rules($sumber, false), $this->messages());

        $berkasLama = DB::table('berkas_digital')->where('id', $id)->first();
        abort_if(!$berkasLama, 404);

        $adaFileBaru = $sumber === 'file' && $request->hasFile('lokasi_berkas');
        $adaLinkBaru = $sumber === 'link' && filled($request->input('link_berkas'));

        // Format akhir: dari file/link baru kalau ada, kalau tidak pakai format lama
        $infoLink = null;
        if ($adaFileBaru) {
            $formatAkhir = strtolower($request->file('lokasi_berkas')->getClientOriginalExtension());
        } elseif ($adaLinkBaru) {
            $linkBaru = trim($request->input('link_berkas'));

            if (!$this->hostAman($linkBaru)) {
                return back()->withInput()->withErrors(['link_berkas' => 'Link tidak diizinkan.']);
            }

            $infoLink    = $this->analisisLink($linkBaru);
            $formatAkhir = $infoLink['format'];
        } else {
            $formatAkhir = $berkasLama->file_format;
        }

        // Satu buku hanya boleh punya satu berkas per format (berkas ini dikecualikan)
        if ($this->sudahAda($request->buku_id, $formatAkhir, $id)) {
            $kunci = $adaFileBaru ? 'lokasi_berkas' : ($adaLinkBaru ? 'link_berkas' : 'buku_id');

            return back()->withInput()->withErrors([
                $kunci => 'Buku ini sudah punya berkas ' . strtoupper($formatAkhir) . '.',
            ]);
        }

        $dataUpdate = [
            'buku_id' => $request->buku_id,
        ];

        if ($adaFileBaru) {
            $file = $request->file('lokasi_berkas');

            $dataUpdate['file_format']   = $formatAkhir;
            $dataUpdate['ukuran_berkas'] = round($file->getSize() / (1024 * 1024), 2);
            $dataUpdate['lokasi_berkas'] = $this->simpanFile($file);

            $this->hapusFileLokal($berkasLama->lokasi_berkas);
        } elseif ($adaLinkBaru) {
            $dataUpdate['file_format']   = $formatAkhir;
            $dataUpdate['ukuran_berkas'] = $infoLink['ukuran'];
            $dataUpdate['lokasi_berkas'] = $linkBaru;

            // Berkas lama yang berupa file lokal tidak dipakai lagi
            $this->hapusFileLokal($berkasLama->lokasi_berkas);
        }

        DB::table('berkas_digital')->where('id', $id)->update($dataUpdate);

        return redirect()->route('file-digital.index')->with('success', 'Data berkas digital berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $berkas = DB::table('berkas_digital')->where('id', $id)->first();

        if ($berkas) {
            $this->hapusFileLokal($berkas->lokasi_berkas);
        }

        DB::table('berkas_digital')->where('id', $id)->delete();

        return redirect()->route('file-digital.index')->with('success', 'Berkas digital berhasil dihapus!');
    }

    /**
     * Baca format & ukuran file dari link (dilakukan di server karena browser dibatasi CORS).
     * Google Drive memakai API resmi (paling akurat). Link lain memakai HEAD / Range.
     * Kalau tidak terbaca: format default 'pdf', ukuran 0 (tampil "-").
     */
    private function analisisLink(string $link): array
    {
        // 1) Google Drive: pakai Drive API kalau API key tersedia
        if ($id = $this->driveId($link)) {
            $info = $this->infoDriveApi($id, $link);
            if ($info) {
                return $info;
            }
        }

        // 2) Link lain (atau Drive tanpa API key): baca header HTTP
        $url   = $this->urlLangsung($link);
        $opsi  = ['allow_redirects' => ['max' => 5], 'stream' => true];
        $bytes = 0;
        $tipe  = '';
        $disposition = null;

        try {
            // Coba HEAD dulu
            $res   = Http::timeout(10)->withOptions($opsi)->head($url);
            $bytes = (int) $res->header('Content-Length');

            // Fallback: minta 1 byte saja, total ukuran ada di Content-Range
            if (!$res->successful() || $bytes <= 0) {
                $res = Http::timeout(10)->withHeaders(['Range' => 'bytes=0-0'])
                    ->withOptions($opsi)->get($url);

                if (preg_match('#/(\d+)$#', (string) $res->header('Content-Range'), $m)) {
                    $bytes = (int) $m[1];
                } else {
                    $bytes = (int) $res->header('Content-Length');
                }
            }

            $tipe        = strtolower((string) $res->header('Content-Type'));
            $disposition = $res->header('Content-Disposition');
        } catch (\Throwable $e) {
            Log::warning('analisisLink gagal: ' . $e->getMessage());
        }

        // Halaman HTML (bukan file) = ukuran tidak valid
        if (str_contains($tipe, 'text/html')) {
            $bytes = 0;
            $tipe  = '';
        }

        return [
            'format' => $this->deteksiFormat($disposition, $url, $tipe) ?? 'pdf',
            'ukuran' => $bytes > 0 ? round($bytes / (1024 * 1024), 2) : 0,
        ];
    }

    /** Ambil ID file dari link Google Drive / Docs, atau null kalau bukan Google. */
    private function driveId(string $link): ?string
    {
        $host = strtolower(parse_url($link, PHP_URL_HOST) ?? '');

        if (!str_contains($host, 'drive.google.com') && !str_contains($host, 'docs.google.com')) {
            return null;
        }

        if (preg_match('#/d/([a-zA-Z0-9_-]+)#', $link, $m) || preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $link, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * Ambil nama, ukuran, dan tipe file dari Google Drive API v3.
     * Butuh GOOGLE_DRIVE_API_KEY di .env, dan file dibagikan "Siapa saja yang memiliki link".
     */
    private function infoDriveApi(string $id, string $link): ?array
    {
        $key = config('services.google_drive.key');
        if (!$key) {
            return null;
        }

        // File Drive lama butuh resourcekey agar bisa dibaca
        parse_str(parse_url($link, PHP_URL_QUERY) ?? '', $query);
        $headers = isset($query['resourcekey'])
            ? ['X-Goog-Drive-Resource-Keys' => $id . '/' . $query['resourcekey']]
            : [];

        try {
            $res = Http::timeout(10)
                ->withHeaders($headers)
                ->get('https://www.googleapis.com/drive/v3/files/' . $id, [
                    'fields'            => 'name,size,mimeType',
                    'supportsAllDrives' => 'true',
                    'key'               => $key,
                ]);

            if (!$res->successful()) {
                Log::warning('Drive API menolak: ' . $res->status() . ' ' . $res->body());
                return null;
            }

            $d     = $res->json();
            $bytes = (int) ($d['size'] ?? 0);
            $ext   = strtolower(pathinfo($d['name'] ?? '', PATHINFO_EXTENSION));

            if (in_array($ext, self::FORMAT_BOLEH, true)) {
                $format = $ext;
            } else {
                $mime   = strtolower($d['mimeType'] ?? '');
                $format = match (true) {
                    str_contains($mime, 'epub')       => 'epub',
                    str_contains($mime, 'mobipocket') => 'mobi',
                    default                           => 'pdf',
                };
            }

            return [
                'format' => $format,
                'ukuran' => $bytes > 0 ? round($bytes / (1024 * 1024), 2) : 0,
            ];
        } catch (\Throwable $e) {
            Log::warning('Drive API error: ' . $e->getMessage());
            return null;
        }
    }

    /** Ubah link share Google Drive / Dropbox jadi link unduh langsung. */
    private function urlLangsung(string $link): string
    {
        $host = strtolower(parse_url($link, PHP_URL_HOST) ?? '');

        if ($id = $this->driveId($link)) {
            $url = 'https://drive.google.com/uc?export=download&confirm=t&id=' . $id;

            // Pertahankan resourcekey supaya file Drive lama tetap bisa diakses
            parse_str(parse_url($link, PHP_URL_QUERY) ?? '', $query);
            if (!empty($query['resourcekey'])) {
                $url .= '&resourcekey=' . urlencode($query['resourcekey']);
            }

            return $url;
        }

        if (str_contains($host, 'dropbox.com')) {
            $link = preg_replace('/([?&])dl=0/', '$1dl=1', $link);
            return str_contains($link, 'dl=1') ? $link : $link . (str_contains($link, '?') ? '&' : '?') . 'dl=1';
        }

        return $link;
    }

    /** Format dari nama file (Content-Disposition), ekstensi URL, lalu Content-Type. */
    private function deteksiFormat(?string $disposition, string $url, string $tipe): ?string
    {
        if ($disposition && preg_match('/filename\*?=(?:UTF-8\'\')?"?([^";]+)"?/i', $disposition, $m)) {
            $ext = strtolower(pathinfo(urldecode($m[1]), PATHINFO_EXTENSION));
            if (in_array($ext, self::FORMAT_BOLEH, true)) return $ext;
        }

        $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
        if (in_array($ext, self::FORMAT_BOLEH, true)) return $ext;

        return match (true) {
            str_contains($tipe, 'application/pdf') => 'pdf',
            str_contains($tipe, 'epub')            => 'epub',
            str_contains($tipe, 'mobipocket')      => 'mobi',
            default                                => null,
        };
    }

    /** Cegah server dipakai untuk mengakses jaringan internal (SSRF). */
    private function hostAman(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (!$host) return false;

        $ip = gethostbyname($host);

        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;
    }

    /**
     * Sumber berkas yang dipilih di form: 'file' (unggah langsung) atau 'link'.
     */
    private function sumber(Request $request): string
    {
        return $request->input('sumber') === 'link' ? 'link' : 'file';
    }

    /**
     * Pindahkan file unggahan ke public/uploads/files, kembalikan path relatifnya.
     */
    private function simpanFile($file): string
    {
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads/files'), $filename);

        return 'uploads/files/' . $filename;
    }

    /**
     * Hapus berkas fisik hanya kalau lokasinya file lokal (bukan link).
     */
    private function hapusFileLokal(?string $lokasi): void
    {
        if (!$lokasi || Str::startsWith($lokasi, ['http://', 'https://'])) {
            return;
        }

        if (file_exists(public_path($lokasi))) {
            @unlink(public_path($lokasi));
        }
    }

    /**
     * Cek apakah buku sudah punya berkas dengan format yang sama.
     * $kecualiId dipakai saat edit supaya berkas yang sedang diedit tidak dihitung.
     */
    private function sudahAda($bukuId, string $format, $kecualiId = null): bool
    {
        return DB::table('berkas_digital')
            ->where('buku_id', $bukuId)
            ->where('file_format', $format)
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->exists();
    }

    /**
     * Aturan validasi. Isian wajib saat tambah, opsional saat edit.
     */
    private function rules(string $sumber, bool $wajib): array
    {
        $rules = [
            'sumber'  => ['required', 'in:file,link'],
            'buku_id' => ['required', 'exists:buku,id'],
        ];

        if ($sumber === 'link') {
            $rules['link_berkas'] = [$wajib ? 'required' : 'nullable', 'url', 'starts_with:http://,https://', 'max:255'];
        } else {
            $rules['lokasi_berkas'] = [
                $wajib ? 'required' : 'nullable',
                'file', 'mimes:pdf,epub,mobi', 'max:' . (self::BATAS_UPLOAD_MB * 1024),
            ];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'buku_id.required'          => 'Judul buku wajib dipilih.',
            'buku_id.exists'            => 'Buku yang dipilih tidak valid.',
            'lokasi_berkas.required'    => 'File berkas digital wajib diunggah.',
            'lokasi_berkas.file'        => 'Berkas yang diunggah tidak valid.',
            'lokasi_berkas.uploaded'    => 'Berkas gagal diunggah. Ukurannya mungkin melebihi batas server. Gunakan link untuk file besar.',
            'lokasi_berkas.mimes'       => 'Format file harus berjenis PDF, EPUB, atau MOBI.',
            'lokasi_berkas.max'         => 'Ukuran berkas maksimal ' . self::BATAS_UPLOAD_MB . ' MB. Untuk file lebih besar, gunakan link.',
            'link_berkas.required'      => 'Link berkas wajib diisi.',
            'link_berkas.url'           => 'Link tidak valid. Contoh: https://drive.google.com/...',
            'link_berkas.starts_with'   => 'Link harus diawali http:// atau https://.',
            'link_berkas.max'           => 'Link terlalu panjang (maksimal 255 karakter).',
        ];
    }
}