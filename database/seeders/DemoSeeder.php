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
        $hasAlat = Alat::count() >= 6;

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

        $admin = User::create([
            'nama' => 'Admin Demo',
            'email' => 'admin@sewain.demo',
            'notelp' => '081234567801',
            'alamat' => 'Jl. Sudirman No. 10, Jakarta Pusat',
            'password' => $password,
            'role' => 'admin',
            'is_demo' => true,
        ]);

        $owner = User::create([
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
            ['kategori' => 'Kamera', 'icon' => 'bi-camera'],
            ['kategori' => 'Lensa', 'icon' => 'bi-aperture'],
            ['kategori' => 'Audio & Mic', 'icon' => 'bi-mic'],
            ['kategori' => 'Lighting', 'icon' => 'bi-lightbulb'],
            ['kategori' => 'Drone & Gimbal', 'icon' => 'bi-send'],
            ['kategori' => 'Tripod & Rig', 'icon' => 'bi-easel'],
        ];

        $kategoris = [];
        foreach ($kategoriList as $item) {
            $kategoris[$item['kategori']] = Kategori::create($item);
        }

        $alatImages = [
            'alat/Fe8tkKpqH5VBzxlnKF0LFSKLwcXyypl6kiDrZIae.jpg',
            'alat/jbYSsHkkr6Mm6WV7y68yFfbPEGIwgeL0i8WcFYGS.png',
            'alat/S8GfAMmQjyySpMP9KfRfmGRD2hUnR10VAZWD5JNb.jpg',
            'alat/tUwlFuv38UI81aqVKwQoW9Egb56l1kroQ29Sj7rl.jpg',
            'alat/vY1Fj8OzZVAVDJ6CeEyKfeIhiSEzOGiLVhr5KDy6.jpg',
            'alat/zHsJGbScfC8APgPILN7IJUI9TGczXjX18V9YClKK.jpg',
        ];

        $alatData = [
            [
                'kategori' => 'Kamera',
                'nama_alat' => 'Sony A7 IV Mirrorless Body',
                'harga_sewa' => 275000,
                'stok' => 5,
                'deskripsi' => 'Kamera full-frame 33MP dengan kemampuan video 4K 60fps 10-bit 4:2:2, cocok untuk produksi komersial dan wedding.',
                'gambar' => $alatImages[0],
                'spek' => [
                    ['spek' => 'Resolusi Sensor 33MP Full-Frame', 'iconspek' => 'bi-camera', 'satuan' => '33 MP'],
                    ['spek' => 'Rekaman Video 4K 60fps', 'iconspek' => 'bi-film', 'satuan' => '4K 60p'],
                    ['spek' => 'Dual Card Slot CFexpress & SD', 'iconspek' => 'bi-sd-card', 'satuan' => '2 Slot'],
                ],
            ],
            [
                'kategori' => 'Kamera',
                'nama_alat' => 'Canon EOS R6 Mark II',
                'harga_sewa' => 260000,
                'stok' => 4,
                'deskripsi' => 'Kamera mirrorless cepat dengan Dual Pixel CMOS AF II dan burst shooting hingga 40fps.',
                'gambar' => $alatImages[1],
                'spek' => [
                    ['spek' => 'Sensor 24.2MP Full-Frame', 'iconspek' => 'bi-camera', 'satuan' => '24.2 MP'],
                    ['spek' => 'In-Body Image Stabilization', 'iconspek' => 'bi-shield-check', 'satuan' => '8 Stops'],
                    ['spek' => 'Video 4K 60p Oversampled', 'iconspek' => 'bi-film', 'satuan' => '4K 60p'],
                ],
            ],
            [
                'kategori' => 'Lensa',
                'nama_alat' => 'Sony FE 24-70mm f/2.8 GM II',
                'harga_sewa' => 180000,
                'stok' => 6,
                'deskripsi' => 'Lensa zoom standar flagship G Master generasi kedua, tajam di seluruh frame dan ringan untuk handheld.',
                'gambar' => $alatImages[2],
                'spek' => [
                    ['spek' => 'Aperture Konstan f/2.8', 'iconspek' => 'bi-aperture', 'satuan' => 'f/2.8'],
                    ['spek' => 'Focal Length 24-70mm', 'iconspek' => 'bi-rulers', 'satuan' => '24-70mm'],
                    ['spek' => 'Filter Thread 82mm', 'iconspek' => 'bi-circle', 'satuan' => '82 mm'],
                ],
            ],
            [
                'kategori' => 'Lensa',
                'nama_alat' => 'Sigma 85mm f/1.4 DG DN Art',
                'harga_sewa' => 140000,
                'stok' => 3,
                'deskripsi' => 'Lensa portrait dengan bokeh creamy dan ketajaman tinggi untuk pemotretan studio maupun outdoor.',
                'gambar' => $alatImages[3],
                'spek' => [
                    ['spek' => 'Aperture Maksimal f/1.4', 'iconspek' => 'bi-aperture', 'satuan' => 'f/1.4'],
                    ['spek' => 'Mount Sony E-Mount', 'iconspek' => 'bi-plug', 'satuan' => 'E-Mount'],
                    ['spek' => 'Berat Ringan 630g', 'iconspek' => 'bi-box', 'satuan' => '630 gr'],
                ],
            ],
            [
                'kategori' => 'Audio & Mic',
                'nama_alat' => 'Rode Wireless PRO Dual Mic',
                'harga_sewa' => 110000,
                'stok' => 7,
                'deskripsi' => 'Sistem mikrofon wireless 2-channel dengan 32-bit float internal recording dan timecode.',
                'gambar' => $alatImages[4],
                'spek' => [
                    ['spek' => 'Jarak Transmisi 260m', 'iconspek' => 'bi-broadcast', 'satuan' => '260 m'],
                    ['spek' => 'Internal Recording 32-bit', 'iconspek' => 'bi-mic', 'satuan' => '32 GB'],
                    ['spek' => 'Baterai Charging Case', 'iconspek' => 'bi-battery-full', 'satuan' => '21 Jam'],
                ],
            ],
            [
                'kategori' => 'Lighting',
                'nama_alat' => 'Aputure 300d II LED + Softbox',
                'harga_sewa' => 195000,
                'stok' => 4,
                'deskripsi' => 'Lampu COB LED daylight 5500K output tinggi dengan kontrol Sidus Link dan softbox 90cm.',
                'gambar' => $alatImages[5],
                'spek' => [
                    ['spek' => 'Output Daya 350W COB LED', 'iconspek' => 'bi-lightbulb', 'satuan' => '350 W'],
                    ['spek' => 'Color Accuracy CRI 96+', 'iconspek' => 'bi-palette', 'satuan' => 'CRI 96+'],
                    ['spek' => 'Bowens Mount Universal', 'iconspek' => 'bi-gear', 'satuan' => 'Bowens'],
                ],
            ],
            [
                'kategori' => 'Drone & Gimbal',
                'nama_alat' => 'DJI RS 3 Pro Gimbal Stabilizer',
                'harga_sewa' => 150000,
                'stok' => 5,
                'deskripsi' => 'Gimbal 3-axis carbon fiber dengan payload hingga 4.5 kg untuk setup kamera sinema.',
                'gambar' => $alatImages[0],
                'spek' => [
                    ['spek' => 'Payload Maksimal 4.5 kg', 'iconspek' => 'bi-speedometer', 'satuan' => '4.5 kg'],
                    ['spek' => 'Automated Axis Locks', 'iconspek' => 'bi-lock', 'satuan' => 'Auto'],
                    ['spek' => 'Daya Tahan Baterai 12 Jam', 'iconspek' => 'bi-battery-charging', 'satuan' => '12 Jam'],
                ],
            ],
            [
                'kategori' => 'Drone & Gimbal',
                'nama_alat' => 'DJI Mavic 3 Classic Fly More',
                'harga_sewa' => 320000,
                'stok' => 3,
                'deskripsi' => 'Drone kamera Hasselblad 4/3 CMOS 5.1K dengan 3 baterai dan ND filter lengkap.',
                'gambar' => $alatImages[2],
                'spek' => [
                    ['spek' => 'Sensor Hasselblad 4/3 CMOS', 'iconspek' => 'bi-camera', 'satuan' => '20 MP'],
                    ['spek' => 'Waktu Terbang per Baterai', 'iconspek' => 'bi-clock', 'satuan' => '46 Menit'],
                    ['spek' => 'Transmisi Video O3+', 'iconspek' => 'bi-wifi', 'satuan' => '15 km'],
                ],
            ],
            [
                'kategori' => 'Tripod & Rig',
                'nama_alat' => 'Manfrotto 502AH Video Tripod',
                'harga_sewa' => 85000,
                'stok' => 8,
                'deskripsi' => 'Tripod video fluid head kokoh untuk pergerakan pan dan tilt yang halus.',
                'gambar' => $alatImages[3],
                'spek' => [
                    ['spek' => 'Tinggi Maksimal 171 cm', 'iconspek' => 'bi-arrows-vertical', 'satuan' => '171 cm'],
                    ['spek' => 'Beban Maksimal 7 kg', 'iconspek' => 'bi-box', 'satuan' => '7 kg'],
                    ['spek' => 'Fluid Drag System', 'iconspek' => 'bi-sliders', 'satuan' => 'Fluid'],
                ],
            ],
            [
                'kategori' => 'Lighting',
                'nama_alat' => 'Godox AD400Pro Flash Outdoor',
                'harga_sewa' => 165000,
                'stok' => 4,
                'deskripsi' => 'Strobe portable 400Ws dengan TTL dan High-Speed Sync hingga 1/8000s.',
                'gambar' => $alatImages[5],
                'spek' => [
                    ['spek' => 'Power Output 400Ws', 'iconspek' => 'bi-lightning', 'satuan' => '400 Ws'],
                    ['spek' => 'Recycle Time 0.01-1s', 'iconspek' => 'bi-stopwatch', 'satuan' => '1.0 s'],
                    ['spek' => 'Baterai Lithium 390x Flash', 'iconspek' => 'bi-battery-full', 'satuan' => '390x'],
                ],
            ],
        ];

        $alats = [];
        foreach ($alatData as $idx => $item) {
            $alat = Alat::create([
                'idkategori' => $kategoris[$item['kategori']]->id_kategori,
                'nama_alat' => $item['nama_alat'],
                'harga_sewa' => $item['harga_sewa'],
                'stok' => $item['stok'],
                'status' => 'tersedia',
                'deskripsi' => $item['deskripsi'],
                'gambar' => $item['gambar'],
            ]);

            foreach ($item['spek'] as $sp) {
                Spesifikasi::create([
                    'idalat' => $alat->idalat,
                    'spek' => $sp['spek'],
                    'iconspek' => $sp['iconspek'],
                    'satuan' => $sp['satuan'],
                ]);
            }

            FotoDetail::create([
                'idalat' => $alat->idalat,
                'fotodetail' => $alatImages[($idx + 1) % count($alatImages)],
            ]);
            FotoDetail::create([
                'idalat' => $alat->idalat,
                'fotodetail' => $alatImages[($idx + 2) % count($alatImages)],
            ]);

            $alats[] = $alat;
        }

        $variants = ['Pro', 'Plus', 'Studio Kit', 'Event Pack', 'Combo'];
        for ($i = count($alats); $i < 50; $i++) {
            $base = $alatData[$i % count($alatData)];
            $variant = $variants[$i % count($variants)];
            $alat = Alat::create([
                'idkategori' => $kategoris[$base['kategori']]->id_kategori,
                'nama_alat' => $base['nama_alat'] . ' ' . $variant . ' #' . ($i + 1),
                'harga_sewa' => $base['harga_sewa'] + (($i % 5) * 15000),
                'stok' => 2 + ($i % 6),
                'status' => 'tersedia',
                'deskripsi' => $base['deskripsi'],
                'gambar' => $alatImages[$i % count($alatImages)],
            ]);

            foreach ($base['spek'] as $sp) {
                Spesifikasi::create([
                    'idalat' => $alat->idalat,
                    'spek' => $sp['spek'],
                    'iconspek' => $sp['iconspek'],
                    'satuan' => $sp['satuan'],
                ]);
            }

            FotoDetail::create([
                'idalat' => $alat->idalat,
                'fotodetail' => $alatImages[($i + 1) % count($alatImages)],
            ]);

            $alats[] = $alat;
        }

        $today = Carbon::today();

        // 1. Transaksi Selesai (Customer utama)
        $sewa1 = Penyewaan::create([
            'iduser' => $customerMain->id_user,
            'tanggal_mulai' => $today->copy()->subDays(10)->toDateString(),
            'tanggal_selesai' => $today->copy()->subDays(8)->toDateString(),
            'durasi' => 2,
            'metode_pengiriman' => 'Ambil Sendiri',
            'alamat_sewa' => $customerMain->alamat,
            'ongkir' => 0,
            'total_biaya' => ($alats[0]->harga_sewa + $alats[2]->harga_sewa) * 2,
            'status' => 'selesai',
        ]);
        PenyewaanDetail::create([
            'idsewa' => $sewa1->idsewa,
            'idalat' => $alats[0]->idalat,
            'jumlah' => 1,
            'harga' => $alats[0]->harga_sewa,
            'subtotal' => $alats[0]->harga_sewa * 2,
            'gambar_ktp' => 'uploads/ktp_demo.jpg',
        ]);
        PenyewaanDetail::create([
            'idsewa' => $sewa1->idsewa,
            'idalat' => $alats[2]->idalat,
            'jumlah' => 1,
            'harga' => $alats[2]->harga_sewa,
            'subtotal' => $alats[2]->harga_sewa * 2,
            'gambar_ktp' => 'uploads/ktp_demo.jpg',
        ]);
        Pengembalian::create([
            'id_sewa' => $sewa1->idsewa,
            'tanggal_kembali' => $today->copy()->subDays(8)->setTime(16, 30),
            'kondisi' => 'baik',
            'keterlambatan_hari' => 0,
            'denda_per_hari' => 0,
            'denda_kerusakan' => 0,
            'total_denda' => 0,
            'catatan_admin' => 'Alat lengkap dan bersih.',
            'status' => 'selesai',
            'metode_kembali' => 'Ambil Sendiri',
        ]);

        // 2. Transaksi Sedang Disewa (Customer utama)
        $sewa2 = Penyewaan::create([
            'iduser' => $customerMain->id_user,
            'tanggal_mulai' => $today->copy()->subDays(1)->toDateString(),
            'tanggal_selesai' => $today->copy()->addDays(2)->toDateString(),
            'durasi' => 3,
            'metode_pengiriman' => 'Diantar Kurir',
            'alamat_sewa' => $customerMain->alamat,
            'ongkir' => 25000,
            'total_biaya' => ($alats[4]->harga_sewa * 3) + 25000,
            'status' => 'disewa',
        ]);
        PenyewaanDetail::create([
            'idsewa' => $sewa2->idsewa,
            'idalat' => $alats[4]->idalat,
            'jumlah' => 1,
            'harga' => $alats[4]->harga_sewa,
            'subtotal' => $alats[4]->harga_sewa * 3,
            'gambar_ktp' => 'uploads/ktp_demo.jpg',
        ]);

        // 3. Transaksi Pending (Customer utama)
        $sewa3 = Penyewaan::create([
            'iduser' => $customerMain->id_user,
            'tanggal_mulai' => $today->copy()->addDays(1)->toDateString(),
            'tanggal_selesai' => $today->copy()->addDays(3)->toDateString(),
            'durasi' => 2,
            'metode_pengiriman' => 'Ambil Sendiri',
            'alamat_sewa' => $customerMain->alamat,
            'ongkir' => 0,
            'total_biaya' => $alats[7]->harga_sewa * 2,
            'status' => 'pending',
        ]);
        PenyewaanDetail::create([
            'idsewa' => $sewa3->idsewa,
            'idalat' => $alats[7]->idalat,
            'jumlah' => 1,
            'harga' => $alats[7]->harga_sewa,
            'subtotal' => $alats[7]->harga_sewa * 2,
            'gambar_ktp' => 'uploads/ktp_demo.jpg',
        ]);

        // 4. Transaksi Selesai dengan Denda (Customer 2)
        $sewa4 = Penyewaan::create([
            'iduser' => $customer2->id_user,
            'tanggal_mulai' => $today->copy()->subDays(7)->toDateString(),
            'tanggal_selesai' => $today->copy()->subDays(5)->toDateString(),
            'durasi' => 2,
            'metode_pengiriman' => 'Diantar Kurir',
            'alamat_sewa' => $customer2->alamat,
            'ongkir' => 20000,
            'total_biaya' => ($alats[5]->harga_sewa * 2) + 20000,
            'status' => 'selesai',
        ]);
        PenyewaanDetail::create([
            'idsewa' => $sewa4->idsewa,
            'idalat' => $alats[5]->idalat,
            'jumlah' => 1,
            'harga' => $alats[5]->harga_sewa,
            'subtotal' => $alats[5]->harga_sewa * 2,
            'gambar_ktp' => 'uploads/ktp_demo.jpg',
        ]);
        Pengembalian::create([
            'id_sewa' => $sewa4->idsewa,
            'tanggal_kembali' => $today->copy()->subDays(4)->setTime(11, 0),
            'kondisi' => 'baik',
            'keterlambatan_hari' => 1,
            'denda_per_hari' => 50000,
            'denda_kerusakan' => 0,
            'total_denda' => 50000,
            'catatan_admin' => 'Terlambat 1 hari, denda telah dilunasi.',
            'status' => 'selesai',
            'metode_kembali' => 'Diantar Kurir',
        ]);

        // 5. Transaksi Disewa (Customer 3)
        $sewa5 = Penyewaan::create([
            'iduser' => $customer3->id_user,
            'tanggal_mulai' => $today->toDateString(),
            'tanggal_selesai' => $today->copy()->addDays(2)->toDateString(),
            'durasi' => 2,
            'metode_pengiriman' => 'Ambil Sendiri',
            'alamat_sewa' => $customer3->alamat,
            'ongkir' => 0,
            'total_biaya' => $alats[1]->harga_sewa * 2,
            'status' => 'disewa',
        ]);
        PenyewaanDetail::create([
            'idsewa' => $sewa5->idsewa,
            'idalat' => $alats[1]->idalat,
            'jumlah' => 1,
            'harga' => $alats[1]->harga_sewa,
            'subtotal' => $alats[1]->harga_sewa * 2,
            'gambar_ktp' => 'uploads/ktp_demo.jpg',
        ]);
    }
}
