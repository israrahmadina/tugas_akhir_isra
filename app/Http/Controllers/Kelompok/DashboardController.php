<?php

namespace App\Http\Controllers\Kelompok;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penyuluh;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $kelompok = $user->kelompokBinaan()->with(['subProduks.produk', 'penyuluh.user'])->first();
        
        $stats = [
            'total_produk' => $kelompok ? $kelompok->subProduks->count() : 0,
            'total_laporan' => $kelompok ? Laporan::where('kelompok_id', $kelompok->kelompok_id)->count() : 0,
            'laporan_bulan_ini' => $kelompok ? Laporan::where('kelompok_id', $kelompok->kelompok_id)
              ->whereYear('created_at', date('Y'))
              ->whereMonth('created_at', date('m'))
              ->count() : 0,
        ];

        $laporanTerbaru = $kelompok ? Laporan::where('kelompok_id', $kelompok->kelompok_id)
            ->with('kelompokUsaha', 'jadwal')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get() : collect();

        // Data Grafik Produksi Kelompok Usaha
        $chartLabels = [];
        $chartDatasets = [];
        $satuan = '';

        if ($kelompok) {
            $reports = Laporan::where('kelompok_id', $kelompok->kelompok_id)
                ->with(['jadwal', 'subProduk'])
                ->orderBy('created_at', 'asc')
                ->get();
                
            $periods = $reports->map(function($r) {
                return $r->jadwal 
                    ? \Carbon\Carbon::parse($r->jadwal->tanggal_mulai)->translatedFormat('F Y') 
                    : \Carbon\Carbon::parse($r->created_at)->translatedFormat('F Y');
            })->unique()->values()->toArray();
            
            $chartLabels = $periods;
            
            $subProducts = $reports->map(function($r) {
                if ($r->subProduk) {
                    if (!empty($r->subProduk->nama_sub_produk)) {
                        return $r->subProduk->nama_sub_produk;
                    }
                    if ($r->subProduk->produk && !empty($r->subProduk->produk->nama_produk)) {
                        return $r->subProduk->produk->nama_produk;
                    }
                }
                return 'Produk Utama';
            })->unique()->values()->toArray();
            
            if ($reports->first() && $reports->first()->subProduk) {
                $satuan = $reports->first()->subProduk->satuan ?? '';
            }
            
            foreach ($subProducts as $spName) {
                $data = [];
                foreach ($periods as $period) {
                    $val = $reports->filter(function($r) use ($spName, $period) {
                        $p = $r->jadwal 
                            ? \Carbon\Carbon::parse($r->jadwal->tanggal_mulai)->translatedFormat('F Y') 
                            : \Carbon\Carbon::parse($r->created_at)->translatedFormat('F Y');
                        
                        $name = 'Produk Utama';
                        if ($r->subProduk) {
                            if (!empty($r->subProduk->nama_sub_produk)) {
                                $name = $r->subProduk->nama_sub_produk;
                            } elseif ($r->subProduk->produk && !empty($r->subProduk->produk->nama_produk)) {
                                $name = $r->subProduk->produk->nama_produk;
                            }
                        }
                        
                        return $name === $spName && $p === $period;
                    })->sum('jumlah_produksi');
                    
                    $data[] = $val;
                }
                
                $chartDatasets[] = [
                    'label' => $spName,
                    'data' => $data,
                ];
            }
        }

        // Ambil notifikasi terbaru
        $notifikasis = Notifikasi::where('user_id', $user->user_id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('kelompok.dashboard_kelompok', compact('stats', 'laporanTerbaru', 'kelompok', 'notifikasis', 'chartLabels', 'chartDatasets', 'satuan'));
    }

    public function updateFotoProduk(Request $request)
    {
        $request->validate([
            'foto_produk' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = auth()->user();
        $kelompok = $user->kelompokBinaan()->first();

        if (!$kelompok) {
            return redirect()->back()->withErrors(['error' => 'Kelompok tidak ditemukan.']);
        }

        if ($request->hasFile('foto_produk')) {
            // Hapus foto lama dari pivot
            $oldPivot = \App\Models\KelompokUsahaSubProduk::where('kelompok_id', $kelompok->kelompok_id)->first();
            if ($oldPivot && $oldPivot->foto_produk) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPivot->foto_produk);
            }

            $path = $request->file('foto_produk')->store('kelompok/foto_produk', 'public');

            // Update semua pivot rows milik kelompok ini
            \App\Models\KelompokUsahaSubProduk::where('kelompok_id', $kelompok->kelompok_id)
                ->update(['foto_produk' => $path]);

            return redirect()->back()->with('success', 'Foto produk berhasil diperbarui.');
        }

        return redirect()->back();
    }
}
