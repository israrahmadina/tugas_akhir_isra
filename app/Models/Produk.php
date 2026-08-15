<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'produk_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->produk_id) {
                $lastId = static::orderBy('produk_id', 'desc')->first();
                if (!$lastId) {
                    $model->produk_id = 'PRD001';
                } else {
                    $number = (int) substr($lastId->produk_id, 3);
                    $model->produk_id = 'PRD' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
                }
            }
        });
    }

    protected $fillable = [
        'produk_id',
        'kategori_id',
        'nama_produk',
        'tipe_produk',
        'jenis_pelaporan',
        'indikator_pelaporan',
    ];

    protected $casts = [];

    protected $appends = [
        'aturan_pelaporan',
        'menggunakan_stup',
        'menggunakan_pengunjung',
        'menggunakan_target',
    ];

    public function getAturanPelaporanAttribute()
    {
        if ($this->tipe_produk === 'punya_sub_produk') {
            return $this->jenis_pelaporan ?: 'per_sub_produk';
        }
        return $this->indikator_pelaporan ?: 'tunggal';
    }

    public function getMenggunakanStupAttribute()
    {
        return $this->indikator_pelaporan === 'stup';
    }

    public function getMenggunakanPengunjungAttribute()
    {
        return $this->indikator_pelaporan === 'pengunjung';
    }

    public function getMenggunakanTargetAttribute()
    {
        return $this->indikator_pelaporan === 'target';
    }

    public function kategoriProduk()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id', 'kategori_id');
    }

    public function subProduks()
    {
        return $this->hasMany(SubProduk::class, 'produk_id', 'produk_id');
    }

    public function kelompokUsahas()
    {
        return KelompokUsaha::whereHas('subProduks', function ($q) {
            $q->where('produk_id', $this->produk_id);
        });
    }
}
