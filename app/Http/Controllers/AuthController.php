<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\KelompokUsaha;
use App\Models\Role;

class AuthController extends Controller
{
    // =========================
    // TAMPILKAN LOGIN
    // =========================
    public function showLoginForm()
    {
        return view('login');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    // =========================
    // PROSES REGISTER KELOMPOK USAHA
    // =========================
    public function register(Request $request)
    {
        // VALIDASI
        $request->validate([
            'nama'                  => 'required|string|max:100',
            'email'                 => 'required|email|unique:user,email',
            'password'              => 'required|min:6|confirmed',
            'foto_profile'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_produk'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_usaha'            => 'required|string|max:225',
            'tahun_berdiri'         => 'required|date',
            'legalitas'             => 'nullable|string',
            'deskripsi'             => 'nullable|string',
            'jenis_kelompok_binaan' => 'required|in:KTH (Kelompok Tani Hutan),KPS (Kelompok Perhutanan Sosial)',
            'skema'                 => 'required_if:jenis_kelompok_binaan,KPS (Kelompok Perhutanan Sosial)|nullable|in:HN (Hutan Nagari),HKm (Hutan Kemasyarakatan),HTR (Hutan Tanaman Rakyat),HA (Hutan Adat),KK (Kemitraan Kehutanan)',
            'token'                 => 'required|string',
            'sub_produk_id'         => 'required|exists:sub_produk,sub_produk_id',
            'provinsi'              => 'required|string',
            'provinsi_nama'         => 'required|string',
            'kabupaten'             => 'required|string',
            'kabupaten_nama'        => 'required|string',
            'kecamatan'             => 'required|string',
            'kecamatan_nama'        => 'required|string',
            'desa'                  => 'required|string',
            'desa_nama'             => 'required|string',
            'alamat_detail'         => 'required|string',
        ]);

        // VERIFIKASI TOKEN DAN NIP PENYULUH
        $nip_penyuluh = null;
        $lembaga_id = null;
        if ($request->jenis_kelompok_binaan === 'KTH (Kelompok Tani Hutan)') {
            $penyuluh = \App\Models\Penyuluh::where('kode_penyuluh', $request->token)->first();
            if (!$penyuluh) {
                return back()->withErrors(['token' => 'Token Penyuluh tidak valid atau tidak ditemukan.'])->withInput();
            }
            $nip_penyuluh = $penyuluh->nip_penyuluh;
        } else {
            $lembaga = \App\Models\Lembaga::where('kode_lembaga', $request->token)->first();
            if (!$lembaga) {
                return back()->withErrors(['token' => 'Token Lembaga tidak valid atau tidak ditemukan.'])->withInput();
            }
            $nip_penyuluh = $lembaga->nip_penyuluh;
            $lembaga_id = $lembaga->lembaga_id;
        }

        // UPLOAD FOTO PROFIL
        $fotoPath = null;
        if ($request->hasFile('foto_profile')) {
            $fotoPath = $request->file('foto_profile')->store('foto_profile', 'public');
        }

        // UPLOAD FOTO PRODUK
        $fotoProdukPath = null;
        if ($request->hasFile('foto_produk')) {
            $fotoProdukPath = $request->file('foto_produk')->store('foto_produk', 'public');
        }

        // CARI ROLE KELOMPOK USAHA
        $role = Role::where('role_name', 'Kelompok Usaha')->first();
        if (!$role) {
            return back()
                ->withErrors(['role' => 'Role Kelompok Usaha tidak ditemukan di sistem'])
                ->withInput();
        }

        // SIMPAN USER
        $user = User::create([
            'nama'         => $request->nama,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role_id'      => $role->role_id,
            'foto_profile' => $fotoPath,
        ]);

        // SUSUN DATA ALAMAT JSON
        $alamat_json = json_encode([
            'provinsi'  => ['id' => $request->provinsi,  'nama' => $request->provinsi_nama],
            'kabupaten' => ['id' => $request->kabupaten, 'nama' => $request->kabupaten_nama],
            'kecamatan' => ['id' => $request->kecamatan, 'nama' => $request->kecamatan_nama],
            'desa'      => ['id' => $request->desa,      'nama' => $request->desa_nama],
            'detail'    => $request->alamat_detail,
        ]);

        // SIMPAN DATA KELOMPOK USAHA
        $kelompok = KelompokUsaha::create([
            'user_id'               => $user->user_id,
            'nama_usaha'            => $request->nama_usaha,
            'tahun_berdiri'         => $request->tahun_berdiri,
            'legalitas_perizinan'   => $request->legalitas,
            'deskripsi'             => $request->deskripsi,
            'alamat_lengkap'        => $alamat_json,
            'jenis_kelompok_binaan' => $request->jenis_kelompok_binaan,
            'skema'                 => $request->jenis_kelompok_binaan === 'KPS (Kelompok Perhutanan Sosial)' ? $request->skema : null,
            'nip_penyuluh'          => $nip_penyuluh,
            'lembaga_id'            => $lembaga_id,
        ]);

        if ($request->sub_produk_id) {
            $kelompok->subProduks()->sync([$request->sub_produk_id]);
            // Simpan foto_produk ke pivot jika ada
            if ($fotoProdukPath) {
                $kelompok->subProduks()->updateExistingPivot($request->sub_produk_id, [
                    'foto_produk' => $fotoProdukPath,
                ]);
            }
        }

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login dan tunggu verifikasi dari admin.');
    }

    // =========================
    // TAMPILKAN FORM PROFIL
    // =========================
    public function editProfile()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }

    // =========================
    // UPDATE PROFIL
    // =========================
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $isKelompok = $user->role && in_array($user->role->role_name, ['Kelompok Binaan', 'Kelompok Usaha']);

        $rules = [
            'nama'           => 'required|string|max:255',
            'email'          => 'required|email|max:255|unique:user,email,' . $user->user_id . ',user_id',
            'foto_profile'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'contact_person' => 'nullable|numeric|digits_between:10,15',
        ];

        if ($isKelompok) {
            $rules['nama_usaha'] = 'required|string|max:225';
            $rules['legalitas_perizinan'] = 'nullable|string|max:50';
            $rules['deskripsi'] = 'nullable|string';
            $rules['foto_produk'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
        }

        $request->validate($rules);

        if ($request->filled('password')) {
            $request->validate([
                'old_password'          => 'required',
                'password'              => 'required|min:6|same:password_confirmation',
                'password_confirmation' => 'required',
            ]);

            if (!Hash::check($request->old_password, $user->password)) {
                return back()->withErrors(['old_password' => 'Password lama tidak sesuai.'])->withInput();
            }
        }

        $data = [
            'nama'           => $request->nama,
            'email'          => $request->email,
            'contact_person' => $request->contact_person,
        ];

        // Handle upload foto profil
        if ($request->hasFile('foto_profile')) {
            if ($user->foto_profile) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto_profile);
            }
            $path = $request->file('foto_profile')->store('foto_profile', 'public');
            $data['foto_profile'] = $path;
        }

        // Handle hapus foto
        if ($request->boolean('hapus_foto') && $user->foto_profile) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto_profile);
            $data['foto_profile'] = null;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Handle Kelompok Binaan update
        if ($isKelompok) {
            $kelompok = $user->kelompokBinaan;
            if ($kelompok) {
                $kelompokData = [
                    'nama_usaha'          => $request->nama_usaha,
                    'legalitas_perizinan' => $request->legalitas_perizinan,
                    'deskripsi'           => $request->deskripsi,
                ];
                $kelompok->update($kelompokData);

                // Handle upload foto produk — simpan ke pivot
                if ($request->hasFile('foto_produk')) {
                    $oldPivot = \App\Models\KelompokUsahaSubProduk::where('kelompok_id', $kelompok->kelompok_id)->first();
                    if ($oldPivot && $oldPivot->foto_produk) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPivot->foto_produk);
                    }
                    $path = $request->file('foto_produk')->store('foto_produk', 'public');
                    // Update semua pivot row milik kelompok ini
                    \App\Models\KelompokUsahaSubProduk::where('kelompok_id', $kelompok->kelompok_id)
                        ->update(['foto_produk' => $path]);
                }

                // Handle hapus foto produk
                if ($request->boolean('hapus_foto_produk')) {
                    $oldPivot = \App\Models\KelompokUsahaSubProduk::where('kelompok_id', $kelompok->kelompok_id)->first();
                    if ($oldPivot && $oldPivot->foto_produk) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPivot->foto_produk);
                    }
                    \App\Models\KelompokUsahaSubProduk::where('kelompok_id', $kelompok->kelompok_id)
                        ->update(['foto_produk' => null]);
                }
            }
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}