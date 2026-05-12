<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $barangs = [
            // Ayam (kategori_id=1)
            ['nama' => 'Ayam Nugget Crispy',     'kategori_id' => 1, 'jumlah_stok' => 120, 'stok_minimum' => 20, 'satuan' => 'pcs',  'harga_jual' => 35000, 'harga_beli' => 28000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak A-3', 'deskripsi' => 'Nugget ayam dengan lapisan tepung crispy, cocok untuk camilan atau bekal. Tersedia dalam kemasan 500 gr berisi ±20 pcs.', 'foto' => null],
            ['nama' => 'Ayam Fillet Beku',        'kategori_id' => 1, 'jumlah_stok' => 45,  'stok_minimum' => 20, 'satuan' => 'pack', 'harga_jual' => 42000, 'harga_beli' => 34000, 'berat_ukuran' => '1 kg',     'lokasi_simpan' => 'Rak A-1', 'deskripsi' => 'Fillet dada ayam tanpa tulang, beku segar, cocok untuk berbagai masakan.', 'foto' => null],
            ['nama' => 'Sosis Ayam Premium',      'kategori_id' => 1, 'jumlah_stok' => 15,  'stok_minimum' => 20, 'satuan' => 'pack', 'harga_jual' => 28000, 'harga_beli' => 21000, 'berat_ukuran' => '300 gram', 'lokasi_simpan' => 'Rak A-2', 'deskripsi' => 'Sosis ayam berbumbu premium, tanpa pengawet tambahan.', 'foto' => null],
            ['nama' => 'Chicken Strip Beku',      'kategori_id' => 1, 'jumlah_stok' => 60,  'stok_minimum' => 20, 'satuan' => 'pack', 'harga_jual' => 38000, 'harga_beli' => 30000, 'berat_ukuran' => '400 gram', 'lokasi_simpan' => 'Rak A-4', 'deskripsi' => 'Potongan ayam berlapis tepung renyah, siap goreng.', 'foto' => null],
            ['nama' => 'Nugget Ayam Sayur',       'kategori_id' => 1, 'jumlah_stok' => 0,   'stok_minimum' => 20, 'satuan' => 'pcs',  'harga_jual' => 32000, 'harga_beli' => 25000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak A-3', 'deskripsi' => 'Nugget ayam dengan campuran sayuran wortel dan brokoli.', 'foto' => null],
            // Seafood (kategori_id=2)
            ['nama' => 'Dim Sum Udang',            'kategori_id' => 2, 'jumlah_stok' => 0,   'stok_minimum' => 15, 'satuan' => 'box',  'harga_jual' => 45000, 'harga_beli' => 36000, 'berat_ukuran' => '200 gram', 'lokasi_simpan' => 'Rak B-1', 'deskripsi' => 'Dim sum isi udang segar, 10 pcs per box. Kukus atau goreng.', 'foto' => null],
            ['nama' => 'Udang Tempura Beku',       'kategori_id' => 2, 'jumlah_stok' => 30,  'stok_minimum' => 15, 'satuan' => 'pack', 'harga_jual' => 55000, 'harga_beli' => 44000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak B-2', 'deskripsi' => 'Udang berbalut tepung tempura, siap goreng, renyah sempurna.', 'foto' => null],
            ['nama' => 'Cumi Ring Crispy',         'kategori_id' => 2, 'jumlah_stok' => 18,  'stok_minimum' => 15, 'satuan' => 'pack', 'harga_jual' => 48000, 'harga_beli' => 38000, 'berat_ukuran' => '300 gram', 'lokasi_simpan' => 'Rak B-1', 'deskripsi' => 'Cumi cincin berlapis tepung crispy, cocok sebagai camilan laut.', 'foto' => null],
            ['nama' => 'Otak-Otak Ikan',           'kategori_id' => 2, 'jumlah_stok' => 50,  'stok_minimum' => 15, 'satuan' => 'pcs',  'harga_jual' => 25000, 'harga_beli' => 18000, 'berat_ukuran' => '250 gram', 'lokasi_simpan' => 'Rak B-3', 'deskripsi' => 'Otak-otak berbahan ikan tenggiri, dibungkus daun pisang.', 'foto' => null],
            ['nama' => 'Bakso Ikan Beku',          'kategori_id' => 2, 'jumlah_stok' => 8,   'stok_minimum' => 15, 'satuan' => 'pack', 'harga_jual' => 30000, 'harga_beli' => 23000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak B-2', 'deskripsi' => 'Bakso ikan kenyal dan gurih, cocok untuk kuah atau tumisan.', 'foto' => null],
            // Sapi (kategori_id=3)
            ['nama' => 'Sosis Sapi Premium',       'kategori_id' => 3, 'jumlah_stok' => 15,  'stok_minimum' => 20, 'satuan' => 'pack', 'harga_jual' => 28000, 'harga_beli' => 21000, 'berat_ukuran' => '300 gram', 'lokasi_simpan' => 'Rak C-1', 'deskripsi' => 'Sosis sapi 100% daging sapi tanpa campuran ayam.', 'foto' => null],
            ['nama' => 'Bakso Urat Sapi',          'kategori_id' => 3, 'jumlah_stok' => 60,  'stok_minimum' => 20, 'satuan' => 'pack', 'harga_jual' => 22000, 'harga_beli' => 16000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak C-2', 'deskripsi' => 'Bakso dengan urat sapi asli, tekstur kenyal dan gurih.', 'foto' => null],
            ['nama' => 'Daging Giling Sapi Beku',  'kategori_id' => 3, 'jumlah_stok' => 0,   'stok_minimum' => 20, 'satuan' => 'pack', 'harga_jual' => 65000, 'harga_beli' => 52000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak C-1', 'deskripsi' => 'Daging sapi giling segar yang dibekukan, siap olah.', 'foto' => null],
            ['nama' => 'Burger Patty Sapi',        'kategori_id' => 3, 'jumlah_stok' => 25,  'stok_minimum' => 20, 'satuan' => 'pcs',  'harga_jual' => 18000, 'harga_beli' => 13000, 'berat_ukuran' => '100 gram', 'lokasi_simpan' => 'Rak C-3', 'deskripsi' => 'Patty burger daging sapi, 100 gram per pcs, siap panggang.', 'foto' => null],
            ['nama' => 'Rendang Beku',             'kategori_id' => 3, 'jumlah_stok' => 40,  'stok_minimum' => 20, 'satuan' => 'pack', 'harga_jual' => 75000, 'harga_beli' => 60000, 'berat_ukuran' => '300 gram', 'lokasi_simpan' => 'Rak C-2', 'deskripsi' => 'Rendang sapi siap makan, tinggal dipanaskan.', 'foto' => null],
            // Sayuran (kategori_id=4)
            ['nama' => 'Edamame Beku',             'kategori_id' => 4, 'jumlah_stok' => 0,   'stok_minimum' => 10, 'satuan' => 'pack', 'harga_jual' => 18000, 'harga_beli' => 13000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak D-1', 'deskripsi' => 'Edamame rebus beku, kaya protein nabati, snack sehat.', 'foto' => null],
            ['nama' => 'Jagung Manis Beku',        'kategori_id' => 4, 'jumlah_stok' => 35,  'stok_minimum' => 10, 'satuan' => 'pack', 'harga_jual' => 15000, 'harga_beli' => 10000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak D-1', 'deskripsi' => 'Jagung manis pipil beku, cocok untuk sup atau tumisan.', 'foto' => null],
            ['nama' => 'Brokoli Beku',             'kategori_id' => 4, 'jumlah_stok' => 12,  'stok_minimum' => 10, 'satuan' => 'pack', 'harga_jual' => 20000, 'harga_beli' => 14000, 'berat_ukuran' => '500 gram', 'lokasi_simpan' => 'Rak D-2', 'deskripsi' => 'Brokoli potong beku, dibekukan segar tanpa blanching berlebih.', 'foto' => null],
            ['nama' => 'Mixed Vegetable Beku',     'kategori_id' => 4, 'jumlah_stok' => 55,  'stok_minimum' => 10, 'satuan' => 'pack', 'harga_jual' => 17000, 'harga_beli' => 12000, 'berat_ukuran' => '1 kg',     'lokasi_simpan' => 'Rak D-2', 'deskripsi' => 'Campuran wortel, buncis, jagung, dan kacang polong beku.', 'foto' => null],
            // Siap Saji (kategori_id=5)
            ['nama' => 'Pizza Mini Beku',          'kategori_id' => 5, 'jumlah_stok' => 22,  'stok_minimum' => 15, 'satuan' => 'box',  'harga_jual' => 55000, 'harga_beli' => 44000, 'berat_ukuran' => '2 pcs',    'lokasi_simpan' => 'Rak E-1', 'deskripsi' => 'Pizza mini dengan topping keju mozzarella dan daging, 2 pcs per box.', 'foto' => null],
            ['nama' => 'Lasagna Beku',             'kategori_id' => 5, 'jumlah_stok' => 5,   'stok_minimum' => 15, 'satuan' => 'box',  'harga_jual' => 68000, 'harga_beli' => 54000, 'berat_ukuran' => '300 gram', 'lokasi_simpan' => 'Rak E-2', 'deskripsi' => 'Lasagna daging dengan saus bolognese dan bechamel, siap panggang.', 'foto' => null],
            ['nama' => 'Gyoza Beku',               'kategori_id' => 5, 'jumlah_stok' => 33,  'stok_minimum' => 15, 'satuan' => 'box',  'harga_jual' => 35000, 'harga_beli' => 27000, 'berat_ukuran' => '200 gram', 'lokasi_simpan' => 'Rak E-1', 'deskripsi' => 'Gyoza isi daging dan sayuran, kulit tipis, cocok kukus atau goreng.', 'foto' => null],
            ['nama' => 'Takoyaki Beku',            'kategori_id' => 5, 'jumlah_stok' => 19,  'stok_minimum' => 15, 'satuan' => 'box',  'harga_jual' => 40000, 'harga_beli' => 32000, 'berat_ukuran' => '10 pcs',   'lokasi_simpan' => 'Rak E-3', 'deskripsi' => 'Takoyaki bola gurita ala Jepang, 10 pcs per box, siap panggang.', 'foto' => null],
            ['nama' => 'Samosa Sayuran Beku',      'kategori_id' => 5, 'jumlah_stok' => 0,   'stok_minimum' => 15, 'satuan' => 'pcs',  'harga_jual' => 8000,  'harga_beli' => 5500,  'berat_ukuran' => '80 gram',  'lokasi_simpan' => 'Rak E-2', 'deskripsi' => 'Samosa berisi sayuran dan kentang berbumbu, kulit renyah.', 'foto' => null],
        ];

        foreach ($barangs as &$b) {
            $b['created_at'] = now();
            $b['updated_at'] = now();
        }

        DB::table('barangs')->insert($barangs);
    }
}
