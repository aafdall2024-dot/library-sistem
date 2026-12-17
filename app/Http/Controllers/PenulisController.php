<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenulisController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));

        $penulis = DB::table('penulis')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_penulis', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('no_telepon', 'like', "%{$q}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('penulis.index', compact('penulis', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules($request), $this->messages());

        DB::table('penulis')->insert($this->data($request) + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('penulis.index')->with('success', 'Penulis berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->rules($request, $id), $this->messages());

        DB::table('penulis')->where('id', $id)->update($this->data($request) + [
            'updated_at' => now(),
        ]);

        return redirect()->route('penulis.index')->with('success', 'Data penulis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('penulis')->where('id', $id)->delete();

        return redirect()->route('penulis.index')->with('success', 'Penulis berhasil dihapus.');
    }

    private function data(Request $request): array
    {
        return [
            'nama_penulis' => $request->nama_penulis,
            'email'        => $request->input('email') ?: null,
            'no_telepon'   => $request->input('no_telepon') ?: null,
        ];
    }

    /**
     * Aturan validasi (dipakai store & update).
     * Nama boleh sama, asalkan email atau no. telepon diisi sebagai pembeda.
     */
    private function rules(Request $request, $id = null): array
    {
        $namaKembar = DB::table('penulis')
            ->where('nama_penulis', $request->input('nama_penulis'))
            ->when($id, fn($query) => $query->where('id', '!=', $id))
            ->exists();

        $abaikan = $id ? ',' . $id : '';

        $email = ['nullable', 'email', 'max:100', 'unique:penulis,email' . $abaikan];
        if ($namaKembar) {
            $email[] = 'required_without:no_telepon';
        }

        return [
            'nama_penulis' => ['required', 'string', 'max:100'],
            'email'        => $email,
            'no_telepon'   => ['nullable', 'string', 'regex:/^\+?[0-9][0-9\s\-]{7,18}$/', 'unique:penulis,no_telepon' . $abaikan],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_penulis.required'  => 'Nama penulis wajib diisi.',
            'nama_penulis.string'    => 'Nama penulis harus berupa teks.',
            'nama_penulis.max'       => 'Nama penulis maksimal 100 karakter.',
            'email.email'            => 'Format email tidak valid.',
            'email.max'              => 'Email maksimal 100 karakter.',
            'email.unique'           => 'Email sudah dipakai penulis lain.',
            'email.required_without' => 'Nama ini sudah ada. Isi email atau no. telepon sebagai pembeda.',
            'no_telepon.regex'       => 'No. telepon harus 8 digit',
            'no_telepon.unique'      => 'No. telepon sudah dipakai penulis lain.',
        ];
    }
}