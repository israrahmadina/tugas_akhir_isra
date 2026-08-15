<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubProduk extends Model
{
    use HasFactory;

    protected $table = 'sub_produk';
    protected $primaryKey = 'sub_produk_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->sub_produk_id) {
                $lastId = static::orderBy('sub_produk_id', 'desc')->first();
                if (!$lastId) {
                    $model->sub_produk_id = 'SUB001';
                } else {
                    $number = (int) substr($lastId->sub_produk_id, 3);
                    $model->sub_produk_id = 'SUB' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
                }
            }
        });
    }

    protected $fillable = [
        'sub_produk_id',
        'produk_id',
        'nama_sub_produk',
        'satuan',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    public function kelompokUsahas()
    {
        return $this->belongsToMany(KelompokUsaha::class, 'kelompok_usaha_sub_produk', 'sub_produk_id', 'kelompok_id')
            ->using(KelompokUsahaSubProduk::class)
            ->withPivot('kelompok_sub_id', 'target_sub_produk', 'foto_produk');
    }
}
