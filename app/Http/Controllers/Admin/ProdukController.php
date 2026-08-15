<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\SubProduk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk   = Produk::with(['subProduks', 'kategoriProduk'])->get();
        $kategori = KategoriProduk::all();
        return view('admin.index_produk', compact('produk', 'kategori'));
    }

    public function store(Request $request)
    {
        $rules = [
            'nama_produk' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    // Normalisasi: lowercase, hapus spasi, strip, dan dash
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = Produk::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_produk, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])->exists();
                    if ($exists) {
                        $fail('Nama produk sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
            'kategori_id' => 'required|exists:kategori_produk,kategori_id',
            'tipe_produk' => 'required|in:satuan_tunggal,punya_sub_produk',
            'jenis_pelaporan' => 'required_if:tipe_produk,punya_sub_produk|nullable|in:per_sub_produk,semua_sub_produk',
            'indikator_pelaporan' => 'nullable|in:target,stup,pengunjung',
        ];

        $hasSubProduk = $request->input('tipe_produk') === 'punya_sub_produk';

        if ($hasSubProduk) {
            $rules['sub_produks']          = 'required|array|min:1';
            $rules['sub_produks.*.satuan'] = 'required|in:kg,ton,liter,m3,orang';
            $rules['sub_produks.*.nama']   = 'nullable|string|max:255';
        } else {
            $rules['satuan'] = 'required|in:kg,ton,liter,m3,orang';
        }

        $request->validate($rules);

        $produk = Produk::create([
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'tipe_produk' => $request->tipe_produk,
            'jenis_pelaporan' => $hasSubProduk ? $request->jenis_pelaporan : null,
            'indikator_pelaporan' => $request->indikator_pelaporan,
        ]);

        if ($hasSubProduk) {
            foreach ($request->sub_produks as $sp) {
                $produk->subProduks()->create([
                    'nama_sub_produk' => $sp['nama'] ?? null,
                    'satuan'          => $sp['satuan'],
                ]);
            }
        } else {
            $produk->subProduks()->create([
                'nama_sub_produk' => null,
                'satuan'          => $request->satuan,
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $prod = Produk::with('subProduks')->findOrFail($id);

        $rules = [
            'nama_produk' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($id) {
                    // Normalisasi: lowercase, hapus spasi, strip, dan dash
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = Produk::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_produk, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])
                        ->where('produk_id', '!=', $id)
                        ->exists();
                    if ($exists) {
                        $fail('Nama produk sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
            'kategori_id' => 'required|exists:kategori_produk,kategori_id',
            'tipe_produk' => 'required|in:satuan_tunggal,punya_sub_produk',
            'jenis_pelaporan' => 'required_if:tipe_produk,punya_sub_produk|nullable|in:per_sub_produk,semua_sub_produk',
            'indikator_pelaporan' => 'nullable|in:target,stup,pengunjung',
        ];

        $hasSubProduk = $request->input('tipe_produk') === 'punya_sub_produk';

        if ($hasSubProduk) {
            $rules['sub_produks']          = 'required|array|min:1';
            $rules['sub_produks.*.satuan'] = 'required|in:kg,ton,liter,m3,orang';
            $rules['sub_produks.*.nama']   = 'nullable|string|max:255';
        } else {
            $rules['satuan'] = 'required|in:kg,ton,liter,m3,orang';
        }

        $request->validate($rules);

        $prod->update([
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'tipe_produk' => $request->tipe_produk,
            'jenis_pelaporan' => $hasSubProduk ? $request->jenis_pelaporan : null,
            'indikator_pelaporan' => $request->indikator_pelaporan,
        ]);

        // Hapus semua sub_produk lama, buat ulang
        $prod->subProduks()->delete();

        if ($hasSubProduk) {
            foreach ($request->sub_produks as $sp) {
                $prod->subProduks()->create([
                    'nama_sub_produk' => $sp['nama'] ?? null,
                    'satuan'          => $sp['satuan'],
                ]);
            }
        } else {
            $prod->subProduks()->create([
                'nama_sub_produk' => null,
                'satuan'          => $request->satuan,
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $prod = Produk::findOrFail($id);

        if ($prod->kelompokUsahas()->count() > 0) {
            return redirect()->back()->withErrors([
                'error' => 'Produk ini tidak dapat dihapus karena sedang digunakan oleh beberapa kelompok usaha.',
            ]);
        }

        $prod->delete(); // sub_produk ikut terhapus via cascade

        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }
}
