<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Penyuluh;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class LembagaController extends Controller
{
    public function index()
    {
        $lembagas = Lembaga::with(['penyuluh.user', 'user', 'kelompokUsahas'])->get();
        $penyuluhs = Penyuluh::with('user')->get();

        return view('admin.index_lembaga', compact('lembagas', 'penyuluhs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lembaga'  => [
                'required',
                'string',
                'max:200',
                function ($attribute, $value, $fail) {
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = \App\Models\Lembaga::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_lembaga, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])->exists();
                    if ($exists) {
                        $fail('Nama lembaga sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
            'nama_pengelola' => 'nullable|string|max:100',
            'kode_lembaga'  => [
                'required',
                'string',
                'max:5',
                'unique:lembaga,kode_lembaga',
                function ($attribute, $value, $fail) {
                    if (\App\Models\Penyuluh::where('kode_penyuluh', strtoupper($value))->exists()) {
                        $fail('Kode lembaga tidak boleh sama dengan kode penyuluh.');
                    }
                }
            ],
            'nip_penyuluh'  => 'required|exists:penyuluh,nip_penyuluh',
            'SK_penetapan'  => [
                'required',
                'string',
                'max:50',
                'unique:lembaga,SK_penetapan',
            ],
            'email'         => 'required|string|email|max:100|unique:user',
            'password'      => 'required|string|min:6|confirmed',
            'contact_person'=> 'nullable|numeric|digits_between:10,15',
        ], [
            'nama_lembaga.unique'     => 'Nama lembaga sudah terdaftar.',
            'kode_lembaga.unique'     => 'Kode lembaga sudah terdaftar.',
            'SK_penetapan.unique'     => 'SK penetapan sudah terdaftar.',
            'email.required'          => 'Email wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Email sudah terdaftar.',
            'password.required'       => 'Password wajib diisi.',
            'password.min'            => 'Password minimal harus 6 karakter.',
            'password.confirmed'      => 'Konfirmasi password tidak cocok.',
            'contact_person.numeric'  => 'Nomor HP hanya boleh berisi angka.',
        ]);

        DB::beginTransaction();
        try {
            // Cari penyuluh yang dipilih
            $penyuluh = Penyuluh::where('nip_penyuluh', $request->nip_penyuluh)->firstOrFail();
            
            // Buat User untuk Lembaga
            $role = Role::where('role_name', 'Lembaga')->first();
            $namaUser = $request->filled('nama_pengelola') ? $request->nama_pengelola : $request->nama_lembaga;
            $user = User::create([
                'nama' => $namaUser,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $role->role_id,
                'contact_person' => $request->contact_person,
            ]);

            Lembaga::create([
                'nama_lembaga' => $request->nama_lembaga,
                'kode_lembaga' => strtoupper($request->kode_lembaga),
                'nip_penyuluh' => $request->nip_penyuluh,
                'user_id'      => $user->user_id,
                'SK_penetapan' => $request->SK_penetapan,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Lembaga berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal menambahkan lembaga: ' . $e->getMessage()])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $lembaga = Lembaga::findOrFail($id);

        $request->validate([
            'nama_lembaga'  => [
                'required',
                'string',
                'max:200',
                function ($attribute, $value, $fail) use ($id) {
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = \App\Models\Lembaga::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_lembaga, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])
                        ->where('lembaga_id', '!=', $id)
                        ->exists();
                    if ($exists) {
                        $fail('Nama lembaga sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
            'nama_pengelola' => 'nullable|string|max:100',
            'kode_lembaga'  => [
                'required',
                'string',
                'max:5',
                'unique:lembaga,kode_lembaga,' . $id . ',lembaga_id',
                function ($attribute, $value, $fail) {
                    if (\App\Models\Penyuluh::where('kode_penyuluh', strtoupper($value))->exists()) {
                        $fail('Kode lembaga tidak boleh sama dengan kode penyuluh.');
                    }
                }
            ],
            'nip_penyuluh'  => 'required|exists:penyuluh,nip_penyuluh',
            'SK_penetapan'  => [
                'required',
                'string',
                'max:50',
                'unique:lembaga,SK_penetapan,' . $id . ',lembaga_id',
            ],
            'email'         => 'required|string|email|max:100|unique:user,email,' . ($lembaga->user_id ?? 'NULL') . ',user_id',
            'contact_person'=> 'nullable|numeric|digits_between:10,15',
        ], [
            'nama_lembaga.unique'  => 'Nama lembaga sudah terdaftar.',
            'kode_lembaga.unique'  => 'Kode lembaga sudah terdaftar.',
            'SK_penetapan.unique'  => 'SK penetapan sudah terdaftar.',
            'email.required'       => 'Email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'email.unique'         => 'Email sudah terdaftar.',
            'contact_person.numeric' => 'Nomor HP hanya boleh berisi angka.',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed'
            ], [
                'password.min'       => 'Password minimal harus 6 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ]);
        }

        DB::beginTransaction();
        try {
            $penyuluh = Penyuluh::where('nip_penyuluh', $request->nip_penyuluh)->firstOrFail();
            $namaUser = $request->filled('nama_pengelola') ? $request->nama_pengelola : $request->nama_lembaga;

            // Update user if exists
            if ($lembaga->user_id) {
                $user = User::find($lembaga->user_id);
                if ($user) {
                    $userData = [
                        'nama' => $namaUser,
                        'email' => $request->email,
                        'contact_person' => $request->contact_person,
                    ];
                    if ($request->filled('password')) {
                        $userData['password'] = Hash::make($request->password);
                    }
                    $user->update($userData);
                }
            } else {
                // Buat user baru jika belum ada (untuk data lama)
                $role = Role::where('role_name', 'Lembaga')->first();
                $user = User::create([
                    'nama' => $namaUser,
                    'email' => $request->email,
                    'password' => Hash::make($request->password ?? '123456'),
                    'role_id' => $role->role_id,
                    'contact_person' => $request->contact_person,
                ]);
                $lembaga->user_id = $user->user_id;
            }

            $lembaga->update([
                'nama_lembaga' => $request->nama_lembaga,
                'kode_lembaga' => strtoupper($request->kode_lembaga),
                'nip_penyuluh' => $request->nip_penyuluh,
                'SK_penetapan' => $request->SK_penetapan,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Lembaga berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui lembaga: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $lembaga = Lembaga::findOrFail($id);
        $userId = $lembaga->user_id;
        $lembaga->delete();

        // Hapus juga akun usernya jika ada (agar tidak jadi yatim piatu)
        if ($userId) {
            $user = User::find($userId);
            // Pastikan user ini role-nya lembaga, kalau penyuluh (sisa bug lama) jangan dihapus
            if ($user && $user->role && $user->role->role_name === 'Lembaga') {
                $user->delete();
            }
        }

        return redirect()->back()->with('success', 'Lembaga beserta akunnya berhasil dihapus');
    }
}
