<?php

namespace App\Http\Controllers\Kphl;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\KelompokUsahaSubProduk;
use Illuminate\Http\Request;

class TargetKphlController extends Controller
{
    public function index()
    {
        // Filter produk yang menggunakan indikator target (pakai kolom nyata di DB)
        $produks = Produk::with([
                'kategoriProduk',
                'subProduks.kelompokUsahas.user',
            ])
            ->where('indikator_pelaporan', 'target')
            ->get();

        $targetData = []; // grouped by produk
        foreach ($produks as $produk) {
            $rows = [];
            foreach ($produk->subProduks as $subProduk) {
                foreach ($subProduk->kelompokUsahas as $kelompok) {
                    $pivot = $kelompok->pivot;
                    if (!$pivot) continue;

                    $rows[] = [
                        'kelompok_sub_id' => $pivot->kelompok_sub_id,
                        'kelompok_id'     => $kelompok->kelompok_id,
                        'nama_usaha'      => $kelompok->nama_usaha,
                        'nama_sub_produk' => $subProduk->nama_sub_produk ?: $produk->nama_produk,
                        'satuan'          => $subProduk->satuan ?: 'kg',
                        'target'          => $pivot->target_sub_produk ?: 0,
                    ];
                }
            }

            if (!empty($rows)) {
                $targetData[] = [
                    'produk_id'   => $produk->produk_id,
                    'nama_produk' => $produk->nama_produk,
                    'kategori'    => $produk->kategoriProduk->nama_kategori ?? '-',
                    'kelompoks'   => $rows,
                ];
            }
        }

        return view('kphl.target', compact('targetData'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'target' => 'required|numeric|min:0.01',
        ]);

        $pivot = KelompokUsahaSubProduk::findOrFail($id);

        if ($pivot->target_sub_produk > 0) {
            return redirect()->back()->with('error', 'Target produksi yang telah ditetapkan bersifat acuan tahunan dan tidak dapat diubah kembali.');
        }

        $pivot->update([
            'target_sub_produk' => $request->target,
        ]);

        return redirect()->back()->with('success', 'Target produksi berhasil ditetapkan.');
    }
}

