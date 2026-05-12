<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all barang with their kategori kode
        $barangs = DB::table('barangs')
            ->join('kategoris', 'barangs.kategori_id', '=', 'kategoris.id')
            ->select('barangs.id', 'kategoris.kode')
            ->get();

        // Update lokasi_simpan for each barang
        foreach ($barangs as $barang) {
            $lokasiSimpan = $barang->kode . '-' . $barang->id;
            
            DB::table('barangs')
                ->where('id', $barang->id)
                ->update(['lokasi_simpan' => $lokasiSimpan]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Clear lokasi_simpan on rollback
        DB::table('barangs')->update(['lokasi_simpan' => null]);
    }
};
