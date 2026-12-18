<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Database\Seeder;

class ResepSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seluruh bahan baku MUR Coffee disetarakan ke satuan gram
        $bahanList = [
            // Kopi & Susu
            ['Espresso', 5000],
            ['Kopi Bubuk', 3000],
            ['Fresh Milk', 10000],
            ['Oat Milk', 5000],
            ['Susu Kental Manis', 3000],
            ['Creamer', 2000],
            ['Vanilla Creamer', 2000],
            ['Air Mineral', 20000],
            ['Air Soda', 10000],
            ['Es Batu', 15000],

            // Sirup & Saus
            ['Gula Aren Cair', 3000],
            ['Simple Syrup', 3000],
            ['Brown Sugar Syrup', 2000],
            ['Vanilla Syrup', 3000],
            ['Hazelnut Syrup', 2000],
            ['Butterscotch Syrup', 2000],
            ['Caramel Sauce', 2000],
            ['Apple Syrup', 2000],
            ['Apple Juice', 3000],
            ['Lemon Juice', 1500],
            ['Lemon Syrup', 2000],
            ['Lychee Syrup', 2000],
            ['Yellow Squash Syrup', 2000],
            ['Strawberry Syrup', 2000],
            ['Blue Syrup', 2000],

            // Bubuk, Teh & Topping
            ['Bubuk Cokelat', 2000],
            ['Bubuk Dark Chocolate', 2000],
            ['Red Velvet Powder', 2000],
            ['Taro Powder', 2000],
            ['Matcha Powder', 2000],
            ['Teh Thai Pekat', 5000],
            ['Teh Seduh', 8000],
            ['Biskuit Regal', 2000],
            ['Buah Leci', 3000],

            // Bahan Food (semua dalam gram)
            ['Mi Ramen', 5000],
            ['Kaldu Ayam', 1000],
            ['Kecap Asin', 2000],
            ['Minyak Wijen', 1000],
            ['Saus Tiram', 1000],
            ['Nori', 600],
            ['Telur', 5500],
            ['Nasi Putih', 10000],
            ['Ayam', 8000],
            ['Cumi Bersih', 4000],
            ['Lengkuas Parut', 2000],
            ['Bawang Putih', 1500],
            ['Bawang Merah', 3000],
            ['Ketumbar', 1000],
            ['Kunyit', 1000],
            ['Jahe', 1000],
            ['Daun Salam', 500],
            ['Daun Jeruk', 500],
            ['Serai', 2000],
            ['Cabai Merah', 3000],
            ['Cabai Rawit', 1500],
            ['Cabai Hijau Besar', 3000],
            ['Cabai Rawit Hijau', 1500],
            ['Tomat', 3000],
            ['Tomat Hijau', 3000],
            ['Jeruk Nipis', 2000],
            ['Air Kelapa', 5000],
            ['Gula Merah', 2000],
            ['Kecap Manis', 3000],

            // Bahan Snacks (semua dalam gram)
            ['Selada', 3000],
            ['Wortel', 2000],
            ['Timun', 2000],
            ['Jagung Manis', 2000],
            ['Mayonnaise', 3000],
            ['Saus Sambal', 3000],
            ['Kentang Frozen', 6000],
            ['Bubuk Seasoning', 1000],
            ['Pisang Kepok', 5000],
            ['Tepung Terigu', 3000],
            ['Tepung Beras', 2000],
            ['Gula Pasir', 3000],
            ['Nugget Ayam Frozen', 6000],
            ['Sosis', 6000],
            ['Onion Ring', 4000],
        ];

        $bahanMap = [];
        foreach ($bahanList as [$nama, $stok]) {
            $bb = BahanBaku::updateOrCreate(
                ['nama_bahan' => $nama],
                ['stok_sekarang' => $stok, 'satuan' => 'gram']
            );
            $bahanMap[$nama] = $bb->id;
        }

        // Kecuali Cup: dihitung per sajian (pcs) untuk Cup Kecil (R) dan Cup Besar (L)
        $cupKecil = BahanBaku::updateOrCreate(
            ['nama_bahan' => 'Cup Kecil (R)'],
            ['stok_sekarang' => 200, 'satuan' => 'pcs']
        );
        $cupBesar = BahanBaku::updateOrCreate(
            ['nama_bahan' => 'Cup Besar (L)'],
            ['stok_sekarang' => 200, 'satuan' => 'pcs']
        );
        $bahanMap['Cup Kecil (R)'] = $cupKecil->id;
        $bahanMap['Cup Besar (L)'] = $cupBesar->id;

        // Pastikan seluruh bahan baku selain Cup seragam ke satuan gram
        BahanBaku::whereNotIn('nama_bahan', ['Cup Kecil (R)', 'Cup Besar (L)'])
            ->where('satuan', '!=', 'gram')
            ->update(['satuan' => 'gram']);

        // Hapus item lama 'Cup' generik jika tidak dipakai resep
        $oldCup = BahanBaku::where('nama_bahan', 'Cup')->first();
        if ($oldCup && !Resep::where('bahan_baku_id', $oldCup->id)->exists()) {
            $oldCup->delete();
        }

        // 2. Seluruh takaran resep disetarakan ke hitungan gram
        // Acuan konversi dapur:
        // - Cairan (espresso, susu, air, teh, sirup, jus, skm): 1 ml = 1 gram
        // - 1 sdt = 5 gram, 1 sdm = 15 gram
        // - 1 lembar nori = 3 gram, 1 butir telur = 55 gram
        // - 1 siung bawang putih = 5 gram, 1 siung bawang merah = 8 gram
        // - 1 ruas kunyit/jahe = 10 gram, 1 lembar daun salam/jeruk = 1 gram, 1 batang serai = 15 gram
        // - 1 buah cabai besar = 10 gram, 1 buah cabai rawit = 3 gram
        // - 1 buah tomat = 60 gram, 1 buah jeruk nipis = 40 gram, 1 buah leci = 15 gram
        // - 1 buah pisang kepok = 80 gram, 1 buah nugget = 20 gram, 1 buah sosis = 35 gram, 1 buah onion ring = 20 gram
        $recipes = [
            // 1. SIGNATURE
            'MUR Coffee (R)' => [
                'cara' => '1. Campurkan gula aren 20 gram dan creamer 10 gram. 2. Masukkan es batu ke gelas. 3. Tuangkan fresh milk 120 gram. 4. Tuangkan espresso 30 gram. 5. Aduk atau sajikan berlapis.',
                'bahan' => [['Espresso', 30], ['Fresh Milk', 120], ['Gula Aren Cair', 20], ['Creamer', 10]],
            ],
            'MUR Coffee (L)' => [
                'cara' => '1. Campurkan gula aren 30 gram dan creamer 15 gram. 2. Masukkan es batu ke gelas 22 oz. 3. Tuangkan fresh milk 160 gram. 4. Tuangkan espresso 60 gram. 5. Aduk atau sajikan berlapis.',
                'bahan' => [['Espresso', 60], ['Fresh Milk', 160], ['Gula Aren Cair', 30], ['Creamer', 15]],
            ],
            'Apple Fruittea (R)' => [
                'cara' => '1. Masukkan apple syrup 25 gram, apple juice 80 gram, dan lemon juice 5 gram ke gelas. 2. Tambahkan es batu. 3. Tuangkan air soda 100 gram. 4. Aduk perlahan dan sajikan.',
                'bahan' => [['Apple Syrup', 25], ['Apple Juice', 80], ['Air Soda', 100], ['Lemon Juice', 5]],
            ],
            'Apple Fruittea (L)' => [
                'cara' => '1. Masukkan apple syrup 35 gram, apple juice 110 gram, dan lemon juice 8 gram ke gelas 22 oz. 2. Tambahkan es batu. 3. Tuangkan air soda 140 gram. 4. Aduk perlahan dan sajikan.',
                'bahan' => [['Apple Syrup', 35], ['Apple Juice', 110], ['Air Soda', 140], ['Lemon Juice', 8]],
            ],
            'Vanilla Milk Signature (R)' => [
                'cara' => '1. Larutkan vanilla creamer 10 gram dengan sedikit susu. 2. Tambahkan vanilla syrup 25 gram dan simple syrup 10 gram. 3. Tuangkan sisa fresh milk (total 150 gram). 4. Tambahkan es batu dan aduk rata.',
                'bahan' => [['Fresh Milk', 150], ['Vanilla Syrup', 25], ['Simple Syrup', 10], ['Vanilla Creamer', 10]],
            ],
            'Vanilla Milk Signature (L)' => [
                'cara' => '1. Larutkan vanilla creamer 15 gram dengan sedikit susu. 2. Tambahkan vanilla syrup 35 gram dan simple syrup 15 gram. 3. Tuangkan sisa fresh milk (total 200 gram). 4. Tambahkan es batu dan aduk rata.',
                'bahan' => [['Fresh Milk', 200], ['Vanilla Syrup', 35], ['Simple Syrup', 15], ['Vanilla Creamer', 15]],
            ],

            // 2. COFFEE
            'Espresso (R)' => [
                'cara' => 'Ekstrak single shot espresso (30 gram) dan sajikan langsung pada cangkir espresso.',
                'bahan' => [['Espresso', 30]],
            ],
            'Brown Coffee (R)' => [
                'cara' => 'Campurkan brown sugar syrup 20 gram, es batu, fresh milk 120 gram, lalu tuangkan espresso 30 gram.',
                'bahan' => [['Espresso', 30], ['Brown Sugar Syrup', 20], ['Fresh Milk', 120]],
            ],
            'Vietnam Drip (R)' => [
                'cara' => '1. Masukkan susu kental manis 30 gram ke gelas. 2. Seduh kopi bubuk 15 gram menggunakan alat Vietnam drip. 3. Tunggu ekstraksi selesai. 4. Aduk dan tambahkan es jika disajikan dingin.',
                'bahan' => [['Kopi Bubuk', 15], ['Susu Kental Manis', 30]],
            ],
            'Americano (R)' => [
                'cara' => 'Campurkan air 150 gram dan espresso 30 gram. Untuk iced Americano, gunakan air dingin dan es.',
                'bahan' => [['Espresso', 30], ['Air Mineral', 150]],
            ],
            'Americano (L)' => [
                'cara' => 'Campurkan air 200 gram dan espresso 60 gram. Untuk iced Americano, gunakan air dingin dan es.',
                'bahan' => [['Espresso', 60], ['Air Mineral', 200]],
            ],
            'Coffee Latte (R)' => [
                'cara' => 'Tuangkan espresso 30 gram, tambahkan fresh milk 150 gram. Untuk versi panas, steam susu sekitar 55-65 derajat C.',
                'bahan' => [['Espresso', 30], ['Fresh Milk', 150]],
            ],
            'Coffee Latte (L)' => [
                'cara' => 'Tuangkan espresso 60 gram, tambahkan fresh milk 200 gram. Untuk versi panas, steam susu sekitar 55-65 derajat C.',
                'bahan' => [['Espresso', 60], ['Fresh Milk', 200]],
            ],
            'Vanilla Coffee (R)' => [
                'cara' => 'Campurkan vanilla syrup 20 gram, fresh milk 130 gram, es batu, lalu tuangkan espresso 30 gram.',
                'bahan' => [['Espresso', 30], ['Vanilla Syrup', 20], ['Fresh Milk', 130]],
            ],
            'Vanilla Coffee (L)' => [
                'cara' => 'Campurkan vanilla syrup 30 gram, fresh milk 180 gram, es batu, lalu tuangkan espresso 60 gram.',
                'bahan' => [['Espresso', 60], ['Vanilla Syrup', 30], ['Fresh Milk', 180]],
            ],
            'Hazelnut Coffee (R)' => [
                'cara' => 'Campurkan hazelnut syrup 20 gram, fresh milk 130 gram, es batu, lalu tuangkan espresso 30 gram.',
                'bahan' => [['Espresso', 30], ['Hazelnut Syrup', 20], ['Fresh Milk', 130]],
            ],
            'Hazelnut Coffee (L)' => [
                'cara' => 'Campurkan hazelnut syrup 30 gram, fresh milk 180 gram, es batu, lalu tuangkan espresso 60 gram.',
                'bahan' => [['Espresso', 60], ['Hazelnut Syrup', 30], ['Fresh Milk', 180]],
            ],
            'Butterscotch Coffee (R)' => [
                'cara' => 'Campurkan butterscotch syrup 20 gram, fresh milk 130 gram, es batu, lalu tuangkan espresso 30 gram.',
                'bahan' => [['Espresso', 30], ['Butterscotch Syrup', 20], ['Fresh Milk', 130]],
            ],
            'Butterscotch Coffee (L)' => [
                'cara' => 'Campurkan butterscotch syrup 30 gram, fresh milk 180 gram, es batu, lalu tuangkan espresso 60 gram.',
                'bahan' => [['Espresso', 60], ['Butterscotch Syrup', 30], ['Fresh Milk', 180]],
            ],
            'Oatmilk Coffee (R)' => [
                'cara' => 'Campurkan espresso 30 gram dengan oat milk 150 gram. Tambahkan es untuk versi dingin.',
                'bahan' => [['Espresso', 30], ['Oat Milk', 150]],
            ],
            'Oatmilk Coffee (L)' => [
                'cara' => 'Campurkan espresso 60 gram dengan oat milk 200 gram. Tambahkan es untuk versi dingin.',
                'bahan' => [['Espresso', 60], ['Oat Milk', 200]],
            ],
            'Aren Coffee (R)' => [
                'cara' => 'Campurkan gula aren cair 25 gram, es batu, fresh milk 130 gram, lalu tuangkan espresso 30 gram.',
                'bahan' => [['Espresso', 30], ['Gula Aren Cair', 25], ['Fresh Milk', 130]],
            ],
            'Aren Coffee (L)' => [
                'cara' => 'Campurkan gula aren cair 35 gram, es batu, fresh milk 180 gram, lalu tuangkan espresso 60 gram.',
                'bahan' => [['Espresso', 60], ['Gula Aren Cair', 35], ['Fresh Milk', 180]],
            ],
            'Caramel Machiato (R)' => [
                'cara' => 'Campurkan vanilla syrup 20 gram dan fresh milk 130 gram, tambahkan es, tuangkan espresso 30 gram, lalu beri caramel sauce 15 gram.',
                'bahan' => [['Espresso', 30], ['Vanilla Syrup', 20], ['Fresh Milk', 130], ['Caramel Sauce', 15]],
            ],
            'Caramel Machiato (L)' => [
                'cara' => 'Campurkan vanilla syrup 25 gram dan fresh milk 180 gram, tambahkan es, tuangkan espresso 60 gram, lalu beri caramel sauce 20 gram.',
                'bahan' => [['Espresso', 60], ['Vanilla Syrup', 25], ['Fresh Milk', 180], ['Caramel Sauce', 20]],
            ],
            'Regal Coffee (R)' => [
                'cara' => 'Campurkan vanilla syrup 15 gram, fresh milk 120 gram, dan espresso 30 gram. Tambahkan es serta biskuit Regal 20 gram yang dihancurkan.',
                'bahan' => [['Espresso', 30], ['Vanilla Syrup', 15], ['Fresh Milk', 120], ['Biskuit Regal', 20]],
            ],
            'Regal Coffee (L)' => [
                'cara' => 'Campurkan vanilla syrup 20 gram, fresh milk 170 gram, dan espresso 60 gram. Tambahkan es serta biskuit Regal 30 gram yang dihancurkan.',
                'bahan' => [['Espresso', 60], ['Vanilla Syrup', 20], ['Fresh Milk', 170], ['Biskuit Regal', 30]],
            ],
            'Mochaccino (R)' => [
                'cara' => 'Larutkan bubuk cokelat 20 gram dengan sedikit air hangat, campurkan espresso 30 gram dan fresh milk 130 gram.',
                'bahan' => [['Espresso', 30], ['Bubuk Cokelat', 20], ['Fresh Milk', 130]],
            ],
            'Mochaccino (L)' => [
                'cara' => 'Larutkan bubuk cokelat 25 gram dengan sedikit air hangat, campurkan espresso 60 gram dan fresh milk 180 gram.',
                'bahan' => [['Espresso', 60], ['Bubuk Cokelat', 25], ['Fresh Milk', 180]],
            ],

            // 3. NON COFFEE
            'Dark Chocolate (R)' => [
                'cara' => 'Larutkan bubuk dark chocolate 25 gram dengan 30-40 gram air hangat, lalu campurkan fresh milk 150 gram dan es batu.',
                'bahan' => [['Bubuk Dark Chocolate', 25], ['Fresh Milk', 150]],
            ],
            'Dark Chocolate (L)' => [
                'cara' => 'Larutkan bubuk dark chocolate 35 gram dengan 30-40 gram air hangat, lalu campurkan fresh milk 200 gram dan es batu.',
                'bahan' => [['Bubuk Dark Chocolate', 35], ['Fresh Milk', 200]],
            ],
            'Red Velvet (R)' => [
                'cara' => 'Larutkan red velvet powder 25 gram dengan 30-40 gram air hangat, lalu campurkan fresh milk 150 gram dan es batu.',
                'bahan' => [['Red Velvet Powder', 25], ['Fresh Milk', 150]],
            ],
            'Red Velvet (L)' => [
                'cara' => 'Larutkan red velvet powder 35 gram dengan 30-40 gram air hangat, lalu campurkan fresh milk 200 gram dan es batu.',
                'bahan' => [['Red Velvet Powder', 35], ['Fresh Milk', 200]],
            ],
            'Taro (R)' => [
                'cara' => 'Larutkan taro powder 25 gram dengan 30-40 gram air hangat, lalu campurkan fresh milk 150 gram dan es batu.',
                'bahan' => [['Taro Powder', 25], ['Fresh Milk', 150]],
            ],
            'Taro (L)' => [
                'cara' => 'Larutkan taro powder 35 gram dengan 30-40 gram air hangat, lalu campurkan fresh milk 200 gram dan es batu.',
                'bahan' => [['Taro Powder', 35], ['Fresh Milk', 200]],
            ],
            'Thai Tea (R)' => [
                'cara' => 'Campurkan teh Thai pekat 100 gram dengan susu kental manis 30 gram, tambahkan es batu, lalu tuang fresh milk 50 gram.',
                'bahan' => [['Teh Thai Pekat', 100], ['Susu Kental Manis', 30], ['Fresh Milk', 50]],
            ],
            'Thai Tea (L)' => [
                'cara' => 'Campurkan teh Thai pekat 130 gram dengan susu kental manis 40 gram, tambahkan es batu, lalu tuang fresh milk 70 gram.',
                'bahan' => [['Teh Thai Pekat', 130], ['Susu Kental Manis', 40], ['Fresh Milk', 70]],
            ],
            'Lemon Tea (R)' => [
                'cara' => 'Campurkan teh 120 gram, lemon syrup 20 gram, dan simple syrup 15 gram. Tambahkan es batu dan aduk rata.',
                'bahan' => [['Teh Seduh', 120], ['Lemon Syrup', 20], ['Simple Syrup', 15]],
            ],
            'Lemon Tea (L)' => [
                'cara' => 'Campurkan teh 170 gram, lemon syrup 25 gram, dan simple syrup 20 gram. Tambahkan es batu dan aduk rata.',
                'bahan' => [['Teh Seduh', 170], ['Lemon Syrup', 25], ['Simple Syrup', 20]],
            ],
            'Lychee Tea (R)' => [
                'cara' => 'Campurkan teh 120 gram dan lychee syrup 20 gram, tambahkan es batu dan buah leci 30 gram (2 buah).',
                'bahan' => [['Teh Seduh', 120], ['Lychee Syrup', 20], ['Buah Leci', 30]],
            ],
            'Lychee Tea (L)' => [
                'cara' => 'Campurkan teh 170 gram dan lychee syrup 30 gram, tambahkan es batu dan buah leci 45 gram (3 buah).',
                'bahan' => [['Teh Seduh', 170], ['Lychee Syrup', 30], ['Buah Leci', 45]],
            ],
            'Matcha Latte (R)' => [
                'cara' => 'Larutkan matcha powder 20 gram dengan sedikit air hangat sampai tidak menggumpal, kemudian campurkan fresh milk 150 gram.',
                'bahan' => [['Matcha Powder', 20], ['Fresh Milk', 150]],
            ],
            'Matcha Latte (L)' => [
                'cara' => 'Larutkan matcha powder 25 gram dengan sedikit air hangat sampai tidak menggumpal, kemudian campurkan fresh milk 200 gram.',
                'bahan' => [['Matcha Powder', 25], ['Fresh Milk', 200]],
            ],
            'Milky Regal Signature (R)' => [
                'cara' => 'Campurkan fresh milk 150 gram dan vanilla syrup 15 gram. Tambahkan biskuit Regal 20 gram yang dihancurkan dan es batu.',
                'bahan' => [['Biskuit Regal', 20], ['Fresh Milk', 150], ['Vanilla Syrup', 15]],
            ],
            'Milky Regal Signature (L)' => [
                'cara' => 'Campurkan fresh milk 200 gram dan vanilla syrup 20 gram. Tambahkan biskuit Regal 30 gram yang dihancurkan dan es batu.',
                'bahan' => [['Biskuit Regal', 30], ['Fresh Milk', 200], ['Vanilla Syrup', 20]],
            ],

            // 4. MOCKTAIL
            'Yellow Squash (R)' => [
                'cara' => '1. Masukkan yellow squash syrup 25 gram, lemon juice 5 gram, dan simple syrup 10 gram. 2. Tambahkan es batu. 3. Tuangkan air soda 150 gram. 4. Aduk ringan dan beri garnish irisan lemon.',
                'bahan' => [['Yellow Squash Syrup', 25], ['Lemon Juice', 5], ['Simple Syrup', 10], ['Air Soda', 150]],
            ],
            'Yellow Squash (L)' => [
                'cara' => '1. Masukkan yellow squash syrup 35 gram, lemon juice 8 gram, dan simple syrup 15 gram ke gelas 22 oz. 2. Tambahkan es batu. 3. Tuangkan air soda 200 gram. 4. Aduk ringan dan beri garnish irisan lemon.',
                'bahan' => [['Yellow Squash Syrup', 35], ['Lemon Juice', 8], ['Simple Syrup', 15], ['Air Soda', 200]],
            ],
            'Strawberry Squash (R)' => [
                'cara' => '1. Masukkan strawberry syrup 25 gram, lemon juice 5 gram, dan simple syrup 10 gram. 2. Tambahkan es batu. 3. Tuangkan air soda 150 gram. 4. Aduk ringan dan beri garnish strawberry.',
                'bahan' => [['Strawberry Syrup', 25], ['Lemon Juice', 5], ['Simple Syrup', 10], ['Air Soda', 150]],
            ],
            'Strawberry Squash (L)' => [
                'cara' => '1. Masukkan strawberry syrup 35 gram, lemon juice 8 gram, dan simple syrup 15 gram ke gelas 22 oz. 2. Tambahkan es batu. 3. Tuangkan air soda 200 gram. 4. Aduk ringan dan beri garnish strawberry.',
                'bahan' => [['Strawberry Syrup', 35], ['Lemon Juice', 8], ['Simple Syrup', 15], ['Air Soda', 200]],
            ],
            'Blue Squash (R)' => [
                'cara' => '1. Masukkan blue syrup 25 gram, lemon juice 5 gram, dan simple syrup 10 gram. 2. Tambahkan es batu. 3. Tuangkan air soda 150 gram. 4. Aduk ringan dan beri garnish irisan lemon.',
                'bahan' => [['Blue Syrup', 25], ['Lemon Juice', 5], ['Simple Syrup', 10], ['Air Soda', 150]],
            ],
            'Blue Squash (L)' => [
                'cara' => '1. Masukkan blue syrup 35 gram, lemon juice 8 gram, dan simple syrup 15 gram ke gelas 22 oz. 2. Tambahkan es batu. 3. Tuangkan air soda 200 gram. 4. Aduk ringan dan beri garnish irisan lemon.',
                'bahan' => [['Blue Syrup', 35], ['Lemon Juice', 8], ['Simple Syrup', 15], ['Air Soda', 200]],
            ],
            'Lychee Squash (R)' => [
                'cara' => '1. Masukkan lychee syrup 25 gram, lemon juice 5 gram, dan simple syrup 10 gram. 2. Tambahkan es batu. 3. Tuangkan air soda 150 gram. 4. Aduk ringan dan beri garnish buah leci 15 gram (1 buah).',
                'bahan' => [['Lychee Syrup', 25], ['Lemon Juice', 5], ['Simple Syrup', 10], ['Air Soda', 150], ['Buah Leci', 15]],
            ],
            'Lychee Squash (L)' => [
                'cara' => '1. Masukkan lychee syrup 35 gram, lemon juice 8 gram, dan simple syrup 15 gram ke gelas 22 oz. 2. Tambahkan es batu. 3. Tuangkan air soda 200 gram. 4. Aduk ringan dan beri garnish buah leci 30 gram (2 buah).',
                'bahan' => [['Lychee Syrup', 35], ['Lemon Juice', 8], ['Simple Syrup', 15], ['Air Soda', 200], ['Buah Leci', 30]],
            ],

            // 5. SPECIAL SIZE
            'Mur Coffee 300ml' => [
                'cara' => '1. Larutkan creamer 10 gram dengan sedikit susu. 2. Campurkan gula aren 25 gram. 3. Tambahkan sisa fresh milk (180 gram) dan espresso 30 gram. 4. Aduk rata lalu masukkan ke botol 300 ml.',
                'bahan' => [['Espresso', 30], ['Gula Aren Cair', 25], ['Fresh Milk', 180], ['Creamer', 10]],
            ],
            'Mur Coffee 1000ml' => [
                'cara' => '1. Larutkan creamer 35 gram dengan sebagian susu. 2. Campurkan gula aren 85 gram. 3. Tambahkan sisa fresh milk (650 gram) dan espresso 120 gram. 4. Aduk homogen lalu tuangkan ke botol 1 liter.',
                'bahan' => [['Espresso', 120], ['Gula Aren Cair', 85], ['Fresh Milk', 650], ['Creamer', 35]],
            ],

            // 6. ADD ON
            'Extrashot Coffee' => [
                'cara' => 'Tambahkan 1 shot espresso (30 gram) sesuai standar ekstraksi mesin.',
                'bahan' => [['Espresso', 30]],
            ],
            'Freshmilk to Oatmilk' => [
                'cara' => 'Ganti seluruh takaran fresh milk pada resep minuman dengan oat milk berberat sama (150 gram), lalu aduk rata.',
                'bahan' => [['Oat Milk', 150]],
            ],

            // 7. FOOD (dikonversi ke gram)
            'Ramen Nori' => [
                'cara' => '1. Tumis bawang putih 10 gram sampai harum. 2. Tambahkan air 400 gram, kaldu ayam 5 gram, kecap asin 15 gram, minyak wijen 5 gram, dan saus tiram 5 gram. 3. Didihkan kuah. 4. Masak mi ramen 100 gram sampai matang. 5. Sajikan dengan telur 55 gram dan nori 3 gram.',
                'bahan' => [['Mi Ramen', 100], ['Air Mineral', 400], ['Kaldu Ayam', 5], ['Bawang Putih', 10], ['Kecap Asin', 15], ['Minyak Wijen', 5], ['Saus Tiram', 5], ['Nori', 3], ['Telur', 55]],
            ],
            'Nasi Ayam Bumbu Lengkuas' => [
                'cara' => '1. Haluskan bawang merah 32 gram, bawang putih 10 gram, ketumbar 2.5 gram, dan kunyit 5 gram. 2. Tumis bersama lengkuas 30 gram, daun salam 1 gram, dan serai 15 gram. 3. Ungkep ayam 120 gram hingga empuk. 4. Goreng kecokelatan dan sajikan dengan nasi putih 150 gram.',
                'bahan' => [['Nasi Putih', 150], ['Ayam', 120], ['Lengkuas Parut', 30], ['Bawang Putih', 10], ['Bawang Merah', 32], ['Ketumbar', 2.5], ['Kunyit', 5], ['Daun Salam', 1], ['Serai', 15]],
            ],
            'Nasi Ayam Rica - Rica' => [
                'cara' => '1. Goreng ayam 120 gram sampai matang. 2. Haluskan cabai merah 50 gram, cabai rawit 15 gram, bawang merah 40 gram, bawang putih 10 gram, tomat 30 gram, dan jahe 10 gram. 3. Tumis bumbu bersama serai 15 gram dan daun jeruk 2 gram. 4. Aduk ayam hingga meresap, sajikan dengan nasi putih 150 gram.',
                'bahan' => [['Nasi Putih', 150], ['Ayam', 120], ['Cabai Merah', 50], ['Cabai Rawit', 15], ['Bawang Merah', 40], ['Bawang Putih', 10], ['Tomat', 30], ['Jahe', 10], ['Serai', 15], ['Daun Jeruk', 2]],
            ],
            'Nasi Ayam Bacem' => [
                'cara' => '1. Haluskan bawang merah 32 gram, bawang putih 10 gram, dan ketumbar 2.5 gram. 2. Ungkep ayam 120 gram bersama bumbu, air kelapa 200 gram, gula merah 25 gram, kecap manis 30 gram, lengkuas 10 gram, dan daun salam 2 gram hingga menyusut. 3. Goreng sebentar dan sajikan dengan nasi putih 150 gram.',
                'bahan' => [['Nasi Putih', 150], ['Ayam', 120], ['Air Kelapa', 200], ['Gula Merah', 25], ['Kecap Manis', 30], ['Bawang Merah', 32], ['Bawang Putih', 10], ['Ketumbar', 2.5], ['Lengkuas Parut', 10], ['Daun Salam', 2]],
            ],
            'Nasi Cumi Sambal Ijo' => [
                'cara' => '1. Lumuri cumi 120 gram dengan jeruk nipis 20 gram selama 5 menit lalu bilas. 2. Rebus/tumis cabai hijau besar 80 gram, cabai rawit hijau 15 gram, bawang merah 40 gram, bawang putih 10 gram, dan tomat hijau 30 gram lalu ulek kasar. 3. Tumis sambal, masukkan cumi, masak singkat, sajikan dengan nasi putih 150 gram.',
                'bahan' => [['Nasi Putih', 150], ['Cumi Bersih', 120], ['Cabai Hijau Besar', 80], ['Cabai Rawit Hijau', 15], ['Bawang Merah', 40], ['Bawang Putih', 10], ['Tomat Hijau', 30], ['Jeruk Nipis', 20]],
            ],

            // 8. SNACKS (dikonversi ke gram)
            'Salad MUR' => [
                'cara' => '1. Cuci dan potong selada 40 gram, wortel 20 gram, timun 30 gram, tomat 30 gram, jagung manis 20 gram. 2. Campurkan mayonnaise 30 gram, susu kental manis 10 gram, dan lemon juice 5 gram. 3. Tata sayuran, tuang dressing, dan taburkan keju.',
                'bahan' => [['Selada', 40], ['Wortel', 20], ['Timun', 30], ['Tomat', 30], ['Jagung Manis', 20], ['Mayonnaise', 30], ['Susu Kental Manis', 10], ['Lemon Juice', 5]],
            ],
            'Kentang Goreng' => [
                'cara' => '1. Panaskan minyak. 2. Goreng kentang frozen 150 gram sampai keemasan. 3. Tiriskan lalu tambahkan garam dan bubuk seasoning 2.5 gram.',
                'bahan' => [['Kentang Frozen', 150], ['Bubuk Seasoning', 2.5]],
            ],
            'Pisang Kuantan' => [
                'cara' => '1. Campurkan tepung terigu 50 gram, tepung beras 25 gram, gula pasir 10 gram, garam, vanili, dan air 70 gram hingga kental. 2. Potong pisang kepok 160 gram (2 buah) dan celupkan ke adonan. 3. Goreng sampai renyah dan kecokelatan.',
                'bahan' => [['Pisang Kepok', 160], ['Tepung Terigu', 50], ['Tepung Beras', 25], ['Gula Pasir', 10], ['Air Mineral', 70]],
            ],
            'Nugget' => [
                'cara' => '1. Panaskan minyak. 2. Goreng nugget ayam frozen 100 gram (5 buah) hingga matang sempurna. 3. Tiriskan dan sajikan dengan saus sambal 20 gram dan mayonnaise 15 gram.',
                'bahan' => [['Nugget Ayam Frozen', 100], ['Saus Sambal', 20], ['Mayonnaise', 15]],
            ],
            'Sosis' => [
                'cara' => '1. Kerat permukaan sosis 105 gram (3 buah). 2. Goreng sampai matang merata. 3. Tiriskan dan sajikan bersama saus sambal 15 gram dan mayonnaise 15 gram.',
                'bahan' => [['Sosis', 105], ['Saus Sambal', 15], ['Mayonnaise', 15]],
            ],
            'Mix Platter' => [
                'cara' => '1. Goreng kentang 75 gram, nugget 60 gram (3 buah), sosis 70 gram (2 buah), dan onion ring 60 gram (3 buah) secara terpisah. 2. Tiriskan dan tata dalam satu piring. 3. Sajikan bersama saus sambal 20 gram dan mayonnaise 20 gram.',
                'bahan' => [['Kentang Frozen', 75], ['Nugget Ayam Frozen', 60], ['Sosis', 70], ['Onion Ring', 60], ['Saus Sambal', 20], ['Mayonnaise', 20]],
            ],
        ];

        foreach ($recipes as $menuName => $spec) {
            $menu = Menu::where('nama_menu', $menuName)->first();
            if (!$menu) {
                continue;
            }

            $menu->update(['cara_membuat' => $spec['cara']]);

            $menu->reseps()->delete();
            foreach ($spec['bahan'] as [$bahanName, $qty]) {
                if (!isset($bahanMap[$bahanName])) {
                    continue;
                }
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahanMap[$bahanName],
                    'jumlah_dibutuhkan' => $qty,
                ]);
            }

            // Otomatis potong 1 pcs Cup Kecil (R) atau Cup Besar (L) untuk semua sajian minuman ukuran R / L
            if ($menu->ukuran === 'R' && isset($bahanMap['Cup Kecil (R)'])) {
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahanMap['Cup Kecil (R)'],
                    'jumlah_dibutuhkan' => 1,
                ]);
            } elseif ($menu->ukuran === 'L' && isset($bahanMap['Cup Besar (L)'])) {
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahanMap['Cup Besar (L)'],
                    'jumlah_dibutuhkan' => 1,
                ]);
            }
        }
    }
}
