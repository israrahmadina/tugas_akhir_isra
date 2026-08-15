<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokUsaha extends Model
{
    use HasFactory;

    protected $table = 'kelompok_usaha';
    protected $primaryKey = 'kelompok_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'update_at';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->kelompok_id) {
                $lastId = static::orderBy('kelompok_id', 'desc')->first();
                if (!$lastId) {
                    $model->kelompok_id = 'KLU001';
                } else {
                    $number = (int) substr($lastId->kelompok_id, 3);
                    $model->kelompok_id = 'KLU' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
                }
            }
        });
    }

    protected $fillable = [
        'kelompok_id',
        'user_id',
        'nip_penyuluh',
        'lembaga_id',
        'nama_usaha',
        'legalitas_perizinan',
        'deskripsi',
        'alamat_lengkap',
        'jenis_kelompok_binaan',
        'skema',
        'tahun_berdiri',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class, 'lembaga_id', 'lembaga_id');
    }

    public function penyuluh()
    {
        return $this->belongsTo(Penyuluh::class, 'nip_penyuluh', 'nip_penyuluh');
    }

    private function customSubProdukRelation($relationName)
    {
        $anonymousRelation = new class(
            SubProduk::query(),
            $this,
            'kelompok_usaha_sub_produk',
            'kelompok_id',
            'sub_produk_id',
            'kelompok_id',
            'sub_produk_id',
            $relationName
        ) extends \Illuminate\Database\Eloquent\Relations\BelongsToMany {
            protected function formatAttachRecords($ids, $attributes)
            {
                $records = parent::formatAttachRecords($ids, $attributes);
                
                $last = \Illuminate\Support\Facades\DB::table('kelompok_usaha_sub_produk')
                    ->orderBy('kelompok_sub_id', 'desc')
                    ->first();
                $lastNumber = $last ? (int) substr($last->kelompok_sub_id, 3) : 0;
                
                $i = 1;
                foreach ($records as $id => &$record) {
                    if (empty($record['kelompok_sub_id'])) {
                        $record['kelompok_sub_id'] = 'KLS' . str_pad($lastNumber + $i, 3, '0', STR_PAD_LEFT);
                        $i++;
                    }
                }
                return $records;
            }
        };

        return $anonymousRelation
            ->using(KelompokUsahaSubProduk::class)
            ->withPivot('kelompok_sub_id', 'foto_produk', 'target_sub_produk');
    }

    public function subProduks()
    {
        return $this->customSubProdukRelation('subProduks');
    }

    public function subProduk()
    {
        return $this->customSubProdukRelation('subProduk');
    }

    public function produk()
    {
        return $this->hasOne(Produk::class, 'produk_id', 'produk_id');
    }

    public function __get($key)
    {
        if ($key === 'subProduk') {
            $relation = $this->getRelationValue('subProduk');
            if ($relation instanceof \Illuminate\Support\Collection) {
                return $relation->first();
            }
            if (is_array($relation)) {
                return count($relation) > 0 ? $relation[0] : null;
            }
            return $this->subProduks->first();
        }

        if ($key === 'produk') {
            $relation = $this->getRelationValue('produk');
            if ($relation instanceof \Illuminate\Support\Collection) {
                return $relation->first();
            }
            if (is_array($relation)) {
                return count($relation) > 0 ? $relation[0] : null;
            }
            $sp = $this->subProduk;
            return $sp ? $sp->produk : null;
        }

        if ($key === 'sub_produk_id') {
            $sp = $this->subProduk;
            return $sp ? $sp->sub_produk_id : null;
        }

        if ($key === 'produk_id') {
            $p = $this->produk;
            return $p ? $p->produk_id : null;
        }

        return parent::__get($key);
    }

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'kelompok_id', 'kelompok_id');
    }

    public function jadwals()
    {
        return $this->belongsToMany(JadwalPelaporan::class, 'jadwal_kelompok_usaha', 'kelompok_id', 'jadwal_id')
            ->using(JadwalKelompokUsaha::class)
            ->withPivot('jadwal_kelompok_id');
    }

    public function getFotoProdukAttribute()
    {
        if ($this->relationLoaded('subProduks')) {
            $pivot = $this->subProduks->first()?->pivot;
            return $pivot ? $pivot->foto_produk : null;
        }
        $pivot = $this->subProduks()->first()?->pivot;
        return $pivot ? $pivot->foto_produk : null;
    }

    public function getTargetAttribute()
    {
        if ($this->relationLoaded('subProduks')) {
            $pivot = $this->subProduks->first()?->pivot;
            return $pivot ? $pivot->target_sub_produk : null;
        }
        $pivot = $this->subProduks()->first()?->pivot;
        return $pivot ? $pivot->target_sub_produk : null;
    }

    public function getNamaKelompokAttribute()
    {
        return $this->nama_usaha;
    }

    public function getFormattedAlamatAttribute()
    {
        if (!$this->alamat_lengkap) {
            return '-';
        }

        $addr = json_decode($this->alamat_lengkap);
        if (json_last_error() === JSON_ERROR_NONE && is_object($addr)) {
            $parts = [];
            if (!empty($addr->detail)) {
                $parts[] = $addr->detail;
            }
            if (!empty($addr->desa->nama)) {
                $parts[] = 'Desa ' . $addr->desa->nama;
            }
            if (!empty($addr->kecamatan->nama)) {
                $parts[] = 'Kec. ' . $addr->kecamatan->nama;
            }
            if (!empty($addr->kabupaten->nama)) {
                $parts[] = $addr->kabupaten->nama;
            }
            if (!empty($addr->provinsi->nama)) {
                $parts[] = 'Provinsi ' . $addr->provinsi->nama;
            }
            return implode(', ', $parts);
        }

        return $this->alamat_lengkap;
    }

    public function getNamaProdukUtamaAttribute()
    {
        $sp = $this->subProduk;
        if (!$sp) {
            return $this->produk?->nama_produk ?? '-';
        }
        
        $p = $sp->produk;
        if (!$p) {
            return $sp->nama_sub_produk ?? '-';
        }
        
        if ($p->aturan_pelaporan === 'semua_sub_produk') {
            return $p->nama_produk;
        }
        
        return $sp->nama_sub_produk ?: $p->nama_produk;
    }

    public function getDaftarProdukAttribute()
    {
        $names = [];
        $grouped = $this->subProduks->groupBy('produk_id');
        
        foreach ($grouped as $produkId => $subProds) {
            $p = $subProds->first()->produk;
            if ($p) {
                if ($p->aturan_pelaporan === 'semua_sub_produk') {
                    $names[] = $p->nama_produk;
                } else {
                    foreach ($subProds as $sp) {
                        $names[] = $sp->nama_sub_produk ?: $p->nama_produk;
                    }
                }
            } else {
                foreach ($subProds as $sp) {
                    $names[] = $sp->nama_sub_produk ?? '-';
                }
            }
        }
        
        if (empty($names)) {
            $p = $this->produk;
            if ($p) {
                $names[] = $p->nama_produk;
            } else {
                $names[] = '-';
            }
        }
        
        return array_values(array_unique($names));
    }

    public function getDaftarKategoriAttribute()
    {
        $categories = [];
        foreach ($this->subProduks as $sp) {
            $cat = $sp->produk?->kategoriProduk?->nama_kategori;
            if ($cat) {
                $categories[] = $cat;
            }
        }
        if (empty($categories)) {
            $p = $this->produk;
            $cat = $p?->kategoriProduk?->nama_kategori;
            if ($cat) {
                $categories[] = $cat;
            } else {
                $categories[] = 'Umum';
            }
        }
        return array_values(array_unique($categories));
    }
}

