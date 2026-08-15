<?php

namespace App\Http\Controllers\Kelompok;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\KelompokUsaha;
use App\Models\Produk;

class ProdukController extends Controller
{
    // =========================
    // HALAMAN LIST PRODUK
    // =========================
    public function index()
    {
        // AMBIL PRODUK KHUSUS KELOMPOK YANG SEDANG LOGIN
        $kelompok = auth()->user()->kelompokBinaan;
        if ($kelompok) {
            $kelompok->load('produk');
        }
        
        $produks = $kelompok ? collect([$kelompok]) : collect();

        return view('kelompok.produk', compact('produks'));
    }

    // =========================
    // FORM TAMBAH PRODUK
    // =========================
    public function create()
    {
        $produks = Produk::with('subProduks')->get();
        $subProduks = \App\Models\SubProduk::with('produk')->get();

        return view('kelompok.tambah_produk', ['produks' => $produks, 'subProduks' => $subProduks]);
    }


    // SIMPAN PRODUK BARU

    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([
            'nama_usaha' => 'required|string|max:100',
            'products' => 'required|array|min:1',
            'products.*.sub_produk_id' => 'required|string',
            'deskripsi' => 'nullable|string',
            'provinsi' => 'required|string',
            'provinsi_nama' => 'required|string',
            'kabupaten' => 'required|string',
            'kabupaten_nama' => 'required|string',
            'kecamatan' => 'required|string',
            'kecamatan_nama' => 'required|string',
            'desa' => 'required|string',
            'desa_nama' => 'required|string',
            'alamat_detail' => 'required|string',
        ]);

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
                $itemIds = \App\Models\SubProduk::where('produk_id', $prodId)->pluck('sub_produk_id')->toArray();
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

        // SIMPAN ALAMAT KELOMPOK BINAAN
        $kelompok = auth()->user()->kelompokBinaan;
        $alamat_data = [
            'provinsi' => [
                'id' => $request->provinsi,
                'nama' => $request->provinsi_nama,
            ],
            'kabupaten' => [
                'id' => $request->kabupaten,
                'nama' => $request->kabupaten_nama,
                ],
            'kecamatan' => [
                'id' => $request->kecamatan,
                'nama' => $request->kecamatan_nama,
            ],
            'desa' => [
                'id' => $request->desa,
                'nama' => $request->desa_nama,
            ],
            'detail' => $request->alamat_detail,
        ];
        $alamat_json = json_encode($alamat_data);

        // SIMPAN KELOMPOK USAHA PROFILE
        if ($kelompok) {
            $kelompok->update([
                'nama_usaha' => $request->nama_usaha,
                'deskripsi' => $request->deskripsi,
                'alamat_lengkap' => $alamat_json,
            ]);
        } else {
            $kelompok = KelompokUsaha::create([
                'user_id' => auth()->user()->user_id,
                'nama_usaha' => $request->nama_usaha,
                'deskripsi' => $request->deskripsi,
                'alamat_lengkap' => $alamat_json,
            ]);
        }

        if ($kelompok && !empty($syncedIds)) {
            $kelompok->subProduks()->sync($syncedIds);
            
            // Simpan foto_produk ke pivot
            foreach ($pivotPhotos as $subId => $path) {
                $kelompok->subProduks()->updateExistingPivot($subId, ['foto_produk' => $path]);
            }
        }

        return redirect()->route('kelompok.produk')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // =========================
    // FORM EDIT PRODUK
    // =========================
    public function edit($id)
    {
        $produk = KelompokUsaha::findOrFail($id);

        // Pastikan hanya bisa edit produk sendiri
        if ($produk->kelompok_id !== auth()->user()->kelompokBinaan->kelompok_id) {
            abort(403);
        }

        $produks = Produk::with('subProduks')->get();
        $subProduks = \App\Models\SubProduk::with('produk')->get();

        return view('kelompok.edit_produk', ['produk' => $produk, 'produks' => $produks, 'subProduks' => $subProduks]);
    }

    // =========================
    // UPDATE PRODUK
    // =========================
    public function update(Request $request, $id)
    {
        $produk = KelompokUsaha::findOrFail($id);

        // Pastikan hanya bisa update produk sendiri
        $kelompok = auth()->user()->kelompokBinaan;
        if ($produk->kelompok_id !== $kelompok->kelompok_id) {
            abort(403);
        }

        $request->validate([
            'nama_usaha' => 'required|string|max:100',
            'products' => 'required|array|min:1',
            'products.*.sub_produk_id' => 'required|string',
            'deskripsi' => 'nullable|string',
            'provinsi' => 'required|string',
            'provinsi_nama' => 'required|string',
            'kabupaten' => 'required|string',
            'kabupaten_nama' => 'required|string',
            'kecamatan' => 'required|string',
            'kecamatan_nama' => 'required|string',
            'desa' => 'required|string',
            'desa_nama' => 'required|string',
            'alamat_detail' => 'required|string',
        ]);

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
                $itemIds = \App\Models\SubProduk::where('produk_id', $prodId)->pluck('sub_produk_id')->toArray();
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

        // SIMPAN ALAMAT KELOMPOK BINAAN
        $alamat_data = [
            'provinsi' => [
                'id' => $request->provinsi,
                'nama' => $request->provinsi_nama,
            ],
            'kabupaten' => [
                'id' => $request->kabupaten,
                'nama' => $request->kabupaten_nama,
            ],
            'kecamatan' => [
                'id' => $request->kecamatan,
                'nama' => $request->kecamatan_nama,
            ],
            'desa' => [
                'id' => $request->desa,
                'nama' => $request->desa_nama,
            ],
            'detail' => $request->alamat_detail,
        ];
        $alamat_json = json_encode($alamat_data);

        $data = [
            'nama_usaha' => $request->nama_usaha,
            'deskripsi' => $request->deskripsi,
            'alamat_lengkap' => $alamat_json,
        ];

        $produk->update($data);

        if (!empty($syncedIds)) {
            $produk->subProduks()->sync($syncedIds);
            
            // Simpan foto_produk ke pivot
            foreach ($pivotPhotos as $subId => $path) {
                $produk->subProduks()->updateExistingPivot($subId, ['foto_produk' => $path]);
            }
        }

        return redirect()->route('kelompok.produk')
            ->with('success', 'Produk berhasil diupdate');
    }

    // =========================
    // HAPUS PRODUK
    // =========================
    public function destroy($id)
    {
        $produk = KelompokUsaha::findOrFail($id);

        // Pastikan hanya bisa hapus produk sendiri
        if ($produk->kelompok_id !== auth()->user()->kelompokBinaan->kelompok_id) {
            abort(403);
        }

        // Hapus gambar dari storage
        if ($produk->foto_produk) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        // Reset the product-specific fields
        $produk->update([
            'deskripsi' => null,
            'foto_produk' => null,
        ]);

        $produk->subProduks()->detach();

        return redirect()->route('kelompok.produk')
            ->with('success', 'Produk berhasil dihapus');
    }
}