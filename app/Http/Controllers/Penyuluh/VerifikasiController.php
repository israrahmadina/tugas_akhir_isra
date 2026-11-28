<?php

namespace App\Http\Controllers\Penyuluh;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\RiwayatVerifikasi;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $penyuluh = $user->penyuluh;

        if (!$penyuluh) {
            return redirect()->back()->withErrors(['error' => 'Data Penyuluh tidak ditemukan.']);
        }

        // Ambil semua laporan dari kelompok yang dibina oleh penyuluh ini
        $allReports = Laporan::whereHas('kelompokUsaha', function($q) use ($penyuluh) {
                $q->where('nip_penyuluh', $penyuluh->nip_penyuluh);
            })
            ->with([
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
            ->orderBy('created_at', 'asc') // Urutan kronologis dari terlama ke terbaru (pelaporan awal = no 1)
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

        // Map each laporan item individually so each product report displays in its own separate table row
        $individualPelaporans = $filteredReports->map(function($lap) {
            return [
                'laporan_id'                 => $lap->laporan_id,
                'kelompokUsaha'              => $lap->kelompokUsaha,
                'jadwal'                     => $lap->jadwal,
                'jumlah_stup_awal'           => $lap->jumlah_stup_awal,
                'jumlah_stup'                => $lap->jumlah_stup,
                'jumlah_wna'                 => $lap->jumlah_wna,
                'jumlah_wni'                 => $lap->jumlah_wni,
                'buktis'                     => $lap->buktis,
                'created_at'                 => $lap->created_at,
                'status_verifikasi_penyuluh' => $lap->status_verifikasi_penyuluh,
                'riwayat_verifikasis'        => $lap->riwayatVerifikasis,
                'laporans'                   => collect([$lap]),
            ];
        })->values();

        return view('penyuluh.verifikasi', [
            'pelaporans' => $individualPelaporans,
            'months' => $months,
            'currentMonth' => date('Y-m'),
            'selectedMonth' => $selectedMonth
        ]);
    }

    public function verify(Request $request, $id)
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
        $statusVerifikasiDb = $request->status === 'approved' ? 'diverifikasi' : 'ditolak';

        DB::beginTransaction();
        try {
            foreach ($laporans as $pelaporan) {
                // Update status di tabel laporan
                $pelaporan->update([
                    'status_verifikasi_penyuluh' => $statusVerifikasiDb,
                ]);

                // Simpan riwayat verifikasi
                $riwayat = RiwayatVerifikasi::create([
                    'laporan_id' => $pelaporan->laporan_id,
                    'user_id' => auth()->user()->user_id,
                    'status_verifikasi_penyuluh' => $statusVerifikasiDb,
                    'catatan_verifikasi_penyuluh' => $request->catatan,
                    'tanggal_verifikasi' => now(),
                ]);
            }

            // Kirim satu notifikasi ke kelompok binaan, seksi, dan lembaga
            $kelompok = $mainLaporan->kelompokUsaha;
            if ($kelompok) {
                // 1. Notifikasi ke Kelompok Usaha
                if ($kelompok->user) {
                    $pesan = $request->status === 'approved'
                        ? 'Laporan Anda telah diverifikasi oleh Penyuluh. Menunggu validasi Seksi...'
                        : 'Laporan Anda ditolak oleh Penyuluh. Alasan: ' . ($request->catatan ?? '-');
                    
                    Notifikasi::create([
                        'user_id' => $kelompok->user->user_id,
                        'pesan' => $pesan,
                        'is_read' => false,
                    ]);
                }

                // 2. Notifikasi ke Seksi (baik diverifikasi maupun ditolak)
                $seksiRole = \App\Models\Role::where('role_name', 'Seksi')->first();
                if ($seksiRole) {
                    $seksiUsers = \App\Models\User::where('role_id', $seksiRole->role_id)->get();
                    foreach ($seksiUsers as $seksiUser) {
                        if ($request->status === 'approved') {
                            $pesanSeksi = 'Laporan baru dari "' . $kelompok->nama_usaha . '" telah diverifikasi oleh Penyuluh dan memerlukan validasi Anda.';
                        } else {
                            $pesanSeksi = 'Laporan dari "' . $kelompok->nama_usaha . '" telah ditolak oleh Penyuluh. Alasan: ' . ($request->catatan ?? '-');
                        }
                        Notifikasi::create([
                            'user_id' => $seksiUser->user_id,
                            'pesan'   => $pesanSeksi,
                            'is_read' => false,
                        ]);
                    }
                }

                // 3. Notifikasi ke Lembaga yang menaungi kelompok
                if ($kelompok->lembaga && $kelompok->lembaga->user) {
                    $pesanLembaga = $request->status === 'approved'
                        ? 'Laporan dari "' . $kelompok->nama_usaha . '" telah diverifikasi oleh Penyuluh. Menunggu validasi Seksi.'
                        : 'Laporan dari "' . $kelompok->nama_usaha . '" ditolak oleh Penyuluh. Alasan: ' . ($request->catatan ?? '-');

                    Notifikasi::create([
                        'user_id' => $kelompok->lembaga->user->user_id,
                        'pesan'   => $pesanLembaga,
                        'is_read' => false,
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Laporan berhasil ' . ($request->status === 'approved' ? 'diverifikasi' : 'ditolak'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal melakukan verifikasi: ' . $e->getMessage()]);
        }
    }
}
