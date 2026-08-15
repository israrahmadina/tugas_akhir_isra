<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';
    protected $primaryKey = 'laporan_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'update_at';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->laporan_id) {
                $last = static::orderBy('laporan_id', 'desc')->first();
                $lastNumber = $last ? (int) substr($last->laporan_id, 3) : 0;
                $model->laporan_id = 'LPR' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    protected $fillable = [
        'laporan_id',
        'jadwal_id',
        'kelompok_id',
        'sub_produk_id',
        'jumlah_produksi',
        'jumlah_stup_awal',
        'jumlah_stup',
        'jumlah_wna',
        'jumlah_wni',
        'status_verifikasi_penyuluh',
        'status_validasi_seksi',
        'target_laporan',
        'created_by',
    ];

    protected $casts = [
        'jumlah_produksi'  => 'integer',
        'jumlah_stup_awal' => 'integer',
        'jumlah_stup'      => 'integer',
        'jumlah_wna'       => 'integer',
        'jumlah_wni'       => 'integer',
        'target_laporan'   => 'float',
    ];

    public function getPersentaseTargetAttribute()
    {
        $target = $this->target_laporan ?: 0;
        return $target > 0 ? round(($this->jumlah_produksi / $target) * 100, 2) : 0;
    }

    public function getIsTerlambatAttribute()
    {
        if (!$this->jadwal || !$this->created_at) {
            return false;
        }
        $dueDate = \Carbon\Carbon::parse($this->jadwal->tanggal_selesai)->endOfDay();
        return $this->created_at->gt($dueDate);
    }

    public function getJumlahHariTerlambatAttribute()
    {
        if (!$this->is_terlambat) {
            return 0;
        }
        $dueDate = \Carbon\Carbon::parse($this->jadwal->tanggal_selesai)->endOfDay();
        return $this->created_at->diffInDays($dueDate);
    }

    public function getKeteranganKeterlambatanAttribute()
    {
        if (!$this->is_terlambat) {
            return 'Tepat Waktu';
        }
        $days = $this->jumlah_hari_terlambat;
        if ($days == 0) {
            return 'Terlambat';
        }
        return 'Terlambat ' . $days . ' hari';
    }

    public function subProduk()
    {
        return $this->belongsTo(SubProduk::class, 'sub_produk_id', 'sub_produk_id');
    }

    public function kelompokUsaha()
    {
        return $this->belongsTo(KelompokUsaha::class, 'kelompok_id', 'kelompok_id');
    }

    public function kelompokBinaan()
    {
        return $this->belongsTo(KelompokUsaha::class, 'kelompok_id', 'kelompok_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalPelaporan::class, 'jadwal_id', 'jadwal_id');
    }

    public function dokumens()
    {
        return $this->hasMany(DokumenPelaporan::class, 'laporan_id', 'laporan_id');
    }

    public function buktis()
    {
        return $this->dokumens();
    }

    public function riwayatVerifikasis()
    {
        return $this->hasMany(RiwayatVerifikasi::class, 'laporan_id', 'laporan_id');
    }

    public function getIdentitasPelaporAttribute()
    {
        $kelompok = $this->kelompokUsaha;
        $userKelompok = $kelompok?->user;
        $lembaga = $kelompok?->lembaga;
        $userLembaga = $lembaga?->user;
        $penyuluh = $kelompok?->penyuluh;
        $userPenyuluh = $penyuluh?->user;

        // Bandingkan created_by langsung dengan user_id kelompok / lembaga tanpa relasi ke user
        $createdBy = $this->created_by;
        $kelompokUserId = $userKelompok?->user_id;
        $lembagaUserId = $userLembaga?->user_id;

        $isLembagaCreator = false;
        if ($createdBy && $lembagaUserId && $createdBy === $lembagaUserId) {
            $isLembagaCreator = true;
        } elseif ($createdBy && $kelompokUserId && $createdBy === $kelompokUserId) {
            $isLembagaCreator = false;
        } else {
            // Fallback: jika created_by diinput oleh Lembaga namun beda ID atau diinput akun Lembaga
            $isLembagaCreator = ($createdBy && $createdBy !== $kelompokUserId);
        }

        $namaPelapor = $isLembagaCreator 
            ? ($lembaga?->nama_lembaga ?? 'Lembaga Pembina')
            : ($kelompok?->nama_usaha ?? 'Kelompok Usaha');

        $tipePelapor = $isLembagaCreator ? 'Lembaga Pembina' : 'Kelompok Usaha';
        $akunPenginput = $isLembagaCreator ? ($userLembaga?->nama ?? '-') : ($userKelompok?->nama ?? '-');

        return [
            'nama_pelapor'             => $namaPelapor,
            'tipe_pelapor'             => $tipePelapor,
            'is_lembaga'               => $isLembagaCreator,
            'nama_kelompok'            => $kelompok?->nama_usaha ?? 'Kelompok Binaan',
            'nama_pengelola_kelompok'  => $userKelompok?->nama ?? '-',
            'email_kelompok'           => $userKelompok?->email ?? '-',
            'kontak_kelompok'          => $userKelompok?->contact_person ?? '-',
            'nama_lembaga'             => $lembaga?->nama_lembaga ?? 'Tidak Terhubung Lembaga',
            'nama_pengelola_lembaga'   => $userLembaga?->nama ?? '-',
            'email_lembaga'            => $userLembaga?->email ?? '-',
            'kontak_lembaga'           => $userLembaga?->contact_person ?? '-',
            'nama_penyuluh'            => $userPenyuluh?->nama ?? '-',
            'nip_penyuluh'             => $penyuluh?->nip_penyuluh ?? '-',
            'akun_penginput'           => $akunPenginput,
        ];
    }
}
