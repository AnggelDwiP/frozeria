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
        // Find categories with barang and assign codes
        $kategorisWithBarang = DB::table('kategoris')
            ->leftJoin('barangs', 'kategoris.id', '=', 'barangs.kategori_id')
            ->select('kategoris.id', 'kategoris.nama', DB::raw('COUNT(barangs.id) as barang_count'))
            ->groupBy('kategoris.id', 'kategoris.nama')
            ->having(DB::raw('COUNT(barangs.id)'), '>', 0)
            ->get();

        // Assign codes based on category name
        $codeMap = [
            'Ayam'      => 'AYM',
            'Seafood'   => 'SFD',
            'Sapi'      => 'SAP',
            'Sayuran'   => 'SAY',
            'Siap Saji' => 'SJS',
        ];

        foreach ($kategorisWithBarang as $kat) {
            $code = $codeMap[$kat->nama] ?? strtoupper(substr($kat->nama, 0, 3));
            DB::table('kategoris')
                ->where('id', $kat->id)
                ->update(['kode' => $code]);
        }

        // Delete categories without barang
        $kategorisWithoutBarang = DB::table('kategoris')
            ->leftJoin('barangs', 'kategoris.id', '=', 'barangs.kategori_id')
            ->select('kategoris.id')
            ->groupBy('kategoris.id')
            ->having(DB::raw('COUNT(barangs.id)'), '=', 0)
            ->pluck('kategoris.id');

        if ($kategorisWithoutBarang->count() > 0) {
            DB::table('kategoris')
                ->whereIn('id', $kategorisWithoutBarang)
                ->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is destructive, so we won't provide a reverse
    }
};
