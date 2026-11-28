<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelompokUsaha;
use App\Models\Lembaga;
use App\Models\Penyuluh;
use App\Models\Produk;
use App\Models\SubProduk;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KelompokUsahaController extends Controller
{
    public function index()
    {
        $role = Role::where('role_name', 'Kelompok Usaha')->first();
        $users = User::where('role_id', $role->role_id)
            ->with(['kelompokUsaha.penyuluh.user', 'kelompokUsaha.penyuluh.lembagas', 'kelompokUsaha.lembaga', 'kelompokUsaha.subProduk', 'kelompokUsaha.produk', 'kelompokUsaha.subProduks.produk'])
            ->get();

        $penyuluhs = Penyuluh::with('user')->get();
        $subProduks = SubProduk::with('produk')->get();
        $lembagas  = Lembaga::all();
        $produks   = \App\Models\Produk::with('subProduks')->get();

        // Data khusus untuk filter di bagian atas halaman (hanya yang terdaftar di kelompok_usaha)
        $filterSubProduks = SubProduk::whereHas('kelompokUsahas')->with('produk')->get();
        $filterLembagas   = Lembaga::whereHas('kelompokUsahas')->get();
        $filterPenyuluhs  = Penyuluh::whereHas('kelompokUsahas')->with('user')->get();
        $filterProduks    = \App\Models\Produk::whereHas('subProduks.kelompokUsahas')->with('subProduks')->get();

        return view('admin.index_kelompok', compact(
            'users', 'penyuluhs', 'subProduks', 'lembagas', 'produks',
            'filterSubProduks', 'filterLembagas', 'filterPenyuluhs', 'filterProduks'
        ));
    }

    public function create()
    {
        $penyuluhs = Penyuluh::with('user')->get();
        $subProduks = SubProduk::with('produk')->get();
        $lembagas  = Lembaga::all();
        $produks   = \App\Models\Produk::with('subProduks')->get();

        return view('admin.create_kelompok', compact('penyuluhs', 'subProduks', 'lembagas', 'produks'));
    }

    public function store(Request $request)
    {
        $role = Role::where('role_name', 'Kelompok Usaha')->first();

        // 1. Validate the global and array fields
        $request->validate([
            'jenis_kelompok_binaan' => 'required|in:KPS (Kelompok Perhutanan Sosial),KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => 'required_if:jenis_kelompok_binaan,KTH (Kelompok Tani Hutan)|nullable|string',
            'kode_lembaga'          => 'required_if:jenis_kelompok_binaan,KPS (Kelompok Perhutanan Sosial)|nullable|string',
            'skema'                 => 'required_if:jenis_kelompok_binaan,KPS (Kelompok Perhutanan Sosial)|nullable|in:HD/HN,HKm,HTR,HA,KK',
            
            'kelompok'              => 'required|array|min:1',
            'kelompok.*.nama'                  => 'required|string|max:100',
            'kelompok.*.email'                 => 'required|email|max:100|unique:user,email',
            'kelompok.*.password'              => 'required|string|min:6|confirmed',
            'kelompok.*.foto_profile'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kelompok.*.nama_usaha'            => [
                'required', 'string', 'max:225',
                function ($attribute, $value, $fail) {
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = \App\Models\KelompokUsaha::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_usaha, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])->exists();
                    if ($exists) {
                        $fail('Nama kelompok usaha sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
            'kelompok.*.tahun_berdiri'         => 'required|date',
            'kelompok.*.legalitas_perizinan'   => 'nullable|string|max:50|unique:kelompok_usaha,legalitas_perizinan',
            'kelompok.*.deskripsi'             => 'nullable|string',
            'kelompok.*.contact_person'        => 'nullable|numeric|digits_between:10,15',
            'kelompok.*.alamat_detail'         => 'required|string',
            'kelompok.*.provinsi'              => 'required|string',
            'kelompok.*.provinsi_nama'         => 'required|string',
            'kelompok.*.kabupaten'             => 'required|string',
            'kelompok.*.kabupaten_nama'        => 'required|string',
            'kelompok.*.kecamatan'             => 'required|string',
            'kelompok.*.kecamatan_nama'        => 'required|string',
            'kelompok.*.desa'                  => 'required|string',
            'kelompok.*.desa_nama'             => 'required|string',
            
            'kelompok.*.products'              => 'required|array|min:1',
            'kelompok.*.products.*.sub_produk_id' => 'required|string',
        ], [
            'kelompok.*.nama_usaha.unique'          => 'Nama kelompok usaha sudah terdaftar.',
            'kelompok.*.legalitas_perizinan.unique' => 'SK kelompok usaha sudah terdaftar.',
            'kelompok.*.email.unique'               => 'Email sudah digunakan.',
            'kelompok.*.contact_person.numeric'     => 'Nomor HP hanya boleh berisi angka.',
            'kelompok.*.contact_person.digits_between' => 'Nomor HP harus berisi antara 10 sampai 15 angka.',
            'kelompok.*.password.confirmed'         => 'Konfirmasi password tidak cocok pada salah satu kelompok.',
        ]);

        // 2. Resolve Global Pendamping Info
        $nip_penyuluh = null;
        $skema = null;
        $lembaga_id = null;
        
        if ($request->jenis_kelompok_binaan === 'KTH (Kelompok Tani Hutan)') {
            $penyuluh = Penyuluh::where('kode_penyuluh', $request->kode_penyuluh)->first();
            if (!$penyuluh) {
                return redirect()->back()->withErrors(['kode_penyuluh' => 'Kode Penyuluh tidak ditemukan.'])->withInput();
            }
            $nip_penyuluh = $penyuluh->nip_penyuluh;
        } else {
            $lembaga = Lembaga::where('kode_lembaga', $request->kode_lembaga)->first();
            if (!$lembaga) {
                return redirect()->back()->withErrors(['kode_lembaga' => 'Kode Lembaga tidak ditemukan.'])->withInput();
            }
            $nip_penyuluh = $lembaga->nip_penyuluh;
            $skema = $request->skema;
            $lembaga_id = $lembaga->lembaga_id;
        }

        DB::beginTransaction();
        $uploadedPhotos = []; // Keep track to delete on rollback

        try {
            foreach ($request->kelompok as $index => $kelData) {
                
                // --- Handle Profil Photo ---
                $fotoPath = null;
                $fileKey = "kelompok.{$index}.foto_profile";
                if ($request->hasFile($fileKey)) {
                    $fotoPath = $request->file($fileKey)->store('foto_profile', 'public');
                    $uploadedPhotos[] = $fotoPath;
                }

                // --- Handle Products & Product Photos ---
                $productsInput = $kelData['products'] ?? [];
                $syncedIds = [];
                $pivotPhotos = [];
                
                foreach ($productsInput as $prodIndex => $prodData) {
                    $selected = $prodData['sub_produk_id'] ?? null;
                    if (!$selected) continue;

                    $itemIds = [];
                    if (str_starts_with($selected, 'sub_')) {
                        $itemIds[] = substr($selected, 4);
                    } elseif (str_starts_with($selected, 'prod_')) {
                        $prodId = substr($selected, 5);
                        $itemIds = SubProduk::where('produk_id', $prodId)->pluck('sub_produk_id')->toArray();
                    }

                    $prodPhotoPath = null;
                    $prodFileKey = "kelompok.{$index}.products.{$prodIndex}.foto_produk";
                    if ($request->hasFile($prodFileKey)) {
                        $prodPhotoPath = $request->file($prodFileKey)->store('foto_produk', 'public');
                        $uploadedPhotos[] = $prodPhotoPath;
                    }

                    foreach ($itemIds as $subId) {
                        $syncedIds[] = $subId;
                        if ($prodPhotoPath) {
                            $pivotPhotos[$subId] = $prodPhotoPath;
                        }
                    }
                }
                $syncedIds = array_unique($syncedIds);

                // --- Insert User ---
                $user = User::create([
                    'nama'           => $kelData['nama'],
                    'email'          => $kelData['email'],
                    'password'       => Hash::make($kelData['password']),
                    'role_id'        => $role->role_id,
                    'foto_profile'   => $fotoPath,
                    'contact_person' => $kelData['contact_person'] ?? null,
                ]);

                // --- Insert Kelompok Usaha ---
                $alamat = json_encode([
                    'provinsi'  => ['id' => $kelData['provinsi'],  'nama' => $kelData['provinsi_nama']],
                    'kabupaten' => ['id' => $kelData['kabupaten'], 'nama' => $kelData['kabupaten_nama']],
                    'kecamatan' => ['id' => $kelData['kecamatan'], 'nama' => $kelData['kecamatan_nama']],
                    'desa'      => ['id' => $kelData['desa'],      'nama' => $kelData['desa_nama']],
                    'detail'    => $kelData['alamat_detail'],
                ]);

                $kelompok = KelompokUsaha::create([
                    'user_id'               => $user->user_id,
                    'nip_penyuluh'          => $nip_penyuluh,
                    'lembaga_id'            => $lembaga_id,
                    'skema'                 => $skema,
                    'nama_usaha'            => $kelData['nama_usaha'],
                    'tahun_berdiri'         => $kelData['tahun_berdiri'],
                    'jenis_kelompok_binaan' => $request->jenis_kelompok_binaan,
                    'legalitas_perizinan'   => $kelData['legalitas_perizinan'] ?: null,
                    'deskripsi'             => $kelData['deskripsi'] ?: null,
                    'alamat_lengkap'        => $alamat,
                ]);

                // --- Sync Products ---
                $kelompok->subProduks()->sync($syncedIds);

                foreach ($pivotPhotos as $subId => $path) {
                    $kelompok->subProduks()->updateExistingPivot($subId, ['foto_produk' => $path]);
                }
            }

            DB::commit();
            return redirect()->route('kelompok.index')->with('success', 'Data Kelompok Usaha berhasil didaftarkan!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            // Cleanup uploaded files on failure
            foreach ($uploadedPhotos as $path) {
                Storage::disk('public')->delete($path);
            }
            return redirect()->back()
                ->withErrors(['error' => 'Gagal mendaftarkan kelompok: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $user     = User::findOrFail($id);
        $kelompok = KelompokUsaha::where('user_id', $id)->first();

        $products = $request->input('products', []);
        $productFiles = $request->file('products', []);

        $syncedIds = [];
        $pivotPhotos = [];

        foreach ($products as $index => $prodData) {
            $selected = $prodData['sub_produk_id'] ?? null;
            if (!$selected) continue;

            $itemIds = [];
            if (str_starts_with($selected, 'sub_')) {
                $itemIds[] = substr($selected, 4);
            } elseif (str_starts_with($selected, 'prod_')) {
                $prodId = substr($selected, 5);
                $itemIds = SubProduk::where('produk_id', $prodId)->pluck('sub_produk_id')->toArray();
            }

            $photoPath = null;
            if (isset($productFiles[$index]['foto_produk'])) {
                $photoPath = $productFiles[$index]['foto_produk']->store('foto_produk', 'public');
            }

            foreach ($itemIds as $subId) {
                $syncedIds[] = $subId;
                if ($photoPath) {
                    $pivotPhotos[$subId] = $photoPath;
                }
            }
        }
        $syncedIds = array_unique($syncedIds);

        $request->validate([
            'nama'                  => 'required|string|max:100',
            'email'                 => 'required|email|max:100|unique:user,email,' . $id . ',user_id',
            'foto_profile'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_usaha'            => [
                'required', 'string', 'max:225',
                function ($attribute, $value, $fail) use ($kelompok) {
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = \App\Models\KelompokUsaha::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_usaha, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])
                        ->where('kelompok_id', '!=', $kelompok->kelompok_id)
                        ->exists();
                    if ($exists) {
                        $fail('Nama kelompok usaha sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
            'tahun_berdiri'         => 'required|date',
            'jenis_kelompok_binaan' => 'required|in:KPS (Kelompok Perhutanan Sosial),KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => 'required_if:jenis_kelompok_binaan,KTH (Kelompok Tani Hutan)|nullable|string',
            'kode_lembaga'          => 'required_if:jenis_kelompok_binaan,KPS (Kelompok Perhutanan Sosial)|nullable|string',
            'skema'                 => 'required_if:jenis_kelompok_binaan,KPS (Kelompok Perhutanan Sosial)|nullable|in:HD/HN,HKm,HTR,HA,KK',
            'products'              => 'required|array|min:1',
            'products.*.sub_produk_id' => 'required|string',
            'legalitas_perizinan'   => 'nullable|string|max:50|unique:kelompok_usaha,legalitas_perizinan,' . ($kelompok->kelompok_id ?? 'NULL') . ',kelompok_id',
            'deskripsi'             => 'nullable|string',
            'contact_person'        => 'nullable|numeric|digits_between:10,15',
            'alamat_detail'         => 'required|string',
            'provinsi'              => 'required|string',
            'provinsi_nama'         => 'required|string',
            'kabupaten'             => 'required|string',
            'kabupaten_nama'        => 'required|string',
            'kecamatan'             => 'required|string',
            'kecamatan_nama'        => 'required|string',
            'desa'                  => 'required|string',
            'desa_nama'             => 'required|string',
        ], [
            'nama_usaha.unique'          => 'Nama kelompok usaha sudah terdaftar.',
            'legalitas_perizinan.unique' => 'SK kelompok usaha sudah terdaftar.',
            'contact_person.numeric'         => 'Nomor HP hanya boleh berisi angka.',
            'contact_person.digits_between'  => 'Nomor HP harus berisi antara 10 sampai 15 angka.',
        ]);

        $nip_penyuluh = null;
        $skema = null;
        $lembaga_id = null;
        if ($request->jenis_kelompok_binaan === 'KTH (Kelompok Tani Hutan)') {
            $penyuluh = Penyuluh::where('kode_penyuluh', $request->kode_penyuluh)->first();
            if (!$penyuluh) {
                return redirect()->back()->withErrors(['kode_penyuluh' => 'Kode Penyuluh tidak ditemukan.'])->withInput();
            }
            $nip_penyuluh = $penyuluh->nip_penyuluh;
        } else {
            $lembaga = Lembaga::where('kode_lembaga', $request->kode_lembaga)->first();
            if (!$lembaga) {
                return redirect()->back()->withErrors(['kode_lembaga' => 'Kode Lembaga tidak ditemukan.'])->withInput();
            }
            $nip_penyuluh = $lembaga->nip_penyuluh;
            $skema = $request->skema;
            $lembaga_id = $lembaga->lembaga_id;
        }

        $userData = [
            'nama'           => $request->nama,
            'email'          => $request->email,
            'contact_person' => $request->contact_person,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed'
            ], [
                'password.confirmed' => 'Konfirmasi password tidak cocok.'
            ]);
            $userData['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto_profile')) {
            if ($user->foto_profile) Storage::disk('public')->delete($user->foto_profile);
            $userData['foto_profile'] = $request->file('foto_profile')->store('foto_profile', 'public');
        }

        if ($request->boolean('hapus_foto') && $user->foto_profile) {
            Storage::disk('public')->delete($user->foto_profile);
            $userData['foto_profile'] = null;
        }

        DB::beginTransaction();
        try {
            $user->update($userData);

            $alamat = json_encode([
                'provinsi'  => ['id' => $request->provinsi,  'nama' => $request->provinsi_nama],
                'kabupaten' => ['id' => $request->kabupaten, 'nama' => $request->kabupaten_nama],
                'kecamatan' => ['id' => $request->kecamatan, 'nama' => $request->kecamatan_nama],
                'desa'      => ['id' => $request->desa,      'nama' => $request->desa_nama],
                'detail'    => $request->alamat_detail,
            ]);

            $kelompokData = [
                'nip_penyuluh'          => $nip_penyuluh,
                'lembaga_id'            => $lembaga_id,
                'skema'                 => $skema,
                'nama_usaha'            => $request->nama_usaha,
                'tahun_berdiri'         => $request->tahun_berdiri,
                'jenis_kelompok_binaan' => $request->jenis_kelompok_binaan,
                'legalitas_perizinan'   => $request->legalitas_perizinan ?: null,
                'deskripsi'             => $request->deskripsi ?: null,
                'alamat_lengkap'        => $alamat,
            ];

            if ($kelompok) {
                $kelompok->update($kelompokData);
            } else {
                $kelompok = KelompokUsaha::create(array_merge($kelompokData, ['user_id' => $user->user_id]));
            }

            if (!empty($syncedIds)) {
                $kelompok->subProduks()->sync($syncedIds);
            } else {
                $kelompok->subProduks()->detach();
            }

            // Simpan foto_produk ke pivot
            foreach ($pivotPhotos as $subId => $path) {
                $kelompok->subProduks()->updateExistingPivot($subId, ['foto_produk' => $path]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Kelompok Usaha berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->foto_profile) {
            Storage::disk('public')->delete($user->foto_profile);
        }
        $user->delete();
        return redirect()->back()->with('success', 'Kelompok Usaha berhasil dihapus.');
    }
}
