<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Banner;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@bengkelku.com',
            'password' => Hash::make('admin123'),
            'phone' => '08000000000',
            'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&h=200&fit=crop',
            'loyalty_points' => 0,
            'member_level' => 'Admin',
            'is_admin' => true,
        ]);

        $customer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'avatar_url' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=200&h=200&fit=crop',
            'loyalty_points' => 350,
            'member_level' => 'Gold',
            'is_admin' => false,
        ]);

        $customer2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '082345678901',
            'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop',
            'loyalty_points' => 150,
            'member_level' => 'Silver',
            'is_admin' => false,
        ]);

        // 2. Addresses
        $addr1 = Address::create([
            'user_id' => $customer->id,
            'label' => 'Rumah',
            'recipient_name' => 'Budi Santoso',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 45, RT 02/RW 05, Menteng',
            'city' => 'Jakarta Pusat',
            'province' => 'DKI Jakarta',
            'postal_code' => '10310',
            'is_default' => true,
        ]);

        $addr2 = Address::create([
            'user_id' => $customer->id,
            'label' => 'Kantor',
            'recipient_name' => 'Budi Santoso (Kantor)',
            'phone' => '081234567890',
            'address' => 'Gedung Cyber 2 Lantai 12, Jl. HR Rasuna Said Blok X-5',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'postal_code' => '12950',
            'is_default' => false,
        ]);

        // 3. Products
        $productsData = [
            [
                'name' => 'Oli Mesin Shell Helix Ultra 5W-40',
                'slug' => 'oli-mesin-shell-helix-ultra-5w-40',
                'description' => 'Oli mesin sintetik penuh berkualitas tinggi untuk perlindungan mesin optimal. Diformulasikan dengan teknologi PurePlus untuk performa terbaik di segala kondisi berkendara.',
                'price' => 185000,
                'original_price' => 220000,
                'category' => 'Oli & Pelumas',
                'image_url' => 'https://www.shell.com/motorist/oils-lubricants/helix-for-cars/shell-helix-ultra/shell-helix-ultra-5w-40/_jcr_content/root/main/containersection-0/standalone_asset_cop.shellimg.jpeg/1646339053744/4l-helix-ultra-pro-ag-5w-30-high-version2.jpeg?imdensity=1&imwidth=509&impolicy=amidala-image',
                'images' => [
                    'https://www.shell.com/motorist/oils-lubricants/helix-for-cars/shell-helix-ultra/shell-helix-ultra-5w-40/_jcr_content/root/main/containersection-0/standalone_asset_cop.shellimg.jpeg/1646339053744/4l-helix-ultra-pro-ag-5w-30-high-version2.jpeg?imdensity=1&imwidth=509&impolicy=amidala-image',
                    'https://media.monotaro.id/mid01/full/Otomotif%2C%20Truk%20%26%20Sepeda%20Motor/Oli%2C%20Bahan%20Kimia%2C%20Perbaikan/Oli%20Otomotive/Oli%20Mesin/Shell%20Engine%20Oil%20Helix%20Ultra%20Fully%20Synthetic%20(Oli%20Mesin)/Shell%20Engine%20Oil%20Helix%20Ultra%20Fully%20Synthetic%20(Oli%20Mesin)%205W40%201L%201bottle/S004264842-1.jpg',
                ],
                'rating' => 4.8,
                'review_count' => 234,
                'stock' => 50,
                'brand' => 'Shell',
                'sku' => 'SHL-HLX-5W40',
                'is_popular' => true,
                'is_new' => false,
                'specifications' => [
                    'Viskositas' => '5W-40',
                    'Volume' => '1 Liter',
                    'Tipe' => 'Full Synthetic',
                    'Standar' => 'API SN/CF',
                    'ACEA' => 'A3/B4',
                ],
                'compatible_vehicles' => ['Toyota', 'Honda', 'Suzuki', 'Mitsubishi'],
            ],
            [
                'name' => 'Aki Kering GS Astra MF 35AH',
                'slug' => 'aki-kering-gs-astra-mf-35ah',
                'description' => 'Aki kering maintenance free dengan teknologi terkini. Tahan lama, bebas perawatan, dan performa handal untuk kendaraan Anda.',
                'price' => 450000,
                'original_price' => 520000,
                'category' => 'Aki & Elektrik',
                'image_url' => 'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2022/10/7/80c906d7-fc98-4770-ab11-16dd67295896.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779156982&x-signature=Yf2aUXQl51STFh%2BQK7Nou9eu9Bc%3D&x-signature-webp=lqDqbA46Rfe62UMt8zAyNYd6zGQ%3D',
                'images' => [
                    'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2022/10/7/80c906d7-fc98-4770-ab11-16dd67295896.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779156982&x-signature=Yf2aUXQl51STFh%2BQK7Nou9eu9Bc%3D&x-signature-webp=lqDqbA46Rfe62UMt8zAyNYd6zGQ%3D',
                    'https://tokoakijogja.com/wp-content/uploads/2024/02/images-10.jpeg',
                ],
                'rating' => 4.7,
                'review_count' => 189,
                'stock' => 20,
                'brand' => 'GS Astra',
                'sku' => 'GS-MF-35AH',
                'is_popular' => true,
                'is_new' => false,
                'specifications' => [
                    'Kapasitas' => '35 AH',
                    'Tegangan' => '12V',
                    'Tipe' => 'Maintenance Free',
                    'CCA' => '300A',
                    'Dimensi' => '197x129x227mm',
                ],
                'compatible_vehicles' => ['Toyota Avanza', 'Honda Brio', 'Daihatsu Xenia'],
            ],
            [
                'name' => 'Ban Bridgestone Ecopia EP150 185/65 R15',
                'slug' => 'ban-bridgestone-ecopia-ep150-185-65-r15',
                'description' => 'Ban hemat bahan bakar dengan teknologi NanoPro-Tech. Memberikan kenyamanan berkendara optimal dengan daya cengkram yang baik di jalan basah maupun kering.',
                'price' => 750000,
                'original_price' => 850000,
                'category' => 'Ban & Velg',
                'image_url' => 'https://s.garasi.id/q80/store_products/fcca82cd-ea35-464a-aa8c-5cabd70cab96.jpg',
                'images' => [
                    'https://s.garasi.id/q80/store_products/fcca82cd-ea35-464a-aa8c-5cabd70cab96.jpg',
                    'https://down-id.img.susercontent.com/file/ca3783ba8937cb69b3d2f74cec70fa1d@resize_w450_nl.webp',
                ],
                'rating' => 4.9,
                'review_count' => 312,
                'stock' => 30,
                'brand' => 'Bridgestone',
                'sku' => 'BS-EP150-185',
                'is_popular' => true,
                'is_new' => false,
                'specifications' => [
                    'Ukuran' => '185/65 R15',
                    'Load Index' => '88',
                    'Speed Rating' => 'H',
                    'Tipe' => 'Tubeless',
                    'Pattern' => 'Ecopia EP150',
                ],
                'compatible_vehicles' => ['Toyota Vios', 'Honda City', 'Suzuki Ertiga'],
            ],
            [
                'name' => 'Filter Udara K&N High Performance',
                'slug' => 'filter-udara-kn-high-performance',
                'description' => 'Filter udara performa tinggi yang dapat dicuci dan digunakan kembali. Meningkatkan akselerasi dan tenaga mesin hingga 10% dibanding filter standar.',
                'price' => 320000,
                'original_price' => 380000,
                'category' => 'Filter',
                'image_url' => 'https://down-id.img.susercontent.com/file/3b53533d9f6d1a37529a1fd49c2c032f@resize_w450_nl.webp',
                'images' => [
                    'https://down-id.img.susercontent.com/file/3b53533d9f6d1a37529a1fd49c2c032f@resize_w450_nl.webp',
                    'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/110/MTA-179272748/k-n_filter-udara-k-n-knn-khusus-all-new-crv-turbo-2018-orginal-100-_full01.jpg',
                ],
                'rating' => 4.6,
                'review_count' => 98,
                'stock' => 15,
                'brand' => 'K&N',
                'sku' => 'KN-FILTER-HP',
                'is_popular' => false,
                'is_new' => true,
                'specifications' => [
                    'Material' => 'Cotton Gauze',
                    'Tipe' => 'Reusable',
                    'Peningkatan HP' => 'Up to 10%',
                    'Garansi' => '1 Juta Mil',
                ],
                'compatible_vehicles' => ['Honda Jazz', 'Toyota Yaris', 'Suzuki Swift'],
            ],
            [
                'name' => 'Kampas Rem Depan Bendix DB1175',
                'slug' => 'kampas-rem-depan-bendix-db1175',
                'description' => 'Kampas rem berkualitas tinggi dengan formula keramik untuk pengereman yang lebih responsif dan minim debu.',
                'price' => 185000,
                'original_price' => null,
                'category' => 'Rem & Kopling',
                'image_url' => 'https://down-id.img.susercontent.com/file/sg-11134201-7rd45-luno7g9kxldo5d_tn',
                'images' => [
                    'https://down-id.img.susercontent.com/file/sg-11134201-7rd45-luno7g9kxldo5d_tn',
                ],
                'rating' => 4.5,
                'review_count' => 156,
                'stock' => 40,
                'brand' => 'Bendix',
                'sku' => 'BDX-DB1175',
                'is_popular' => false,
                'is_new' => false,
                'specifications' => [
                    'Material' => 'Ceramic',
                    'Posisi' => 'Depan',
                    'Tipe' => 'Disc Brake',
                    'Ketebalan' => '12mm',
                ],
                'compatible_vehicles' => ['Toyota Avanza', 'Daihatsu Xenia', 'Honda Mobilio'],
            ],
            [
                'name' => 'Lampu LED Headlight H4 Osram Night Breaker',
                'slug' => 'lampu-led-headlight-h4-osram-night-breaker',
                'description' => 'Lampu LED headlight ultra terang dengan teknologi terkini. Cahaya putih 6000K memberikan visibilitas optimal di malam hari.',
                'price' => 280000,
                'original_price' => 350000,
                'category' => 'Lampu',
                'image_url' => 'https://p16-images-common-sign-sg.tokopedia-static.net/tos-maliva-i-o3syd03w52-us/409fd193bf9947558dded00902b66857~tplv-o3syd03w52-resize-jpeg:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779158716&x-signature=5evkNx%2BmgB7WJJ2C%2Fxo7Q9cB278%3D&x-signature-webp=hF6v1hEbTLsYQEcctM12JpGTLvU%3D',
                'images' => [
                    'https://p16-images-common-sign-sg.tokopedia-static.net/tos-maliva-i-o3syd03w52-us/409fd193bf9947558dded00902b66857~tplv-o3syd03w52-resize-jpeg:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779158716&x-signature=5evkNx%2BmgB7WJJ2C%2Fxo7Q9cB278%3D&x-signature-webp=hF6v1hEbTLsYQEcctM12JpGTLvU%3D',
                ],
                'rating' => 4.7,
                'review_count' => 203,
                'stock' => 25,
                'brand' => 'Osram',
                'sku' => 'OSR-NB-H4',
                'is_popular' => true,
                'is_new' => true,
                'specifications' => [
                    'Tipe' => 'H4',
                    'Warna' => '6000K White',
                    'Daya' => '25W',
                    'Lumen' => '6000lm',
                    'Garansi' => '2 Tahun',
                ],
                'compatible_vehicles' => ['Universal H4'],
            ],
            [
                'name' => 'Velg Racing TRD Sportivo 17 Inch',
                'slug' => 'velg-racing-trd-sportivo-17-inch',
                'description' => 'Velg racing ringan berbahan alloy premium. Desain sporty dengan finishing chrome yang elegan.',
                'price' => 2800000,
                'original_price' => 3200000,
                'category' => 'Ban & Velg',
                'image_url' => 'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/671f529d14c14dd4af0fba1e844b9ec9~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779158914&x-signature=PwOh9tXZMbi1tEe3oEnnTEBJnfM%3D&x-signature-webp=KV694qPDB68XByvEI8ySIlELZRA%3D',
                'images' => [
                    'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/671f529d14c14dd4af0fba1e844b9ec9~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779158914&x-signature=PwOh9tXZMbi1tEe3oEnnTEBJnfM%3D&x-signature-webp=KV694qPDB68XByvEI8ySIlELZRA%3D',
                ],
                'rating' => 4.8,
                'review_count' => 67,
                'stock' => 8,
                'brand' => 'TRD',
                'sku' => 'TRD-17-SPORT',
                'is_popular' => true,
                'is_new' => false,
                'specifications' => [
                    'Ukuran' => '17 Inch',
                    'PCD' => '4x100 / 4x114.3',
                    'ET' => '45',
                    'Material' => 'Alloy',
                    'Finishing' => 'Chrome',
                ],
                'compatible_vehicles' => ['Toyota', 'Honda', 'Suzuki'],
            ],
            [
                'name' => 'Wiper Bosch Aerotwin 20/18 Inch',
                'slug' => 'wiper-bosch-aerotwin-20-18-inch',
                'description' => 'Wiper premium tanpa rangka dengan teknologi beam blade. Memberikan sapuan yang merata dan bersih di semua kondisi cuaca.',
                'price' => 145000,
                'original_price' => 175000,
                'category' => 'Aksesoris',
                'image_url' => 'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2023/11/22/ad12b41c-3b87-4b58-b30d-a71886281025.png~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159073&x-signature=%2FpBH6xWQsYbMzSo2XgxxQvbFYbE%3D&x-signature-webp=28xN3sKCGCbY7uInTIoJL7IzosI%3D',
                'images' => [
                    'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2023/11/22/ad12b41c-3b87-4b58-b30d-a71886281025.png~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159073&x-signature=%2FpBH6xWQsYbMzSo2XgxxQvbFYbE%3D&x-signature-webp=28xN3sKCGCbY7uInTIoJL7IzosI%3D',
                ],
                'rating' => 4.6,
                'review_count' => 445,
                'stock' => 60,
                'brand' => 'Bosch',
                'sku' => 'BSH-AERO-2018',
                'is_popular' => false,
                'is_new' => false,
                'specifications' => [
                    'Ukuran' => '20/18 Inch',
                    'Tipe' => 'Beam Blade',
                    'Isi' => '2 pcs (set)',
                ],
                'compatible_vehicles' => ['Toyota Avanza', 'Honda Jazz', 'Suzuki Ertiga'],
            ],
            [
                'name' => 'Oli Transmisi Matic Toyota ATF WS',
                'slug' => 'oli-transmisi-matic-toyota-atf-ws',
                'description' => 'Oli transmisi otomatis original Toyota untuk transmisi matic. Menjaga performa transmisi tetap halus dan responsif.',
                'price' => 95000,
                'original_price' => null,
                'category' => 'Oli & Pelumas',
                'image_url' => 'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2022/9/8/1469a7e7-d83a-4ea1-95e3-82a021d96edf.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159119&x-signature=V3jpEtG5%2FJbvcBaDjAdyJQXosyk%3D&x-signature-webp=vYCzhGKiYuhh5tZC25TTIjYJJOE%3D',
                'images' => [
                    'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2022/9/8/1469a7e7-d83a-4ea1-95e3-82a021d96edf.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159119&x-signature=V3jpEtG5%2FJbvcBaDjAdyJQXosyk%3D&x-signature-webp=vYCzhGKiYuhh5tZC25TTIjYJJOE%3D',
                ],
                'rating' => 4.9,
                'review_count' => 178,
                'stock' => 100,
                'brand' => 'Toyota',
                'sku' => 'TYT-ATF-WS',
                'is_popular' => true,
                'is_new' => false,
                'specifications' => [
                    'Tipe' => 'ATF WS',
                    'Volume' => '1 Liter',
                    'Standar' => 'Toyota WS',
                    'Warna' => 'Merah',
                ],
                'compatible_vehicles' => ['Toyota Avanza', 'Toyota Innova', 'Toyota Rush'],
            ],
            [
                'name' => 'Kamera Mundur Universal HD 170 Derajat',
                'slug' => 'kamera-mundur-universal-hd-170-derajat',
                'description' => 'Kamera mundur resolusi HD dengan sudut pandang 170 derajat. Dilengkapi garis panduan parkir dinamis. Tahan air IP68.',
                'price' => 175000,
                'original_price' => 220000,
                'category' => 'Aksesoris',
                'image_url' => 'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2022/10/18/888af6f6-83cc-4d76-8a06-8e7c6167e24a.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159154&x-signature=FumDot5UAbHPpPvwz5fIOS%2BqWAg%3D&x-signature-webp=ghZGsPTIwHwnH99RFqyXL0VOcx4%3D',
                'images' => [
                    'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2022/10/18/888af6f6-83cc-4d76-8a06-8e7c6167e24a.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159154&x-signature=FumDot5UAbHPpPvwz5fIOS%2BqWAg%3D&x-signature-webp=ghZGsPTIwHwnH99RFqyXL0VOcx4%3D',
                ],
                'rating' => 4.4,
                'review_count' => 289,
                'stock' => 35,
                'brand' => 'Generic',
                'sku' => 'CAM-REAR-HD',
                'is_popular' => false,
                'is_new' => true,
                'specifications' => [
                    'Resolusi' => 'HD 720P',
                    'Sudut' => '170 Derajat',
                    'Waterproof' => 'IP68',
                    'Kabel' => '6 Meter',
                ],
                'compatible_vehicles' => ['Universal'],
            ],
            [
                'name' => 'Busi NGK Iridium IX BKR6EIX',
                'slug' => 'busi-ngk-iridium-ix-bkr6eix',
                'description' => 'Busi iridium premium dengan elektroda ultra tipis 0.6mm. Memberikan percikan api yang lebih kuat dan konsisten untuk pembakaran sempurna.',
                'price' => 85000,
                'original_price' => 100000,
                'category' => 'Mesin',
                'image_url' => 'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2023/3/17/1587dae1-f9e5-4185-b4de-88758e246b63.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159220&x-signature=egSQU812ygS%2BYxex0fF3M1w%2B7q0%3D&x-signature-webp=IF2XyEW%2B1GvEZVDBpfeoHBVYPhU%3D',
                'images' => [
                    'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/img/VqbcmM/2023/3/17/1587dae1-f9e5-4185-b4de-88758e246b63.jpg~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159220&x-signature=egSQU812ygS%2BYxex0fF3M1w%2B7q0%3D&x-signature-webp=IF2XyEW%2B1GvEZVDBpfeoHBVYPhU%3D',
                ],
                'rating' => 4.8,
                'review_count' => 567,
                'stock' => 200,
                'brand' => 'NGK',
                'sku' => 'NGK-BKR6EIX',
                'is_popular' => true,
                'is_new' => false,
                'specifications' => [
                    'Tipe' => 'Iridium IX',
                    'Gap' => '0.8mm',
                    'Thread' => '14mm',
                    'Reach' => '19mm',
                    'Umur Pakai' => '100.000 km',
                ],
                'compatible_vehicles' => ['Honda', 'Toyota', 'Suzuki', 'Mitsubishi'],
            ],
            [
                'name' => 'Karpet Mobil 3D All New Avanza 2022',
                'slug' => 'karpet-mobil-3d-all-new-avanza-2022',
                'description' => 'Karpet mobil custom fit 3D untuk All New Avanza 2022. Material karet premium anti slip, mudah dibersihkan.',
                'price' => 350000,
                'original_price' => 420000,
                'category' => 'Aksesoris',
                'image_url' => 'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/f753fbd858424f9192d7e2c71ca3a62a~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159265&x-signature=weSYruSQGUiy8qI5ABpkpajHyEs%3D&x-signature-webp=GeDOsi1oRKN9LVJIHdv%2BB6YDjjE%3D',
                'images' => [
                    'https://p16-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/f753fbd858424f9192d7e2c71ca3a62a~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1779159265&x-signature=weSYruSQGUiy8qI5ABpkpajHyEs%3D&x-signature-webp=GeDOsi1oRKN9LVJIHdv%2BB6YDjjE%3D',
                ],
                'rating' => 4.7,
                'review_count' => 134,
                'stock' => 20,
                'brand' => 'Karpet 3D',
                'sku' => 'K3D-AVANZA22',
                'is_popular' => false,
                'is_new' => true,
                'specifications' => [
                    'Material' => 'Karet Premium',
                    'Tipe' => 'Custom Fit 3D',
                    'Isi' => '5 pcs (full set)',
                    'Warna' => 'Hitam',
                ],
                'compatible_vehicles' => ['Toyota All New Avanza 2022'],
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $p) {
            $createdProducts[] = Product::create($p);
        }

        // 4. Services
        $servicesData = [
            [
                'name' => 'Servis Rutin 10.000 KM',
                'slug' => 'servis-rutin-10000-km',
                'description' => 'Paket servis rutin lengkap meliputi penggantian oli mesin, filter oli, pemeriksaan rem, pemeriksaan kelistrikan, dan 20+ poin pemeriksaan lainnya.',
                'price' => 250000,
                'original_price' => 320000,
                'category' => 'Servis Rutin',
                'image_url' => 'https://auto2000.co.id/berita-dan-tips/_next/image?url=https%3A%2F%2Fastradigitaldigiroomprd.blob.core.windows.net%2Fstorage-prd-001%2F20250421T075143882ZFOTO.webp&w=800&q=75',
                'rating' => 4.9,
                'review_count' => 456,
                'duration_minutes' => 90,
                'includes' => [
                    'Ganti Oli Mesin (1L)',
                    'Ganti Filter Oli',
                    'Cek Rem Depan & Belakang',
                    'Cek Kelistrikan',
                    'Cek Tekanan Ban',
                    'Cek Air Radiator',
                    'Cek Aki',
                    'Laporan Kondisi Kendaraan',
                ],
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Ganti Oli + Filter Lengkap',
                'slug' => 'ganti-oli-filter-lengkap',
                'description' => 'Penggantian oli mesin dengan oli berkualitas pilihan Anda, disertai penggantian filter oli baru.',
                'price' => 150000,
                'original_price' => 180000,
                'category' => 'Ganti Oli',
                'image_url' => 'https://cakramotor11.com/blog/wp-content/uploads/2024/02/cara-ganti-filter-oli-mobil-1.jpeg',
                'rating' => 4.8,
                'review_count' => 789,
                'duration_minutes' => 30,
                'includes' => [
                    'Ganti Oli Mesin (4L)',
                    'Ganti Filter Oli',
                    'Cek Level Cairan',
                    'Reset Indikator Oli',
                ],
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Tune Up Mesin Lengkap',
                'slug' => 'tune-up-mesin-lengkap',
                'description' => 'Tune up komprehensif untuk mengembalikan performa mesin ke kondisi optimal.',
                'price' => 450000,
                'original_price' => 550000,
                'category' => 'Tune Up',
                'image_url' => 'https://www.olx.co.id/news/wp-content/uploads/2023/11/tune-up-mobil-2-1-696x464.webp',
                'rating' => 4.7,
                'review_count' => 234,
                'duration_minutes' => 180,
                'includes' => [
                    'Bersih Throttle Body',
                    'Bersih Injector',
                    'Ganti Busi',
                    'Ganti Filter Udara',
                    'Setel Klep',
                    'Scan Diagnosa ECU',
                    'Test Drive',
                ],
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Balancing & Spooring',
                'slug' => 'balancing-spooring',
                'description' => 'Penyetelan keseimbangan roda dan geometri kemudi untuk kenyamanan berkendara optimal.',
                'price' => 200000,
                'original_price' => 250000,
                'category' => 'Balancing & Spooring',
                'image_url' => 'https://www.carsome.id/news/wp-content/uploads/Wheel-alignment--1024x576.jpg',
                'rating' => 4.6,
                'review_count' => 345,
                'duration_minutes' => 60,
                'includes' => [
                    'Balancing 4 Roda',
                    'Spooring (Alignment)',
                    'Cek Kondisi Ban',
                    'Cek Kaki-kaki',
                ],
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Servis AC Mobil Lengkap',
                'slug' => 'servis-ac-mobil-lengkap',
                'description' => 'Servis AC komprehensif meliputi pembersihan evaporator, kondensor, pengecekan freon, dan perbaikan kebocoran.',
                'price' => 350000,
                'original_price' => 420000,
                'category' => 'Servis AC',
                'image_url' => 'https://asset.kompas.com/crops/Sc4QSaO6EHrn2Gfsoyz5wcXXg-U=/108x102:972x678/1200x800/data/photo/2022/07/14/62cf95a122954.jpg',
                'rating' => 4.8,
                'review_count' => 178,
                'duration_minutes' => 120,
                'includes' => [
                    'Bersih Evaporator',
                    'Bersih Kondensor',
                    'Cek & Isi Freon',
                    'Cek Kompresor',
                    'Cek Kebocoran',
                    'Ganti Filter Kabin',
                ],
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Ganti Kampas Rem Depan',
                'slug' => 'ganti-kampas-rem-depan',
                'description' => 'Penggantian kampas rem depan dengan produk berkualitas. Termasuk pemeriksaan cakram rem.',
                'price' => 280000,
                'original_price' => null,
                'category' => 'Servis Rem',
                'image_url' => 'https://astraotoshop.com/_next/image?url=https%3A%2F%2Fastraotoshop.com%2Fasset%2Farticle-aop%2Fbiaya%20ganti%20kampas%20rem%20mobil_20251117.webp&w=640&q=75',
                'rating' => 4.7,
                'review_count' => 267,
                'duration_minutes' => 45,
                'includes' => [
                    'Ganti Kampas Rem Depan',
                    'Cek Cakram Rem',
                    'Bersih Kaliper',
                    'Cek Minyak Rem',
                    'Test Pengereman',
                ],
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Servis Kelistrikan & Diagnosa',
                'slug' => 'servis-kelistrikan-diagnosa',
                'description' => 'Diagnosa dan perbaikan masalah kelistrikan kendaraan menggunakan alat scan terkini.',
                'price' => 200000,
                'original_price' => null,
                'category' => 'Servis Kelistrikan',
                'image_url' => 'https://bjmautocare.com/wp-content/uploads/2025/08/Restorasi-kelistrikan-mobil-semarang-cover.jpg',
                'rating' => 4.5,
                'review_count' => 123,
                'duration_minutes' => 90,
                'includes' => [
                    'Scan Diagnosa OBD2',
                    'Cek Sistem Kelistrikan',
                    'Cek Alternator',
                    'Cek Starter',
                    'Laporan Diagnosa',
                ],
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Poles & Coating Eksterior',
                'slug' => 'poles-coating-eksterior',
                'description' => 'Poles body mobil dengan compound premium dan aplikasi coating nano ceramic untuk perlindungan cat jangka panjang.',
                'price' => 800000,
                'original_price' => 1000000,
                'category' => 'Cat & Body Repair',
                'image_url' => 'https://carzwerk.com/mitsubishi-evolution-4-cn9a-restoration-refresh-protection/#!enviragallery22288-22260',
                'rating' => 4.9,
                'review_count' => 89,
                'duration_minutes' => 240,
                'includes' => [
                    'Cuci & Decontaminasi',
                    'Poles 2 Step',
                    'Aplikasi Nano Coating',
                    'Poles Kaca',
                    'Dressing Ban & Plastik',
                ],
                'is_popular' => true,
                'is_available' => true,
            ],
        ];

        $createdServices = [];
        foreach ($servicesData as $s) {
            $createdServices[] = Service::create($s);
        }

        // 5. Reviews
        Review::create([
            'product_id' => $createdProducts[0]->id,
            'user_id' => $customer->id,
            'user_name' => 'Budi Santoso',
            'rating' => 5.0,
            'comment' => 'Oli terbaik yang pernah saya pakai! Mesin terasa lebih halus dan responsif. Sangat direkomendasikan untuk mobil harian.',
            'helpful_count' => 12,
        ]);

        Review::create([
            'product_id' => $createdProducts[0]->id,
            'user_id' => $customer2->id,
            'user_name' => 'Siti Rahayu',
            'rating' => 4.5,
            'comment' => 'Kualitas bagus, harga terjangkau. Pengiriman cepat dan packaging aman. Akan beli lagi.',
            'helpful_count' => 8,
        ]);

        Review::create([
            'product_id' => $createdProducts[1]->id,
            'user_id' => $customer->id,
            'user_name' => 'Dewi Lestari',
            'rating' => 4.0,
            'comment' => 'Aki bagus, sudah 1 tahun tidak ada masalah. Starter selalu kencang. Harga sesuai kualitas.',
            'helpful_count' => 6,
        ]);

        Review::create([
            'product_id' => $createdProducts[2]->id,
            'user_id' => $customer->id,
            'user_name' => 'Rudi Hermawan',
            'rating' => 5.0,
            'comment' => 'Ban Bridgestone memang juara! Grip bagus, nyaman di jalan basah, dan hemat BBM. Worth it banget!',
            'helpful_count' => 18,
        ]);

        // 6. Promo Codes
        PromoCode::create([
            'code' => 'BENGKEL10',
            'type' => 'percent',
            'value' => 10,
            'min_spend' => 100000,
            'is_active' => true,
        ]);

        PromoCode::create([
            'code' => 'NEWUSER20',
            'type' => 'percent',
            'value' => 20,
            'min_spend' => 150000,
            'is_active' => true,
        ]);

        PromoCode::create([
            'code' => 'SERVIS15',
            'type' => 'percent',
            'value' => 15,
            'min_spend' => 200000,
            'is_active' => true,
        ]);

        PromoCode::create([
            'code' => 'HEMAT50K',
            'type' => 'fixed',
            'value' => 50000,
            'min_spend' => 300000,
            'is_active' => true,
        ]);

        // 7. Banners
        Banner::create([
            'title' => 'Promo Ganti Oli',
            'subtitle' => 'Diskon 30% untuk semua jenis oli',
            'image_url' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=800&h=400&fit=crop',
            'color' => 'FF6B00',
            'link_url' => '/products?category=Oli+%26+Pelumas',
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Servis Gratis Cek Rem',
            'subtitle' => 'Setiap pembelian ban min. 2 pcs',
            'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=400&fit=crop',
            'color' => '1A1A2E',
            'link_url' => '/services',
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Flash Sale Aki Mobil',
            'subtitle' => 'Harga spesial aki GS Astra hari ini saja!',
            'image_url' => 'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=800&h=400&fit=crop',
            'color' => 'CC5500',
            'link_url' => '/products?category=Aki+%26+Elektrik',
            'is_active' => true,
        ]);

        // 8. Sample Orders
        $order1 = Order::create([
            'order_number' => 'BK'.strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'subtotal' => 635000,
            'shipping_cost' => 15000,
            'discount' => 63500,
            'total' => 586500,
            'status' => 'Selesai',
            'payment_method' => 'Transfer Bank',
            'shipping_method' => 'Antar ke Lokasi',
            'shipping_address' => $addr1->recipient_name.' - '.$addr1->full_address,
            'notes' => 'Tolong antar sore hari setelah jam 16:00',
            'promo_code' => 'BENGKEL10',
            'created_at' => now()->subDays(3),
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $createdProducts[0]->id,
            'product_name' => $createdProducts[0]->name,
            'price' => $createdProducts[0]->price,
            'quantity' => 1,
            'subtotal' => $createdProducts[0]->price,
            'image_url' => $createdProducts[0]->image_url,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $createdProducts[1]->id,
            'product_name' => $createdProducts[1]->name,
            'price' => $createdProducts[1]->price,
            'quantity' => 1,
            'subtotal' => $createdProducts[1]->price,
            'image_url' => $createdProducts[1]->image_url,
        ]);

        $order2 = Order::create([
            'order_number' => 'BK'.strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'subtotal' => 370000,
            'shipping_cost' => 0,
            'discount' => 50000,
            'total' => 320000,
            'status' => 'Diproses',
            'payment_method' => 'Bayar di Tempat (COD)',
            'shipping_method' => 'Ambil Sendiri',
            'shipping_address' => 'Ambil langsung di BengkelKu Pusat',
            'notes' => 'Saya ambil hari sabtu pagi',
            'promo_code' => 'HEMAT50K',
            'created_at' => now()->subDay(),
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $createdProducts[4]->id,
            'product_name' => $createdProducts[4]->name,
            'price' => $createdProducts[4]->price,
            'quantity' => 2,
            'subtotal' => 370000,
            'image_url' => $createdProducts[4]->image_url,
        ]);

        $order3 = Order::create([
            'order_number' => 'BK'.strtoupper(Str::random(6)),
            'user_id' => $customer2->id,
            'subtotal' => 750000,
            'shipping_cost' => 10000,
            'discount' => 0,
            'total' => 760000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'Dompet Digital',
            'shipping_method' => 'Pengiriman Reguler',
            'shipping_address' => 'Siti Rahayu - Jl. Sudirman No 10, Jakarta Selatan',
            'notes' => null,
            'promo_code' => null,
            'created_at' => now()->subHours(2),
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $createdProducts[2]->id,
            'product_name' => $createdProducts[2]->name,
            'price' => $createdProducts[2]->price,
            'quantity' => 1,
            'subtotal' => $createdProducts[2]->price,
            'image_url' => $createdProducts[2]->image_url,
        ]);

        // 9. Service Bookings
        ServiceBooking::create([
            'booking_number' => 'SVC'.strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'service_id' => $createdServices[0]->id,
            'booking_date' => now()->addDays(2),
            'time_slot' => '09:00 - 10:30',
            'vehicle_info' => 'Toyota Avanza Veloz 2021 (B 1234 ABC)',
            'status' => 'Dikonfirmasi',
            'notes' => 'Tolong sekalian cek rem belakang',
            'total_price' => $createdServices[0]->price,
        ]);

        ServiceBooking::create([
            'booking_number' => 'SVC'.strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'service_id' => $createdServices[2]->id,
            'booking_date' => now()->subDays(5),
            'time_slot' => '13:00 - 15:00',
            'vehicle_info' => 'Toyota Avanza Veloz 2021 (B 1234 ABC)',
            'status' => 'Selesai',
            'notes' => 'Tune up rutin tahunan',
            'total_price' => $createdServices[2]->price,
        ]);

        ServiceBooking::create([
            'booking_number' => 'SVC'.strtoupper(Str::random(6)),
            'user_id' => $customer2->id,
            'service_id' => $createdServices[4]->id,
            'booking_date' => now()->addDays(1),
            'time_slot' => '10:30 - 12:00',
            'vehicle_info' => 'Honda Brio RS 2020 (B 5678 DEF)',
            'status' => 'Menunggu Konfirmasi',
            'notes' => 'AC kurang dingin saat siang hari',
            'total_price' => $createdServices[4]->price,
        ]);

        // 10. Notifications
        Notification::create([
            'user_id' => $customer->id,
            'title' => 'Selamat Datang di BengkelKu! 🚗',
            'message' => 'Terima kasih telah bergabung. Anda mendapatkan 100 poin loyalitas pertama!',
            'type' => 'promo',
            'is_read' => true,
        ]);

        Notification::create([
            'user_id' => $customer->id,
            'title' => 'Booking Servis Dikonfirmasi ✅',
            'message' => 'Booking servis Anda untuk Servis Rutin 10.000 KM pada tanggal '.now()->addDays(2)->format('d M Y').' telah dikonfirmasi mekanik kami.',
            'type' => 'booking',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $customer->id,
            'title' => 'Pesanan Sedang Diproses 📦',
            'message' => 'Pesanan '.$order2->order_number.' sedang disiapkan oleh tim gudang BengkelKu.',
            'type' => 'order',
            'is_read' => false,
        ]);
    }
}
