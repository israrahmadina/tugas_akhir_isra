<?php

namespace App\Http\Controllers\Seksi;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\RiwayatVerifikasi;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ValidasiSeksiController extends Controller
{
    public function index(Request $request)
    {
        // Ambil laporan yang SUDAH diverifikasi oleh penyuluh (diverifikasi) dengan status validasi seksi pending, divalidasi, atau ditolak
        $allReports = Laporan::with([
                'subProduk.produk',
                'kelompokUsaha.user',
                'kelompokUsaha.lembaga.user',
                'kelompokUsaha.penyuluh.user',
                'kelompokUsaha.subProduk',
                'kelompokUsaha.produk',
                'jadwal',
                'buktis',
                'riwayatVerifikasis'
            ])
            ->where('status_verifikasi_penyuluh', 'diverifikasi')
            ->orderBy('created_at', 'asc') // Urutan kronologis dari terlama ke terbaru
            ->get();

        // Ekstrak semua bulan unik dari data laporan (format: YYYY-MM)
        $months = $allReports->map(function ($lap) {
            return $lap->created_at->format('Y-m');
        })->unique()->sort()->values();

        // Pilih filter bulan, default ke bulan saat ini jika tidak ada input
        $selectedMonth = $request->input('month', date('Y-m'));

        $filteredReports = $allReports;
        if ($selectedMonth && $selectedMonth !== 'all') {
            $filteredReports = $allReports->filter(function ($lap) use ($selectedMonth) {
                return $lap->created_at->format('Y-m') === $selectedMonth;
            });
        }

        // Group by kelompok_id and jadwal_id to present as single submissions
        $groupedPelaporans = $filteredReports->groupBy(function($item) {
            return $item->kelompok_id . '-' . $item->jadwal_id;
        })->map(function($items) {
            $first = $items->first();
            $stupAwal = $items->pluck('jumlah_stup_awal')->filter(fn($v) => !is_null($v))->first();
            return [
                'laporan_id' => $first->laporan_id,
                'kelompokUsaha' => $first->kelompokUsaha,
                'jadwal' => $first->jadwal,
                'jumlah_stup_awal' => $stupAwal,
                'jumlah_stup' => $first->jumlah_stup,
                'jumlah_wna' => $items->first()->jumlah_wna,
                'jumlah_wni' => $items->first()->jumlah_wni,
                'buktis' => $items->first()->buktis,
                'created_at' => $items->first()->created_at,
                'status_validasi_seksi' => $items->first()->status_validasi_seksi,
                'riwayat_verifikasis' => $items->first()->riwayatVerifikasis,
                'laporans' => $items,
            ];
        })->values();

        return view('seksi.validasi', [
            'pelaporans' => $groupedPelaporans,
            'months' => $months,
            'currentMonth' => date('Y-m'),
            'selectedMonth' => $selectedMonth
        ]);
    }

    public function validateReport(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'catatan' => $request->status === 'rejected' ? 'required|string|max:200' : 'nullable|string|max:200'
        ]);

        $mainLaporan = Laporan::findOrFail($id);
        $kelompokId = $mainLaporan->kelompok_id;
        $jadwalId = $mainLaporan->jadwal_id;

        $laporans = Laporan::where('kelompok_id', $kelompokId)
            ->where('jadwal_id', $jadwalId)
            ->get();

        // Map form values to database enum values
        $statusValidasiDb = $request->status === 'approved' ? 'divalidasi' : 'ditolak';

        DB::beginTransaction();
        try {
            foreach ($laporans as $pelaporan) {
                // Update status di tabel laporan
                $pelaporan->update([
                    'status_validasi_seksi' => $statusValidasiDb,
                ]);

                 // Update riwayat verifikasi yang terkait dengan laporan ini
                $riwayat = RiwayatVerifikasi::where('laporan_id', $pelaporan->laporan_id)
                    ->latest('tanggal_verifikasi')
                    ->first();

                if ($riwayat) {
                    $riwayat->update([
                        'status_validasi_seksi' => $statusValidasiDb,
                        'catatan_validasi_seksi' => $request->catatan,
                        'tanggal_validasi' => now(),
                    ]);
                } else {
                    // Jika riwayat belum ada, buat baru
                    $riwayat = RiwayatVerifikasi::create([
                        'laporan_id' => $pelaporan->laporan_id,
                        'user_id' => auth()->user()->user_id,
                        'status_validasi_seksi' => $statusValidasiDb,
                        'catatan_validasi_seksi' => $request->catatan,
                        'tanggal_verifikasi' => now(),
                        'tanggal_validasi' => now(),
                    ]);
                }
            }

            // Kirim notifikasi ke kelompok binaan, penyuluh, lembaga, dan Kepala KPHL
            $kelompok = $mainLaporan->kelompokUsaha;
            if ($kelompok) {
                // 1. Notifikasi ke Kelompok Usaha
                if ($kelompok->user) {
                    $pesan = $request->status === 'approved'
                        ? 'Laporan Anda telah divalidasi oleh Seksi. Proses selesai.'
                        : 'Laporan Anda ditolak oleh Seksi. Alasan: ' . ($request->catatan ?? '-');
                    
                    Notifikasi::create([
                        'user_id' => $kelompok->user->user_id,
                        'pesan' => $pesan,
                        'is_read' => false,
                    ]);
                }

                // 2. Notifikasi ke Penyuluh
                if ($kelompok->penyuluh && $kelompok->penyuluh->user) {
                    $pesanPenyuluh = $request->status === 'approved'
                        ? 'Laporan dari "' . $kelompok->nama_usaha . '" telah divalidasi oleh Seksi.'
                        : 'Laporan dari "' . $kelompok->nama_usaha . '" ditolak oleh Seksi. Alasan: ' . ($request->catatan ?? '-');

                    Notifikasi::create([
                        'user_id' => $kelompok->penyuluh->user->user_id,
                        'pesan'   => $pesanPenyuluh,
                        'is_read' => false,
                    ]);
                }

                // 3. Notifikasi ke Lembaga
                if ($kelompok->lembaga && $kelompok->lembaga->user) {
                    $pesanLembaga = $request->status === 'approved'
                        ? 'Laporan dari "' . $kelompok->nama_usaha . '" telah divalidasi oleh Seksi. Proses selesai.'
                        : 'Laporan dari "' . $kelompok->nama_usaha . '" ditolak oleh Seksi. Alasan: ' . ($request->catatan ?? '-');

                    Notifikasi::create([
                        'user_id' => $kelompok->lembaga->user->user_id,
                        'pesan'   => $pesanLembaga,
                        'is_read' => false,
                    ]);
                }
            }

            // 4. Notifikasi ke Kepala KPHL
            $kphlRole = \App\Models\Role::where('role_name', 'Kepala KPHL')->first();
            if ($kphlRole) {
                $kphlUsers = \App\Models\User::where('role_id', $kphlRole->role_id)->get();
                $namaUsahaKelompok = $kelompok ? $kelompok->nama_usaha : 'Kelompok Usaha';
                foreach ($kphlUsers as $kphlUser) {
                    $pesanKphl = $request->status === 'approved'
                        ? 'Laporan dari "' . $namaUsahaKelompok . '" telah divalidasi oleh Seksi.'
                        : 'Laporan dari "' . $namaUsahaKelompok . '" ditolak oleh Seksi. Alasan: ' . ($request->catatan ?? '-');

                    Notifikasi::create([
                        'user_id' => $kphlUser->user_id,
                        'pesan'   => $pesanKphl,
                        'is_read' => false,
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Laporan berhasil ' . ($request->status === 'approved' ? 'divalidasi' : 'ditolak'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal melakukan validasi: ' . $e->getMessage()]);
        }
    }
}
