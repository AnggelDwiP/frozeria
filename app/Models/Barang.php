<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = [
        'nama', 'kategori_id', 'jumlah_stok', 'stok_minimum',
        'satuan', 'harga_jual', 'harga_beli',
        'berat_ukuran', 'lokasi_simpan', 'deskripsi', 'foto',
    ];

    protected $casts = [
        'jumlah_stok'  => 'integer',
        'stok_minimum' => 'integer',
        'harga_jual'   => 'integer',
        'harga_beli'   => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically generate lokasi_simpan when saving
        static::saving(function ($model) {
            if ($model->kategori_id) {
                $kategori = Kategori::find($model->kategori_id);
                if ($kategori && $kategori->kode) {
                    $model->lokasi_simpan = $kategori->kode . '-' . $model->id;
                }
            }
        });
    }

    /* ── Accessor: status stok ── */
    public function getStatusStokAttribute(): string
    {
        if ($this->jumlah_stok === 0) return 'habis';
        if ($this->jumlah_stok < $this->stok_minimum) return 'menipis';
        return 'aman';
    }

    /* ── Accessor: harga format Rupiah ── */
    public function getHargaJualFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }

    public function getHargaBeliFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_beli, 0, ',', '.');
    }

    /* ── Foto URL ── */
    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/no-image.png');
    }
}
