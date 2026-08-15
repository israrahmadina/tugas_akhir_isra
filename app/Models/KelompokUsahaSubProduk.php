<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class KelompokUsahaSubProduk extends Pivot
{
    protected $table = 'kelompok_usaha_sub_produk';
    protected $primaryKey = 'kelompok_sub_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->kelompok_sub_id) {
                $last = static::orderBy('kelompok_sub_id', 'desc')->first();
                $lastNumber = $last ? (int) substr($last->kelompok_sub_id, 3) : 0;
                $model->kelompok_sub_id = 'KLS' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    protected $fillable = [
        'kelompok_sub_id',
        'kelompok_id',
        'sub_produk_id',
        'foto_produk',
        'target_sub_produk',
    ];
}
