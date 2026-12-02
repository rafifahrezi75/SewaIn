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
use Illuminate\Support\Facades\Cache;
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
        $lastReset = Cache::get('demo_last_reset_at');
        $expired = ! $lastReset || Carbon::parse($lastReset)->addHour()->lte(now());

        if (! $hasDemoUsers || ! $hasAlat || $expired) {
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
        Cache::put('demo_last_reset_at', now(), now()->addHours(2));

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
            // Bakery & Kue (10)
            ['Bakery & Kue', 'Planetary Dough Mixer 20L', 185000, 4, 'alat/alat_1.jpg', 'Mixer planetary 20L untuk adonan roti, kue, dan krim skala UMKM.', '20 Liter', '1100 Watt', '3 Speed'],
            ['Bakery & Kue', 'Spiral Dough Mixer 30Kg', 240000, 3, 'alat/alat_2.jpg', 'Mixer spiral heavy duty khusus adonan kalis roti manis dan pizza.', '30 Kg', '1500 Watt', '2 Speed'],
            ['Bakery & Kue', 'Oven Deck Gas 2 Dek', 290000, 3, 'alat/alat_3.jpg', 'Oven deck gas pengatur suhu atas-bawah independen untuk hasil panggangan merata.', '4 Loyang', 'Gas LPG', '300°C Max'],
            ['Bakery & Kue', 'Convection Oven 5 Tray', 260000, 4, 'alat/alat_4.jpg', 'Oven konveksi sirkulasi udara panas merata untuk cookies dan pastry.', '5 Tray', '4500 Watt', 'Sirkulasi Kipas'],
            ['Bakery & Kue', 'Mesin Pembuat Mie Komersial', 145000, 4, 'alat/alat_5.jpg', 'Mesin giling dan cetak mie otomatis bahan stainless steel food grade.', '25 Kg/jam', '750 Watt', 'Stainless'],
            ['Bakery & Kue', 'Mesin Penggiling Tepung', 160000, 3, 'alat/alat_6.jpg', 'Mesin penepung biji-bijian, beras, kopi, dan rempah kering.', '30 Kg/jam', '1500 Watt', 'Fine Mesh'],
            ['Bakery & Kue', 'Mesin Waffle Baker Komersial', 95000, 5, 'alat/alat_7.jpg', 'Pemanggang waffle komersial anti lengket dengan pengatur suhu presisi.', '2 Cetakan', '1200 Watt', 'Non-Stick'],
            ['Bakery & Kue', 'Mesin Es Krim Soft Serve', 340000, 2, 'alat/alat_8.jpg', 'Mesin pembuat es krim soft serve 3 tuas untuk kafe dan event.', '20 L/jam', '1800 Watt', '3 Tuas'],
            ['Bakery & Kue', 'Bread Slicer Pemotong Roti', 155000, 4, 'alat/alat_9.jpg', 'Mesin pemotong roti tawar otomatis ketebalan seragam 12mm.', '31 Pisau', '370 Watt', '12mm Slice'],
            ['Bakery & Kue', 'Mesin Pembuat Roti Otomatis', 175000, 3, 'alat/alat_10.jpg', 'Mesin pembuat roti otomatis dari pengadukan hingga pemanggangan.', '2 Kg', '850 Watt', 'Auto Bake'],

            // Dapur Komersial (10)
            ['Dapur Komersial', 'Kompor Gas 4 Tungku Restoran', 175000, 5, 'alat/alat_11.jpg', 'Kompor restoran 4 tungku heavy duty bahan stainless steel.', '4 Tungku', 'Gas LPG', 'Stainless 304'],
            ['Dapur Komersial', 'Deep Fryer Gas Komersial', 140000, 5, 'alat/alat_12.jpg', 'Penggorengan celup komersial dengan termostat suhu otomatis.', '2 Tank 12L', 'Gas LPG', 'Termostat'],
            ['Dapur Komersial', 'Mesin Penggiling Daging', 155000, 4, 'alat/alat_13.jpg', 'Mesin giling daging bakso dan sosis kapasitas produksi harian.', '120 Kg/jam', '1100 Watt', 'Stainless'],
            ['Dapur Komersial', 'Mesin Pemotong Daging Slicer', 165000, 3, 'alat/alat_14.jpg', 'Mesin pengiris daging tipis untuk shabu-shabu dan BBQ.', 'Pisau 250mm', '250 Watt', '0-12mm'],
            ['Dapur Komersial', 'Food Processor Heavy Duty', 125000, 5, 'alat/alat_15.jpg', 'Mesin pencincang bumbu, sayur, dan adonan bakso cepat.', '5 Liter', '900 Watt', 'Pulse Mode'],
            ['Dapur Komersial', 'Food Dehydrator Pengering', 130000, 4, 'alat/alat_16.jpg', 'Mesin pengering buah, keripik, dan herbal dengan suhu terkontrol.', '16 Rak', '1000 Watt', 'Timer 24h'],
            ['Dapur Komersial', 'Chest Freezer Box 500L', 190000, 4, 'alat/alat_17.jpg', 'Freezer box kapasitas besar untuk penyimpanan bahan baku beku.', '500 Liter', '230 Watt', '-22°C'],
            ['Dapur Komersial', 'Mesin Pencuci Piring Industri', 310000, 2, 'alat/alat_18.jpg', 'Dishwasher komersial siklus cepat 2 menit dengan sanitasi air panas.', '60 Rak/jam', '3500 Watt', '85°C Rinse'],
            ['Dapur Komersial', 'Pressure Cooker Industri', 145000, 4, 'alat/alat_19.jpg', 'Panci presto kapasitas besar untuk bandeng duri lunak dan rendang.', '40 Liter', 'Gas / Kompor', 'Safety Valve'],
            ['Dapur Komersial', 'Rice Cooker Kapasitas Besar', 110000, 6, 'alat/alat_20.jpg', 'Penanak nasi komersial kapasitas besar untuk katering dan acara.', '14 Liter', 'Gas LPG', 'Auto Warm'],

            // Kopi & Minuman (8)
            ['Kopi & Minuman', 'Mesin Espresso 2 Group', 420000, 3, 'alat/alat_21.jpg', 'Mesin kopi espresso 2 group boiler besar untuk event dan bazar.', '2 Group', '3200 Watt', '11 Liter'],
            ['Kopi & Minuman', 'Coffee Grinder Komersial', 115000, 6, 'alat/alat_22.jpg', 'Penggiling biji kopi flat burr 64mm dengan dosing timer digital.', 'Burr 64mm', '350 Watt', 'Stepless'],
            ['Kopi & Minuman', 'Mesin Roasting Kopi 3Kg', 380000, 2, 'alat/alat_23.jpg', 'Mesin sangrai biji kopi drum kapasitas 3 kg per batch.', '3 Kg/batch', 'Gas + 400W', 'Data Logger'],
            ['Kopi & Minuman', 'Mesin Pembuat Es Batu', 245000, 3, 'alat/alat_24.jpg', 'Ice maker otomatis produksi es batu kristal untuk kafe dan event.', '80 Kg/hari', '480 Watt', 'Crystal Ice'],
            ['Kopi & Minuman', 'Blender Heavy Duty', 85000, 7, 'alat/alat_25.jpg', 'Blender komersial kecepatan tinggi penghancur es batu.', '2 Liter', '1500 Watt', '28000 RPM'],
            ['Kopi & Minuman', 'Mesin Juicer Ekstraktor Buah', 110000, 5, 'alat/alat_26.jpg', 'Mesin pemeras sari buah otomatis tanpa ampas.', 'Corong 75mm', '700 Watt', 'Stainless'],
            ['Kopi & Minuman', 'Mesin Popcorn Komersial', 95000, 4, 'alat/alat_27.jpg', 'Mesin pembuat popcorn dengan etalase pemanas untuk bazar dan event.', '8 Oz Kettle', '1350 Watt', 'Warmer Base'],
            ['Kopi & Minuman', 'Mesin Pembuat Kopi Filter', 120000, 5, 'alat/alat_28.jpg', 'Coffee brewer kapasitas besar untuk penyajian kopi seminar.', '2.2 Liter', '2000 Watt', '2 Decanter'],

            // Kemasan & Packaging (7)
            ['Kemasan & Packaging', 'Mesin Vacuum Sealer', 150000, 5, 'alat/alat_29.jpg', 'Mesin vakum kemasan makanan agar tahan lama dan kedap udara.', 'Bar 40cm', '900 Watt', 'Auto Vac'],
            ['Kemasan & Packaging', 'Mesin Press Segel Plastik', 85000, 7, 'alat/alat_30.jpg', 'Impulse heat sealer untuk menyegel kemasan plastik PP, PE, dan foil.', '30 cm', '400 Watt', 'Timer Dial'],
            ['Kemasan & Packaging', 'Mesin Pengemas Botol Otomatis', 240000, 3, 'alat/alat_31.jpg', 'Mesin pengisi cairan botol otomatis dengan akurasi takaran tinggi.', '100-1000ml', '600 Watt', 'Auto Fill'],
            ['Kemasan & Packaging', 'Mesin Strapping Karton', 165000, 4, 'alat/alat_32.jpg', 'Mesin pengikat tali strapping dus karton pengiriman.', 'Tali 9-15mm', '350 Watt', 'Semi Auto'],
            ['Kemasan & Packaging', 'Timbangan Digital Duduk 150Kg', 65000, 6, 'alat/alat_33.jpg', 'Timbangan lantai digital presisi untuk bahan baku dan paket logistik.', '150 Kg', 'Baterai Cas', 'LED Display'],
            ['Kemasan & Packaging', 'Mesin Pemotong Kertas Guillotine', 140000, 4, 'alat/alat_34.jpg', 'Mesin potong kertas tebal hingga 400 lembar sekali tekan.', 'Ukuran A3', 'Manual/Lever', 'Safety Lock'],
            ['Kemasan & Packaging', 'Mesin Laminating Roll', 115000, 5, 'alat/alat_35.jpg', 'Mesin laminasi panas dan dingin untuk kemasan label dan cetakan.', 'Lebar 35cm', '600 Watt', 'Hot & Cold'],

            // Konveksi & Tekstil (6)
            ['Konveksi & Tekstil', 'Mesin Jahit High Speed Industri', 95000, 8, 'alat/alat_36.jpg', 'Mesin jahit jarum 1 high speed motor servo hemat listrik.', '5500 spm', 'Servo 550W', 'Jarum 1'],
            ['Konveksi & Tekstil', 'Mesin Obras Benang 4', 110000, 6, 'alat/alat_37.jpg', 'Mesin obras 4 benang direct drive untuk produksi kaos dan kemeja.', '4 Benang', 'Servo 550W', '6000 spm'],
            ['Konveksi & Tekstil', 'Mesin Bordir Komputer', 340000, 2, 'alat/alat_38.jpg', 'Mesin bordir komputer multi-warna untuk seragam, logo, dan topi.', '12 Jarum', '400 Watt', 'USB Pattern'],
            ['Konveksi & Tekstil', 'Mesin Heat Press Sablon', 120000, 5, 'alat/alat_39.jpg', 'Mesin press sablon kaos DTF/polyflex ukuran 38x38cm.', '38 x 38 cm', '1400 Watt', 'Digital Timer'],
            ['Konveksi & Tekstil', 'Setrika Uap Boiler Konveksi', 105000, 5, 'alat/alat_40.jpg', 'Setrika uap tabung boiler 15L untuk finishing pakaian konveksi.', '15 Liter', 'Gas LPG', '2 Kepala'],
            ['Konveksi & Tekstil', 'Alat Tenun & Pemintal Benang', 180000, 3, 'alat/alat_41.jpg', 'Alat tenun workshop untuk produksi kain kerajinan dan sampel tekstil.', 'Lebar 100cm', 'Manual', '4 Shaft'],

            // Bengkel & Workshop (9)
            ['Bengkel & Workshop', 'Mesin Las Listrik Inverter', 110000, 6, 'alat/alat_42.jpg', 'Mesin las inverter 200A portabel untuk pengelasan besi dan baja.', '200 Ampere', '1300 Watt', 'IGBT'],
            ['Bengkel & Workshop', 'Kompresor Angin Piston 2HP', 120000, 5, 'alat/alat_43.jpg', 'Kompresor udara tabung 100L untuk pengecatan dan bengkel.', '100 Liter', '1500 Watt', '8 Bar'],
            ['Bengkel & Workshop', 'Genset Portable 3500W', 195000, 4, 'alat/alat_44.jpg', 'Generator listrik portabel untuk backup daya event dan proyek.', '3500 Watt', 'Bensin 4-Tak', 'AVR'],
            ['Bengkel & Workshop', 'Mesin Bor Duduk (Drill Press)', 135000, 4, 'alat/alat_45.jpg', 'Mesin bor duduk presisi 16mm untuk pengeboran plat besi dan kayu.', 'Chuck 16mm', '550 Watt', '5 Speed'],
            ['Bengkel & Workshop', 'Mesin Bubut Logam (Lathe)', 360000, 2, 'alat/alat_46.jpg', 'Mesin bubut logam presisi untuk pembuatan baut, as, dan bushing.', '750 mm', '1100 Watt', 'Variable RPM'],
            ['Bengkel & Workshop', 'Mesin Milling Vertikal', 420000, 2, 'alat/alat_47.jpg', 'Mesin milling vertikal 3-axis untuk pembuatan part logam dan cetakan.', '3 Axis', '2200 Watt', 'Presisi'],
            ['Bengkel & Workshop', 'Mesin Laser Cutting CO2', 390000, 2, 'alat/alat_48.jpg', 'Mesin potong dan grafir akrilik, kayu, dan kulit berbasis laser.', '90 x 60 cm', 'Laser 100W', 'Ruida DSP'],
            ['Bengkel & Workshop', 'Mesin Printer 3D Industri', 210000, 4, 'alat/alat_49.jpg', 'Printer 3D FDM area cetak besar untuk prototipe dan sparepart.', '30x30x40 cm', '350 Watt', 'Auto Level'],
            ['Bengkel & Workshop', 'Mesin Molen Pengaduk Semen', 260000, 3, 'alat/alat_50.jpg', 'Mesin pengaduk beton/semen kapasitas 350L untuk proyek konstruksi.', '350 Liter', 'Diesel/Listrik', 'Roda Baja'],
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
