<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AnggotaProfileController extends Controller
{
    public function show(Request $request)
    {
        // Ganti nama view ini kalau file profilmu ada di folder lain
        return view('admin.profile', [
            'user'   => $request->user(),
            'layout' => 'layouts.anggota', // samakan dengan nama layout anggota
            'judul'  => 'Profil Anggota',
            'rute'   => 'anggota.profile',
            'label'  => 'Anggota',
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'  => ['nullable', 'string', 'max:20'],
            'photo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        foreach (['photo', 'banner'] as $kolom) {
            unset($data[$kolom]);

            if ($request->hasFile($kolom) || $request->boolean("remove_$kolom")) {
                if ($user->$kolom) {
                    Storage::disk('public')->delete($user->$kolom);
                }
                $data[$kolom] = $request->file($kolom)?->store($kolom, 'public');
            }
        }

        $user->forceFill($data)->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->forceFill(['password' => $data['password']])->save();

        return back()->with('success', 'Password berhasil diubah.');
    }
}