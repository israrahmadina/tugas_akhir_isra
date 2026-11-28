<?php

namespace App\Http\Controllers\Seksi;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelaporan;
use App\Models\JadwalKelompokUsaha;
use App\Models\KelompokUsaha;
use App\Models\User;
use App\Models\Role;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JadwalSeksiController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $jadwals  = JadwalPelaporan::where('user_id_seksi', $user->user_id)
                    ->with('kelompoks')
                    ->orderBy('jadwal_id', 'desc')
                    ->get();

        $kelompoks = KelompokUsaha::whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('kelompok_usaha_sub_produk')
                ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
                ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
                ->whereColumn('kelompok_usaha_sub_produk.kelompok_id', 'kelompok_usaha.kelompok_id')
                ->where('produk.indikator_pelaporan', 'target')
                ->whereNull('kelompok_usaha_sub_produk.target_sub_produk');
        })
        ->orderBy('nama_usaha')
        ->get();

        return view('seksi.jadwal_seksi', compact('jadwals', 'kelompoks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subjek'          => 'nullable|string|max:100',
            'is_semua'        => 'required|in:0,1',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'kelompok_ids'    => 'required_if:is_semua,0|array',
            'kelompok_ids.*'  => 'exists:kelompok_usaha,kelompok_id',
        ]);

        $isSemua        = (bool) $request->is_semua;
        $tanggalMulai   = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $kelompokIds    = $isSemua ? [] : ($request->kelompok_ids ?? []);

        // Validasi target kosong untuk kelompok yang dipilih
        if (!$isSemua && count($kelompokIds) > 0) {
            $pendingTargetExists = DB::table('kelompok_usaha_sub_produk')
                ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
                ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
                ->whereIn('kelompok_usaha_sub_produk.kelompok_id', $kelompokIds)
                ->where('produk.indikator_pelaporan', 'target')
                ->whereNull('kelompok_usaha_sub_produk.target_sub_produk')
                ->exists();
            if ($pendingTargetExists) {
                return redirect()->back()->withErrors(['kelompok_ids' => 'Terdapat kelompok yang dipilih yang belum memiliki target produksi dari Seksi.'])->withInput();
            }
        }

        // Cek overlap jadwal per kelompok
        $overlapError = $this->checkOverlap($tanggalMulai, $tanggalSelesai, $isSemua, $kelompokIds);
        if ($overlapError) {
            return redirect()->back()->withErrors(['tanggal_mulai' => $overlapError])->withInput();
        }

        DB::beginTransaction();
        try {
            $jadwal = JadwalPelaporan::create([
                'user_id_seksi'   => Auth::user()->user_id,
                'subjek'          => $request->subjek,
                'is_semua'        => $isSemua,
                'tanggal_mulai'   => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
            ]);

            if (!$isSemua && count($kelompokIds) > 0) {
                foreach ($kelompokIds as $kelompokId) {
                    JadwalKelompokUsaha::create([
                        'jadwal_id'   => $jadwal->jadwal_id,
                        'kelompok_id' => $kelompokId,
                    ]);
                }
            }

            // Kirim Notifikasi ke Kelompok Usaha
            $targetKelompokUsers = $this->getTargetKelompokUsers($isSemua, $kelompokIds);
            $periodeLabel = \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y') . ' s/d ' . \Carbon\Carbon::parse($tanggalSelesai)->format('d-m-Y');
            foreach ($targetKelompokUsers as $kelompokUser) {
                Notifikasi::create([
                    'user_id' => $kelompokUser->user_id,
                    'pesan'   => 'Jadwal pelaporan baru' . ($request->subjek ? ' "' . $request->subjek . '"' : '') . ' telah dibuat untuk periode ' . $periodeLabel . '.',
                    'is_read' => false,
                ]);
            }

            // Kirim Notifikasi ke Lembaga terkait
            $targetLembagaUserIds = $this->getTargetLembagaUserIds($isSemua, $kelompokIds);
            foreach ($targetLembagaUserIds as $lembagaUserId) {
                Notifikasi::create([
                    'user_id' => $lembagaUserId,
                    'pesan'   => 'Jadwal pelaporan baru' . ($request->subjek ? ' "' . $request->subjek . '"' : '') . ' telah dibuat untuk periode ' . $periodeLabel . ' untuk kelompok binaan Anda.',
                    'is_read' => false,
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Jadwal pelaporan berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal membuat jadwal: ' . $e->getMessage()])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalPelaporan::where('jadwal_id', $id)
                    ->where('user_id_seksi', Auth::user()->user_id)
                    ->firstOrFail();


        $request->validate([
            'subjek'          => 'nullable|string|max:100',
            'is_semua'        => 'required|in:0,1',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'kelompok_ids'    => 'required_if:is_semua,0|array',
            'kelompok_ids.*'  => 'exists:kelompok_usaha,kelompok_id',
        ]);

        $isSemua        = (bool) $request->is_semua;
        $tanggalMulai   = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $kelompokIds    = $isSemua ? [] : ($request->kelompok_ids ?? []);

        // Validasi target kosong untuk kelompok yang dipilih
        if (!$isSemua && count($kelompokIds) > 0) {
            $pendingTargetExists = DB::table('kelompok_usaha_sub_produk')
                ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
                ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
                ->whereIn('kelompok_usaha_sub_produk.kelompok_id', $kelompokIds)
                ->where('produk.indikator_pelaporan', 'target')
                ->whereNull('kelompok_usaha_sub_produk.target_sub_produk')
                ->exists();
            if ($pendingTargetExists) {
                return redirect()->back()->withErrors(['kelompok_ids' => 'Terdapat kelompok yang dipilih yang belum memiliki target produksi dari Seksi.'])->withInput();
            }
        }

        $overlapError = $this->checkOverlap($tanggalMulai, $tanggalSelesai, $isSemua, $kelompokIds, $id);
        if ($overlapError) {
            return redirect()->back()->withErrors(['tanggal_mulai' => $overlapError])->withInput();
        }

        DB::beginTransaction();
        try {
            $jadwal->update([
                'subjek'          => $request->subjek,
                'is_semua'        => $isSemua,
                'tanggal_mulai'   => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
            ]);

            // Hapus lalu replace kelompok assignments
            JadwalKelompokUsaha::where('jadwal_id', $jadwal->jadwal_id)->delete();
            if (!$isSemua && count($kelompokIds) > 0) {
                foreach ($kelompokIds as $kelompokId) {
                    JadwalKelompokUsaha::create([
                        'jadwal_id'   => $jadwal->jadwal_id,
                        'kelompok_id' => $kelompokId,
                    ]);
                }
            }

            // Kirim Notifikasi
            $targetKelompokUsers = $this->getTargetKelompokUsers($isSemua, $kelompokIds);
            $periodeLabel = \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y') . ' s/d ' . \Carbon\Carbon::parse($tanggalSelesai)->format('d-m-Y');
            foreach ($targetKelompokUsers as $kelompokUser) {
                Notifikasi::create([
                    'user_id' => $kelompokUser->user_id,
                    'pesan'   => 'Jadwal pelaporan' . ($request->subjek ? ' "' . $request->subjek . '"' : '') . ' periode ' . $periodeLabel . ' telah diperbarui.',
                    'is_read' => false,
                ]);
            }

            // Kirim Notifikasi ke Lembaga terkait
            $targetLembagaUserIds = $this->getTargetLembagaUserIds($isSemua, $kelompokIds);
            foreach ($targetLembagaUserIds as $lembagaUserId) {
                Notifikasi::create([
                    'user_id' => $lembagaUserId,
                    'pesan'   => 'Jadwal pelaporan' . ($request->subjek ? ' "' . $request->subjek . '"' : '') . ' periode ' . $periodeLabel . ' telah diperbarui untuk kelompok binaan Anda.',
                    'is_read' => false,
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Jadwal pelaporan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui jadwal: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        $jadwal = JadwalPelaporan::where('jadwal_id', $id)
                    ->where('user_id_seksi', Auth::user()->user_id)
                    ->firstOrFail();

        // Enforce constraint: cannot delete if already active/finished
        $today = now()->toDateString();
        if ($today >= \Carbon\Carbon::parse($jadwal->tanggal_mulai)->toDateString()) {
            return redirect()->back()->withErrors(['error' => 'Jadwal yang sudah aktif atau berakhir tidak dapat dihapus.']);
        }

        // Enforce constraint: cannot delete if there are reports associated
        if ($jadwal->laporans()->exists()) {
            return redirect()->back()->withErrors(['error' => 'Jadwal tidak dapat dihapus karena sudah memiliki laporan terkait.']);
        }

        DB::beginTransaction();
        try {
            // Delete related kelompok assignments
            JadwalKelompokUsaha::where('jadwal_id', $jadwal->jadwal_id)->delete();
            $jadwal->delete();
            DB::commit();
            return redirect()->back()->with('success', 'Jadwal pelaporan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal menghapus jadwal: ' . $e->getMessage()]);
        }
    }

    /**
     * Cek overlap jadwal per kelompok yang terpengaruh.
     * Mengecek apakah ada jadwal lain yang bentrok dari sisi tanggal
     * untuk kelompok yang sama (termasuk jadwal is_semua).
     */
    private function checkOverlap(string $mulai, string $selesai, bool $isSemua, array $kelompokIds, ?string $excludeId = null): ?string
    {
        $overlapping = JadwalPelaporan::when($excludeId, fn($q) => $q->where('jadwal_id', '!=', $excludeId))
            ->where(function ($q) use ($mulai, $selesai) {
                $q->whereBetween('tanggal_mulai', [$mulai, $selesai])
                  ->orWhereBetween('tanggal_selesai', [$mulai, $selesai])
                  ->orWhere(function ($q) use ($mulai, $selesai) {
                      $q->where('tanggal_mulai', '<=', $mulai)
                        ->where('tanggal_selesai', '>=', $selesai);
                  });
            })
            ->where(function ($q) use ($isSemua, $kelompokIds) {
                // Selalu bentrok dengan jadwal is_semua
                $q->where('is_semua', true);
                // Jika jadwal baru juga is_semua, bentrok dengan jadwal apapun
                if ($isSemua) {
                    $q->orWhere('is_semua', false);
                } elseif (count($kelompokIds) > 0) {
                    // Bentrok jika ada kelompok yang sama
                    $q->orWhereHas('kelompoks', function ($q) use ($kelompokIds) {
                        $q->whereIn('jadwal_kelompok_usaha.kelompok_id', $kelompokIds);
                    });
                }
            })
            ->exists();

        if ($overlapping) {
            return 'Rentang tanggal yang dipilih bentrok dengan jadwal yang sudah ada untuk kelompok terkait.';
        }

        return null;
    }

    /**
     * Ambil user kelompok usaha yang menjadi target notifikasi.
     */
    private function getTargetKelompokUsers(bool $isSemua, array $kelompokIds): \Illuminate\Support\Collection
    {
        $role = Role::whereIn('role_name', ['Kelompok Binaan', 'Kelompok Usaha'])->first();
        if (!$role) return collect();

        if ($isSemua) {
            return User::where('role_id', $role->role_id)
                ->whereHas('kelompokBinaan', function ($q) {
                    $q->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('kelompok_usaha_sub_produk')
                            ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
                            ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
                            ->whereColumn('kelompok_usaha_sub_produk.kelompok_id', 'kelompok_usaha.kelompok_id')
                            ->where('produk.indikator_pelaporan', 'target')
                            ->whereNull('kelompok_usaha_sub_produk.target_sub_produk');
                    });
                })
                ->get();
        }

        if (empty($kelompokIds)) return collect();

        return User::where('role_id', $role->role_id)
            ->whereHas('kelompokBinaan', function ($q) use ($kelompokIds) {
                $q->whereIn('kelompok_id', $kelompokIds);
            })
            ->get();
    }

    /**
     * Ambil user_id lembaga yang terkait dengan kelompok target (unik).
     */
    private function getTargetLembagaUserIds(bool $isSemua, array $kelompokIds): array
    {
        if ($isSemua) {
            $kelompoks = KelompokUsaha::whereNotNull('lembaga_id')->with('lembaga.user')->get();
        } else {
            if (empty($kelompokIds)) return [];
            $kelompoks = KelompokUsaha::whereIn('kelompok_id', $kelompokIds)
                ->whereNotNull('lembaga_id')
                ->with('lembaga.user')
                ->get();
        }

        $userIds = [];
        foreach ($kelompoks as $k) {
            if ($k->lembaga && $k->lembaga->user) {
                $userIds[$k->lembaga->user->user_id] = true;
            }
        }
        return array_keys($userIds);
    }
}
