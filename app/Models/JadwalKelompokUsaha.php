<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class JadwalKelompokUsaha extends Pivot
{
    protected $table = 'jadwal_kelompok_usaha';
    protected $primaryKey = 'jadwal_kelompok_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->jadwal_kelompok_id) {
                $last = static::orderBy('jadwal_kelompok_id', 'desc')->first();
                $lastNumber = $last ? (int) substr($last->jadwal_kelompok_id, 3) : 0;
                $model->jadwal_kelompok_id = 'JKU' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    protected $fillable = [
        'jadwal_kelompok_id',
        'jadwal_id',
        'kelompok_id',
    ];
}
