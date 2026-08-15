<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenPelaporan extends Model
{
    use HasFactory;

    protected $table = 'dokumen_pelaporan';
    protected $primaryKey = 'dokumen_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->dokumen_id) {
                $last = static::orderBy('dokumen_id', 'desc')->first();
                $lastNumber = $last ? (int) substr($last->dokumen_id, 3) : 0;
                $model->dokumen_id = 'DKM' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    protected $fillable = [
        'dokumen_id',
        'laporan_id',
        'file_path',
        'keterangan',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id', 'laporan_id');
    }
}
