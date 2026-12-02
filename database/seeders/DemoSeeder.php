<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\FotoDetail;
use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use App\Models\PenyewaanDetail;
use App\Models\Spesifikasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        self::resetDemoData();
    }

    public static function ensureSeededWithAutoReset(): void
    {
        $hasDemoUsers = User::where('is_demo', true)->count() >= 3;
        $hasAlat = Alat::count() >= 50;

        if (! $hasDemoUsers || ! $hasAlat) {
            self::resetDemoData();
        }
    }

    public static function resetDemoData(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Pengembalian::truncate();
        PenyewaanDetail::truncate();
        Penyewaan::truncate();
        Keranjang::truncate();
        FotoDetail::truncate();
        Spesifikasi::truncate();
        Alat::truncate();
        Kategori::truncate();
        User::where('is_demo', true)->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $password = Hash::make('password');

        User::create([
            'nama' => 'Admin Demo',
            'email' => 'admin@sewain.demo',
            'notelp' => '081234567801',
            'alamat' => 'Jl. Sudirman No. 10, Jakarta Pusat',
            'password' => $password,
            'role' => 'admin',
            'is_demo' => true,
        ]);

        User::create([
            'nama' => 'Owner Demo',
            'email' => 'owner@sewain.demo',
            'notelp' => '081234567802',
            'alamat' => 'Jl. Gatot Subroto Kav. 22, Jakarta Selatan',
            'password' => $password,
            'role' => 'owner',
            'is_demo' => true,
        ]);

        $customerMain = User::create([
            'nama' => 'Rafi Pratama (Demo)',
            'email' => 'user@sewain.demo',
            'notelp' => '081234567803',
            'alamat' => 'Jl. Dharmahusada Indah Timur No. 23, Surabaya',
            'password' => $password,
            'role' => 'user',
            'is_demo' => true,
        ]);

        $customer2 = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@sewain.demo',
            'notelp' => '081234567804',
            'alamat' => 'Jl. Diponegoro No. 45, Bandung',
            'password' => $password,
            'role' => 'user',
            'is_demo' => true,
        ]);

        $customer3 = User::create([
            'nama' => 'Siti Aminah',
            'email' => 'siti@sewain.demo',
            'notelp' => '081234567805',
            'alamat' => 'Jl. Malioboro No. 12, Yogyakarta',
            'password' => $password,
            'role' => 'user',
            'is_demo' => true,
        ]);

        $kategoriList = [
            ['kategori' => 'Bakery & Kue', 'icon' => 'bi-cup-hot'],
            ['kategori' => 'Dapur Komersial', 'icon' => 'bi-fire'],
            ['kategori' => 'Kopi & Minuman', 'icon' => 'bi-cup-straw'],
            ['kategori' => 'Kemasan & Packaging', 'icon' => 'bi-box-seam'],
            ['kategori' => 'Konveksi & Tekstil', 'icon' => 'bi-scissors'],
            ['kategori' => 'Bengkel & Workshop', 'icon' => 'bi-tools'],
        ];

        $kategoris = [];
        foreach ($kategoriList as $item) {
            $kategoris[$item['kategori']] = Kategori::create($item);
        }

        $alatData = [
            // Bakery & Kue (10 items: 5 mixer + 5 oven)
            ['Bakery & Kue', 'Planetary Mixer 20 Liter Sinmag', 185000, 4, 'alat/prod_mixer_1.jpg', 'Mixer planetary kapasitas 20L dengan 3 pengaduk (whisk, beater, hook) untuk adonan roti, kue, dan krim.', '20 Liter', '1100 Watt', '3 Speed'],
            ['Bakery & Kue', 'Spiral Dough Mixer 30 Kg Fomac', 240000, 3, 'alat/prod_mixer_2.jpg', 'Mixer spiral heavy duty khusus adonan kalis roti manis, pizza, dan donat skala produksi.', '30 Kg', '1500 Watt', '2 Speed'],
            ['Bakery & Kue', 'Planetary Mixer 10 Liter Getra', 135000, 5, 'alat/prod_mixer_3.jpg', 'Mixer meja 10L stainless steel food grade, cocok untuk UMKM bakery dan pastry.', '10 Liter', '600 Watt', '3 Speed'],
            ['Bakery & Kue', 'Horizontal Dough Mixer 15 Kg', 165000, 3, 'alat/prod_mixer_4.jpg', 'Mesin pengaduk adonan horizontal untuk mie, kulit pastel, dan kerupuk.', '15 Kg', '1100 Watt', 'Stainless'],
            ['Bakery & Kue', 'Heavy Duty Spiral Mixer 50 Liter', 310000, 2, 'alat/prod_mixer_5.jpg', 'Mesin pengaduk adonan kapasitas industri 50L dengan timer otomatis dan pelindung mangkuk.', '50 Liter', '2200 Watt', 'Auto Timer'],
            ['Bakery & Kue', 'Oven Deck Gas 2 Dek 4 Loyang', 290000, 3, 'alat/prod_oven_1.jpg', 'Oven deck gas dengan pengatur suhu digital atas-bawah independen untuk hasil panggangan merata.', '4 Loyang', 'Gas LPG', '300°C Max'],
            ['Bakery & Kue', 'Convection Oven 5 Tray Listrik', 260000, 4, 'alat/prod_oven_2.jpg', 'Oven konveksi dengan sirkulasi udara panas merata, ideal untuk cookies, croissant, dan puff pastry.', '5 Tray', '4500 Watt', 'Sirkulasi Kipas'],
            ['Bakery & Kue', 'Oven Deck Gas 1 Dek 2 Loyang', 195000, 5, 'alat/prod_oven_3.jpg', 'Oven deck compact kapasitas 2 loyang standar 40x60cm untuk produksi harian.', '2 Loyang', 'Gas LPG', 'Digital Control'],
            ['Bakery & Kue', 'Rotary Rack Oven 16 Tray', 450000, 2, 'alat/prod_oven_4.jpg', 'Oven rak putar kapasitas besar 16 loyang untuk produksi roti massal dan katering.', '16 Tray', 'Gas / Diesel', 'Rotary Rack'],
            ['Bakery & Kue', 'Combi Steamer Oven Komersial', 380000, 2, 'alat/prod_oven_5.jpg', 'Oven multifungsi kombinasi uap dan panggang untuk bakery dan dapur restoran.', '6 Tray', '6000 Watt', 'Steam + Bake'],

            // Kopi & Minuman (5 items: 5 espresso)
            ['Kopi & Minuman', 'Mesin Espresso 2 Group Nuova Simonelli', 420000, 3, 'alat/prod_espresso_1.jpg', 'Mesin kopi espresso 2 group boiler besar untuk event bazar, pameran, dan coffee shop pop-up.', '2 Group', '3200 Watt', '11 Liter'],
            ['Kopi & Minuman', 'Mesin Espresso 1 Group La Marzocco', 350000, 4, 'alat/prod_espresso_2.jpg', 'Mesin espresso single group dengan dual boiler PID control untuk ekstraksi konsisten.', '1 Group', '2200 Watt', 'Dual Boiler'],
            ['Kopi & Minuman', 'Semi-Auto Espresso Machine Commercial', 250000, 4, 'alat/prod_espresso_3.jpg', 'Mesin espresso komersial lengkap dengan steam wand kuat untuk latte art.', '1 Group', '1850 Watt', '15 Bar'],
            ['Kopi & Minuman', 'Mesin Kopi Espresso 2 Group Astoria', 390000, 2, 'alat/prod_espresso_4.jpg', 'Mesin espresso Italian-made dengan volumetric dosing otomatis untuk baristas.', '2 Group', '3400 Watt', 'Volumetric'],
            ['Kopi & Minuman', 'Super Automatic Coffee Machine', 280000, 3, 'alat/prod_espresso_5.jpg', 'Mesin kopi otomatis one-touch dengan grinder built-in untuk seminar dan kantor.', 'Auto Grinder', '1450 Watt', 'Touchscreen'],

            // Konveksi & Tekstil (5 items: 5 sewing)
            ['Konveksi & Tekstil', 'Mesin Jahit High Speed Juki DDL-8700', 95000, 8, 'alat/prod_sewing_1.jpg', 'Mesin jahit jarum 1 high speed dengan motor servo hemat listrik untuk produksi garmen.', '5500 spm', 'Servo 550W', 'Jarum 1'],
            ['Konveksi & Tekstil', 'Mesin Obras Benang 4 Jack E4', 110000, 6, 'alat/prod_sewing_2.jpg', 'Mesin obras 4 benang direct drive dengan lampu LED dan kecepatan tinggi.', '4 Benang', 'Servo 550W', '6000 spm'],
            ['Konveksi & Tekstil', 'Mesin Overdeck / Kamput Industri', 125000, 4, 'alat/prod_sewing_3.jpg', 'Mesin jahit overdeck 3 jarum untuk kelim kaos, celana, dan pakaian olahraga.', '3 Jarum', 'Servo 550W', 'Flatbed'],
            ['Konveksi & Tekstil', 'Mesin Jahit Walking Foot Heavy Duty', 145000, 3, 'alat/prod_sewing_4.jpg', 'Mesin jahit bahan tebal seperti kulit sintetis, kanvas, tas, dan terpal.', 'Heavy Duty', '750 Watt', 'Walking Foot'],
            ['Konveksi & Tekstil', 'Mesin Bordir Komputer 1 Kepala', 340000, 2, 'alat/prod_sewing_5.jpg', 'Mesin bordir komputer 12 jarum warna dengan area bordir luas untuk seragam dan topi.', '12 Jarum', '400 Watt', 'USB Pattern'],

            // Dapur Komersial (5 items: 5 stove)
            ['Dapur Komersial', 'Kompor Gas 4 Tungku Commercial Range', 175000, 5, 'alat/prod_stove_1.jpg', 'Kompor restoran 4 tungku heavy duty bahan stainless steel dengan pemantik otomatis.', '4 Tungku', 'Gas LPG', 'Stainless 304'],
            ['Dapur Komersial', 'Kwali Range 2 Burner High Pressure', 210000, 4, 'alat/prod_stove_2.jpg', 'Kompor wok tekanan tinggi 2 tungku dengan kran air pendingin untuk masakan cepat.', '2 Burner', 'High Pressure', 'Cast Iron'],
            ['Dapur Komersial', 'Gas Flat Griddle 60cm Komersial', 140000, 5, 'alat/prod_stove_3.jpg', 'Pemanggang plat datar tebal untuk burger, steak, teppanyaki, dan martabak.', '60 x 50 cm', 'Gas LPG', 'Plat 10mm'],
            ['Dapur Komersial', 'Gas Open Burner 6 Tungku + Oven', 295000, 2, 'alat/prod_stove_4.jpg', 'Kompor 6 tungku komersial terintegrasi oven bawah untuk dapur hotel dan katering.', '6 Tungku', 'Gas LPG', 'Built-in Oven'],
            ['Dapur Komersial', 'Stock Pot Stove Low Pressure', 115000, 6, 'alat/prod_stove_5.jpg', 'Kompor pendek khusus panci besar 50-100L untuk merebus kaldu, soto, dan bakso.', '1 Tungku', 'Low Pressure', 'Beban 120 Kg'],

            // Kemasan & Packaging (5 items: 5 packaging)
            ['Kemasan & Packaging', 'Vacuum Sealer Chamber DZ-400', 160000, 5, 'alat/prod_packaging_1.jpg', 'Mesin vakum kemasan makanan basah maupun kering dengan ruang chamber luas.', 'Chamber 40cm', '900 Watt', 'Double Seal'],
            ['Kemasan & Packaging', 'Continuous Band Sealer + Coding', 110000, 6, 'alat/prod_packaging_2.jpg', 'Mesin segel plastik berjalan otomatis dilengkapi cetak tanggal kadaluarsa.', '12 m/menit', '550 Watt', 'Ink Coding'],
            ['Kemasan & Packaging', 'Double Chamber Vacuum Machine', 285000, 2, 'alat/prod_packaging_3.jpg', 'Mesin vakum 2 ruang kerja bergantian untuk mempercepat produksi frozen food.', '2 Chamber', '1800 Watt', 'Stainless'],
            ['Kemasan & Packaging', 'Mesin Cup Sealer Otomatis Digital', 95000, 7, 'alat/prod_packaging_4.jpg', 'Mesin press tutup gelas plastik otomatis dengan sensor plastik dan counter.', '400 cup/jam', '360 Watt', 'Auto Sensor'],
            ['Kemasan & Packaging', 'Shrink Tunnel Packaging Machine', 220000, 3, 'alat/prod_packaging_5.jpg', 'Mesin pemanas plastik segel botol dan dus produk agar rapi dan kedap udara.', 'Conveyor', '4500 Watt', 'Tunnel 40x20'],

            // Bengkel & Workshop (20 items: 5 welding + 5 compressor + 5 generator + 3 lathe + 2 cnc)
            ['Bengkel & Workshop', 'Mesin Las Inverter MMA 200A', 95000, 6, 'alat/prod_welding_1.jpg', 'Mesin las listrik inverter 200 Ampere portabel untuk pengelasan besi dan baja ringan.', '200 Ampere', '1300 Watt', 'IGBT Inverter'],
            ['Bengkel & Workshop', 'Mesin Las MIG/MAG CO2 250A', 185000, 4, 'alat/prod_welding_2.jpg', 'Mesin las kawat MIG tanpa/dengan gas CO2 untuk fabrikasi pagar, kanopi, dan rangka.', '250 Ampere', '3 Phase / 220V', 'Wire Feeder'],
            ['Bengkel & Workshop', 'Mesin Las TIG Argon Stainless 200A', 175000, 3, 'alat/prod_welding_3.jpg', 'Mesin las TIG khusus pengelasan presisi stainless steel dan aluminium tipis.', '200 Ampere', 'Pulse TIG', 'Gas Argon'],
            ['Bengkel & Workshop', 'Mesin Las Listrik 400A Heavy Duty', 260000, 2, 'alat/prod_welding_4.jpg', 'Mesin las konstruksi kapasitas besar untuk kawat las 4.0mm - 5.0mm nonstop.', '400 Ampere', '380V 3-Phase', 'Duty 80%'],
            ['Bengkel & Workshop', 'Spot Welding Machine / Las Titik', 155000, 3, 'alat/prod_welding_5.jpg', 'Mesin las titik untuk penyambungan plat tipis, rak besi, dan baterai pack.', 'Spot Weld', '2200 Watt', 'Timer Digital'],
            ['Bengkel & Workshop', 'Kompresor Angin Piston 2 HP 100L', 120000, 5, 'alat/prod_compressor_1.jpg', 'Kompresor udara tabung 100 liter untuk pengecatan duco, airbrush, dan bengkel.', '100 Liter', '2 HP / 1500W', '8 Bar'],
            ['Bengkel & Workshop', 'Kompresor Silent Oil-Less 50L', 110000, 6, 'alat/prod_compressor_2.jpg', 'Kompresor bebas oli suara senyap, cocok untuk klinik, studio, dan pengecatan indoor.', '50 Liter', 'Oil-Less', '62 dB'],
            ['Bengkel & Workshop', 'Kompresor Angin 3 HP 150L Belt Drive', 165000, 3, 'alat/prod_compressor_3.jpg', 'Kompresor tenaga besar untuk penggerak impact wrench dan spray gun industri.', '150 Liter', '3 HP / 2200W', '10 Bar'],
            ['Bengkel & Workshop', 'Screw Air Compressor 10 HP', 420000, 2, 'alat/prod_compressor_4.jpg', 'Kompresor screw kontinyu 24 jam untuk kebutuhan angin pabrik dan workshop besar.', '10 HP', '7500 Watt', 'Continuous'],
            ['Bengkel & Workshop', 'Kompresor Portable Direct 24L', 75000, 8, 'alat/prod_compressor_5.jpg', 'Kompresor angin ringkas beroda untuk pengerjaan lapangan dan furniture.', '24 Liter', '1 HP / 750W', '8 Bar'],
            ['Bengkel & Workshop', 'Genset Silent Bensin 5000 Watt', 275000, 4, 'alat/prod_generator_1.jpg', 'Generator listrik peredam suara 5000W dengan starter elektrik untuk event dan backup usaha.', '5000 Watt', 'Bensin 4-Tak', 'Electric Start'],
            ['Bengkel & Workshop', 'Genset Inverter Portable 2200W', 180000, 5, 'alat/prod_generator_2.jpg', 'Genset inverter gelombang sinus murni aman untuk peralatan elektronik sensitif.', '2200 Watt', 'Pure Sine', 'Low Noise'],
            ['Bengkel & Workshop', 'Genset Solar Diesel 10 kVA Silent', 520000, 2, 'alat/prod_generator_3.jpg', 'Genset diesel kapasitas besar 10.000VA untuk proyek konstruksi dan panggung acara.', '10 kVA', 'Solar Diesel', '1/3 Phase'],
            ['Bengkel & Workshop', 'Genset Open Frame 7000 Watt', 250000, 3, 'alat/prod_generator_4.jpg', 'Generator rangka terbuka tangguh untuk alat proyek seperti gerinda, bor, dan las.', '7000 Watt', 'Bensin 25L', 'AVR Stabilizer'],
            ['Bengkel & Workshop', 'Genset Portable 3500W + Roda', 195000, 4, 'alat/prod_generator_5.jpg', 'Genset praktis dengan handle dorong dan roda untuk bazar UMKM dan food truck.', '3500 Watt', 'Bensin 15L', '220V AC'],
            ['Bengkel & Workshop', 'Mesin CNC Router Kayu 1325', 480000, 2, 'alat/prod_lathe_1.jpg', 'Mesin CNC router meja 130x250cm untuk ukir kayu, MDF, PVC, dan akrilik.', '130x250 cm', 'Spindle 3kW', 'Mach3 / DSP'],
            ['Bengkel & Workshop', 'Mesin Bubut Kayu & Logam Mini', 190000, 3, 'alat/prod_lathe_2.jpg', 'Mesin bubut presisi benchtop dengan pengatur kecepatan variabel.', '750 mm', '1100 Watt', 'Variable Speed'],
            ['Bengkel & Workshop', 'Mesin CNC Milling 3-Axis Presisi', 510000, 2, 'alat/prod_lathe_3.jpg', 'Mesin milling CNC 3-axis untuk pembuatan part aluminium, kuningan, dan cetakan.', '3 Axis', '2200 Watt', '0.02mm Acc'],
            ['Bengkel & Workshop', 'Mesin CNC Plasma Cutting Plat Besi', 450000, 2, 'alat/prod_cnc_1.jpg', 'Mesin potong plat besi otomatis berbasis CNC untuk ornamen pagar dan komponen mesin.', '150x300 cm', 'Plasma 100A', 'Auto Torch'],
            ['Bengkel & Workshop', 'Mesin CNC Engraving & Laser CO2', 320000, 3, 'alat/prod_cnc_2.jpg', 'Mesin grafir dan potong akrilik, kulit, serta kayu tipis untuk merchandise dan packaging.', '90x60 cm', 'Laser 100W', 'Ruida Control'],
        ];

        $alats = [];
        foreach ($alatData as $idx => $item) {
            [$katName, $namaAlat, $harga, $stok, $gambar, $deskripsi, $sp1, $sp2, $sp3] = $item;
            $alat = Alat::create([
                'idkategori' => $kategoris[$katName]->id_kategori,
                'nama_alat' => $namaAlat,
                'harga_sewa' => $harga,
                'stok' => $stok,
                'status' => 'tersedia',
                'deskripsi' => $deskripsi,
                'gambar' => $gambar,
            ]);

            Spesifikasi::create(['idalat' => $alat->idalat, 'spek' => 'Kapasitas / Ukuran', 'iconspek' => 'bi-box', 'satuan' => $sp1]);
            Spesifikasi::create(['idalat' => $alat->idalat, 'spek' => 'Daya / Sumber Tenaga', 'iconspek' => 'bi-lightning', 'satuan' => $sp2]);
            Spesifikasi::create(['idalat' => $alat->idalat, 'spek' => 'Fitur Utama', 'iconspek' => 'bi-gear', 'satuan' => $sp3]);

            FotoDetail::create(['idalat' => $alat->idalat, 'fotodetail' => $gambar]);

            $alats[] = $alat;
        }

        $today = Carbon::today();
        $customers = [$customerMain, $customer2, $customer3];
        $statuses = ['selesai', 'disewa', 'pending'];
        $metodes = ['Ambil Sendiri', 'Diantar Kurir'];

        for ($t = 0; $t < 15; $t++) {
            $cust = $customers[$t % count($customers)];
            $status = $statuses[$t % count($statuses)];
            $metode = $metodes[$t % 2];
            $ongkir = $metode === 'Diantar Kurir' ? 25000 : 0;
            $durasi = 2 + ($t % 4);
            $alatItem = $alats[($t * 3) % count($alats)];
            $mulai = $status === 'pending'
                ? $today->copy()->addDays(1 + ($t % 3))
                : $today->copy()->subDays(2 + $t);
            $selesai = $mulai->copy()->addDays($durasi);

            $sewa = Penyewaan::create([
                'iduser' => $cust->id_user,
                'tanggal_mulai' => $mulai->toDateString(),
                'tanggal_selesai' => $selesai->toDateString(),
                'durasi' => $durasi,
                'metode_pengiriman' => $metode,
                'alamat_sewa' => $cust->alamat,
                'ongkir' => $ongkir,
                'total_biaya' => ($alatItem->harga_sewa * $durasi) + $ongkir,
                'status' => $status,
            ]);

            PenyewaanDetail::create([
                'idsewa' => $sewa->idsewa,
                'idalat' => $alatItem->idalat,
                'jumlah' => 1,
                'harga' => $alatItem->harga_sewa,
                'subtotal' => $alatItem->harga_sewa * $durasi,
                'gambar_ktp' => 'uploads/ktp_demo.jpg',
            ]);

            if ($status === 'selesai') {
                $telat = ($t % 6 === 0) ? 1 : 0;
                Pengembalian::create([
                    'id_sewa' => $sewa->idsewa,
                    'tanggal_kembali' => $selesai->copy()->addDays($telat)->setTime(15, 0),
                    'kondisi' => 'baik',
                    'keterlambatan_hari' => $telat,
                    'denda_per_hari' => $telat > 0 ? 50000 : 0,
                    'denda_kerusakan' => 0,
                    'total_denda' => $telat * 50000,
                    'catatan_admin' => $telat > 0 ? 'Terlambat 1 hari, denda telah dilunasi.' : 'Alat lengkap dan berfungsi normal.',
                    'status' => 'selesai',
                    'metode_kembali' => $metode,
                ]);
            }
        }
    }
}
