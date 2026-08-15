<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriProdukController extends Controller
{
    public function index()
    {
        $kategori = KategoriProduk::withCount('produks')->orderBy('kategori_id', 'desc')->get();
        return view('admin.index_kategori_produk', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = KategoriProduk::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_kategori, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])->exists();
                    if ($exists) {
                        $fail('Nama kategori sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
        ]);

        KategoriProduk::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->back()->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriProduk::findOrFail($id);

        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($id) {
                    $normalized = strtolower(preg_replace('/[\s\-_]+/', '', $value));
                    $exists = KategoriProduk::whereRaw("LOWER(REPLACE(REPLACE(REPLACE(nama_kategori, ' ', ''), '-', ''), '_', '')) = ?", [$normalized])
                        ->where('kategori_id', '!=', $id)
                        ->exists();
                    if ($exists) {
                        $fail('Nama kategori sudah terdaftar (nama yang mirip sudah ada).');
                    }
                }
            ],
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->back()->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriProduk::findOrFail($id);

        if ($kategori->produks()->count() > 0) {
            return redirect()->back()->withErrors([
                'error' => 'Kategori ini tidak dapat dihapus karena masih digunakan oleh ' . $kategori->produks()->count() . ' produk.',
            ]);
        }

        $kategori->delete();

        return redirect()->back()->with('success', 'Kategori produk berhasil dihapus.');
    }
}
