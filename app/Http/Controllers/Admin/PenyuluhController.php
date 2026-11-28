<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Penyuluh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PenyuluhController extends Controller
{
    public function index()
    {
        $users = User::with('penyuluh', 'role')
            ->whereHas('role', function ($query) {
                $query->where('role_name', 'Penyuluh');
            })
            ->get();

        return view('admin.index_penyuluh', compact('users'));
    }

    public function store(Request $request)
    {
        $role = Role::where('role_name', 'Penyuluh')->first();

        $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|string|email|max:100|unique:user',
            'password'      => 'required|string|min:8|confirmed',
            'foto_profile'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nip_penyuluh'  => 'required|numeric|digits:18|unique:penyuluh,nip_penyuluh',
            'kode_penyuluh' => [
                'required',
                'string',
                'max:5',
                'unique:penyuluh,kode_penyuluh',
                function ($attribute, $value, $fail) {
                    if (\App\Models\Lembaga::where('kode_lembaga', strtoupper($value))->exists()) {
                        $fail('Kode penyuluh tidak boleh sama dengan kode lembaga.');
                    }
                }
            ],
            'jabatan'       => 'required|in:Pemula,Terampil,Mahir,Penyelia,Ahli Pertama,Ahli Muda,Ahli Madya,Ahli Utama',
            'contact_person'=> 'nullable|numeric|digits_between:10,15',
        ], [
            'nama.required'          => 'Nama lengkap wajib diisi.',
            'nama.max'               => 'Nama lengkap maksimal 100 karakter.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.max'              => 'Email maksimal 100 karakter.',
            'email.unique'           => 'Email sudah terdaftar.',
            'password.required'      => 'Password wajib diisi.',
            'password.min'           => 'Password minimal harus 8 karakter.',
            'password.confirmed'     => 'Konfirmasi password tidak sesuai.',
            'foto_profile.image'     => 'Foto profil harus berupa gambar.',
            'foto_profile.mimes'     => 'Foto profil harus berformat: jpg, jpeg, png, webp.',
            'foto_profile.max'       => 'Ukuran foto profil maksimal 2MB.',
            'nip_penyuluh.required'  => 'NIP wajib diisi.',
            'nip_penyuluh.numeric'   => 'NIP hanya boleh berisi angka.',
            'nip_penyuluh.digits'    => 'NIP harus berisi tepat 18 angka.',
            'nip_penyuluh.unique'    => 'NIP sudah terdaftar.',
            'kode_penyuluh.required' => 'Kode penyuluh wajib diisi.',
            'kode_penyuluh.max'      => 'Kode penyuluh maksimal 5 karakter.',
            'kode_penyuluh.unique'   => 'Kode penyuluh sudah terdaftar.',
            'jabatan.required'       => 'Jabatan wajib diisi.',
            'contact_person.numeric' => 'Nomor HP hanya boleh berisi angka.',
            'contact_person.digits_between' => 'Nomor HP harus berisi antara 10 sampai 15 angka.',
        ]);

        DB::beginTransaction();
        try {
            $fotoPath = null;
            if ($request->hasFile('foto_profile')) {
                $fotoPath = $request->file('foto_profile')->store('foto_profile', 'public');
            }

            $user = User::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $role->role_id,
                'foto_profile' => $fotoPath,
                'contact_person' => $request->contact_person,
            ]);

            Penyuluh::create([
                'nip_penyuluh'  => $request->nip_penyuluh,
                'user_id'       => $user->user_id,
                'kode_penyuluh' => $request->kode_penyuluh,
                'jabatan'       => $request->jabatan,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Penyuluh berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            return redirect()->back()->withErrors(['error' => 'Gagal menambahkan penyuluh: ' . $e->getMessage()])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $penyuluh = Penyuluh::where('user_id', $id)->first();

        $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|string|email|max:100|unique:user,email,' . $id . ',user_id',
            'nip_penyuluh'  => 'required|numeric|digits:18|unique:penyuluh,nip_penyuluh,' . ($penyuluh ? $penyuluh->nip_penyuluh : 'NULL') . ',nip_penyuluh',
            'kode_penyuluh' => [
                'required',
                'string',
                'max:5',
                'unique:penyuluh,kode_penyuluh,' . ($penyuluh ? $penyuluh->nip_penyuluh : 'NULL') . ',nip_penyuluh',
                function ($attribute, $value, $fail) {
                    if (\App\Models\Lembaga::where('kode_lembaga', strtoupper($value))->exists()) {
                        $fail('Kode penyuluh tidak boleh sama dengan kode lembaga.');
                    }
                }
            ],
            'jabatan'       => 'required|in:Pemula,Terampil,Mahir,Penyelia,Ahli Pertama,Ahli Muda,Ahli Madya,Ahli Utama',
            'contact_person'=> 'nullable|numeric|digits_between:10,15',
            'foto_profile'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama.required'          => 'Nama lengkap wajib diisi.',
            'nama.max'               => 'Nama lengkap maksimal 100 karakter.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.max'              => 'Email maksimal 100 karakter.',
            'email.unique'           => 'Email sudah terdaftar.',
            'nip_penyuluh.required'  => 'NIP wajib diisi.',
            'nip_penyuluh.numeric'   => 'NIP hanya boleh berisi angka.',
            'nip_penyuluh.digits'    => 'NIP harus berisi tepat 18 angka.',
            'nip_penyuluh.unique'    => 'NIP sudah terdaftar.',
            'kode_penyuluh.required' => 'Kode penyuluh wajib diisi.',
            'kode_penyuluh.max'      => 'Kode penyuluh maksimal 5 karakter.',
            'kode_penyuluh.unique'   => 'Kode penyuluh sudah terdaftar.',
            'jabatan.required'       => 'Jabatan wajib diisi.',
            'contact_person.numeric' => 'Nomor HP hanya boleh berisi angka.',
            'contact_person.digits_between' => 'Nomor HP harus berisi antara 10 sampai 15 angka.',
            'foto_profile.image'     => 'Foto profil harus berupa gambar.',
            'foto_profile.mimes'     => 'Foto profil harus berformat: jpg, jpeg, png, webp.',
            'foto_profile.max'       => 'Ukuran foto profil maksimal 2MB.',
        ]);

        $userData = [
            'nama' => $request->nama,
            'email' => $request->email,
            'contact_person' => $request->contact_person,
        ];

        if ($request->filled('password')) {
            $rules = [
                'password' => 'nullable|string|min:8',
            ];
            if ($request->filled('password_confirmation')) {
                $rules['password'] .= '|confirmed';
            }
            $request->validate($rules, [
                'password.min' => 'Password minimal harus 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            ]);
            $userData['password'] = Hash::make($request->password);
        }

        // Handle upload foto profil baru
        if ($request->hasFile('foto_profile')) {
            if ($user->foto_profile) {
                Storage::disk('public')->delete($user->foto_profile);
            }
            $userData['foto_profile'] = $request->file('foto_profile')->store('foto_profile', 'public');
        }

        // Handle hapus foto profil
        if ($request->boolean('hapus_foto') && $user->foto_profile) {
            Storage::disk('public')->delete($user->foto_profile);
            $userData['foto_profile'] = null;
        }

        DB::beginTransaction();
        try {
            $user->update($userData);

            if ($penyuluh) {
                if ($penyuluh->nip_penyuluh !== $request->nip_penyuluh) {
                    $oldNip = $penyuluh->nip_penyuluh;
                    $newNip = $request->nip_penyuluh;

                    DB::table('penyuluh')
                        ->where('nip_penyuluh', $oldNip)
                        ->update([
                            'nip_penyuluh'  => $newNip,
                            'kode_penyuluh' => $request->kode_penyuluh,
                            'jabatan'       => $request->jabatan,
                        ]);

                    // Pastikan child table juga ikut terupdate
                    DB::table('lembaga')
                        ->where('nip_penyuluh', $oldNip)
                        ->update(['nip_penyuluh' => $newNip]);

                    DB::table('kelompok_usaha')
                        ->where('nip_penyuluh', $oldNip)
                        ->update(['nip_penyuluh' => $newNip]);
                } else {
                    $penyuluh->update([
                        'kode_penyuluh' => $request->kode_penyuluh,
                        'jabatan'       => $request->jabatan,
                    ]);
                }
            } else {
                Penyuluh::create([
                    'nip_penyuluh'  => $request->nip_penyuluh,
                    'user_id'       => $user->user_id,
                    'kode_penyuluh' => $request->kode_penyuluh,
                    'jabatan'       => $request->jabatan,
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Penyuluh berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui penyuluh: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->foto_profile) {
            Storage::disk('public')->delete($user->foto_profile);
        }

        $user->delete();

        return redirect()->back()->with('success', 'Penyuluh berhasil dihapus');
    }
}