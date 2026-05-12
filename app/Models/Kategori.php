<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $fillable = ['nama', 'kode', 'deskripsi'];

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class, 'kategori_id');
    }

    public function getJumlahBarangAttribute(): int
    {
        return $this->barangs()->count();
    }

    /**
     * Generate shelf location code based on category code
     * Format: [KODE]-[RAK]-[BARIS]
     * Example: AYM-A-1 (Ayam, Rak A, Baris 1)
     */
    public function getLokasiRakAttribute(): string
    {
        if (!$this->kode) {
            return 'TBD'; // To Be Determined
        }

        // Generate rack letter (A, B, C, D, E) based on category ID
        $rakLetter = chr(65 + (($this->id - 1) % 5)); // A-E rotation

        // Generate row number (1-4) based on category ID
        $baris = (($this->id - 1) % 4) + 1;

        return "{$this->kode}-{$rakLetter}-{$baris}";
    }

    /**
     * Get full shelf location description
     */
    public function getLokasiRakLengkapAttribute(): string
    {
        $lokasi = $this->lokasi_rak;
        return "Rak {$lokasi}";
    }
}
