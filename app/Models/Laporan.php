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
        $jadwal = $this->relationLoaded('jadwal') 
            ? $this->getRelation('jadwal') 
            : ($this->jadwal_id ? $this->jadwal : null);

        if (!$jadwal || !$this->created_at) {
            return false;
        }
        $dueDate = \Carbon\Carbon::parse($jadwal->tanggal_selesai)->endOfDay();
        $createdAt = \Carbon\Carbon::parse($this->created_at);
        return $createdAt->gt($dueDate);
    }

    public function getJumlahHariTerlambatAttribute()
    {
        if (!$this->is_terlambat) {
            return 0;
        }
        $jadwal = $this->relationLoaded('jadwal') 
            ? $this->getRelation('jadwal') 
            : ($this->jadwal_id ? $this->jadwal : null);

        if (!$jadwal) {
            return 0;
        }

        $dueDate = \Carbon\Carbon::parse($jadwal->tanggal_selesai)->endOfDay();
        $createdAt = \Carbon\Carbon::parse($this->created_at);

        $seconds = $dueDate->diffInSeconds($createdAt, false);
        if ($seconds <= 0) {
            return 0;
        }

        return (int) max(1, ceil($seconds / 86400));
    }

    public function getKeteranganKeterlambatanAttribute()
    {
        if (!$this->is_terlambat) {
            return 'Tepat Waktu';
        }
        $days = $this->jumlah_hari_terlambat;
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function getIdentitasPelaporAttribute()
    {
        $kelompok = $this->kelompokUsaha;
        $userKelompok = $kelompok?->user;
        $lembaga = $kelompok?->lembaga;
        $userLembaga = $lembaga?->user;
        $penyuluh = $kelompok?->penyuluh;
        $userPenyuluh = $penyuluh?->user;

        $creator = $this->creator;

        $isLembagaCreator = false;
        if ($creator) {
            $isLembagaCreator = ($creator->role && $creator->role->role_name === 'Lembaga');
        } elseif ($this->created_by && $userLembaga && $this->created_by === $userLembaga->user_id) {
            $isLembagaCreator = true;
        }

        $namaPelapor = $isLembagaCreator 
            ? ($lembaga?->nama_lembaga ?? $creator?->nama ?? 'Lembaga Pembina')
            : ($kelompok?->nama_usaha ?? $creator?->nama ?? 'Kelompok Binaan');

        $tipePelapor = $isLembagaCreator ? 'Lembaga Pembina' : 'Kelompok Binaan';

        // Nama akun penginput: Utamakan nama creator, jika null fallback ke nama pengelola kelompok / nama kelompok
        $akunPenginput = $creator 
            ? $creator->nama 
            : ($userKelompok?->nama ?? $kelompok?->nama_usaha ?? 'Kelompok Binaan');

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
