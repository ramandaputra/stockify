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
        // Semua bahan baku memakai satuan GRAM, kecuali Cup Hot & Cup Iced memakai PCS (1 pcs per sajian)
        $bahanList = [
            // Kemasan Cup (PCS)
            ['Cup Hot', 'pcs', 400],
            ['Cup Iced', 'pcs', 600],

            // Kopi & Susu (GRAM)
            ['Biji Kopi Arabika (Filter)', 'gram', 3000],
            ['Espresso', 'gram', 6000],
            ['Coldbrew Concentrate', 'gram', 4000],
            ['Fresh Milk', 'gram', 25000],
            ['Oatside Milk', 'gram', 8000],
            ['Susu Kental Manis', 'gram', 4000],
            ['Creamer', 'gram', 3000],
            ['Cream Cheese Foam', 'gram', 2500],
            ['Whipped Cream', 'gram', 2500],
            ['Air Mineral', 'gram', 40000],
            ['Air Soda', 'gram', 15000],

            // Syrup, Powder & Teh (GRAM)
            ['Gula Aren Cair', 'gram', 5000],
            ['Simple Syrup', 'gram', 5000],
            ['Vanilla Syrup', 'gram', 3000],
            ['Almond Syrup', 'gram', 2500],
            ['Hazelnut Syrup', 'gram', 2500],
            ['Caramel Sauce', 'gram', 3000],
            ['Strawberry Syrup', 'gram', 3000],
            ['Berry Syrup', 'gram', 3000],
            ['Peach Syrup', 'gram', 2500],
            ['Mango Syrup', 'gram', 2500],
            ['Lemon Syrup', 'gram', 2500],
            ['Lemon Juice', 'gram', 2500],
            ['Lychee Syrup', 'gram', 2500],
            ['Buah Leci', 'gram', 2000],
            ['Orange Juice', 'gram', 3000],
            ['Bubuk Cokelat', 'gram', 4000],
            ['Red Velvet Powder', 'gram', 3000],
            ['Taro Powder', 'gram', 3000],
            ['Matcha Powder', 'gram', 3000],
            ['Biskuit Crumble', 'gram', 2000],
            ['Teh Seduh', 'gram', 12000],

            // Main Course (GRAM)
            ['Nasi Putih', 'gram', 15000],
            ['Nasi Kebuli', 'gram', 10000],
            ['Daging Sapi Slice', 'gram', 6000],
            ['Daging Sapi Kebuli', 'gram', 5000],
            ['Beef Patty', 'gram', 4500],
            ['Roti Burger', 'gram', 3000],
            ['Ayam Fillet', 'gram', 10000],
            ['Ayam Kebuli', 'gram', 5000],
            ['Telur', 'gram', 5000],
            ['Tepung Crispy', 'gram', 5000],
            ['Tepung Panir', 'gram', 3000],
            ['Sambal Matah', 'gram', 3000],
            ['Saus Salted Egg', 'gram', 3000],
            ['Saus Teriyaki', 'gram', 3500],
            ['Saus Black Pepper', 'gram', 3500],
            ['Saus Kari Jepang', 'gram', 3500],
            ['Saus Asam Manis', 'gram', 3000],
            ['Mi Telur', 'gram', 5000],
            ['Chili Oil', 'gram', 2500],
            ['Kecap Asin & Wijen', 'gram', 2000],
            ['Wortel & Kentang', 'gram', 4000],
            ['Keju Slice', 'gram', 2000],

            // Snacks & Desserts (GRAM)
            ['Kentang Frozen', 'gram', 10000],
            ['Potato Wedges Frozen', 'gram', 6000],
            ['Chicken Wings Frozen', 'gram', 6000],
            ['Nugget Ayam Frozen', 'gram', 6000],
            ['Sosis', 'gram', 4000],
            ['Dimsum Frozen', 'gram', 5000],
            ['Pangsit Goreng Frozen', 'gram', 5000],
            ['Saus Sambal', 'gram', 4000],
            ['Mayonnaise', 'gram', 4000],
            ['Saus Keju', 'gram', 3000],
            ['Custard Brulee', 'gram', 4000],
            ['Gula Pasir', 'gram', 3000],
            ['Roti Tawar Tebal', 'gram', 4000],
            ['Mentega', 'gram', 2500],
            ['Selai Cokelat & Srikaya', 'gram', 2500],
            ['Keju Parut', 'gram', 3000],
        ];

        $bahanMap = [];
        foreach ($bahanList as [$nama, $satuan, $stokAwal]) {
            $bahan = BahanBaku::firstOrCreate(
                ['nama_bahan' => $nama],
                ['satuan' => $satuan, 'stok_sekarang' => $stokAwal]
            );
            $bahanMap[$nama] = $bahan->id;
        }

        // Format: 'Nama Menu' => ['cara' => '...', 'items' => [['Bahan', gram/pcs], ...]]
        $recipes = [
            // 1. FILTER
            'Hand Brew (Hot)' => [
                'cara' => '1. Giling 15 gram biji kopi Arabika medium-fine. 2. Seduh manual (V60) dengan 225 gram air panas 92C secara bertahap. 3. Sajikan di Cup Hot.',
                'items' => [['Biji Kopi Arabika (Filter)', 15], ['Air Mineral', 225], ['Cup Hot', 1]],
            ],
            'Hand Brew (Iced)' => [
                'cara' => '1. Giling 18 gram biji kopi Arabika. 2. Seduh metode Japanese Iced Coffee di atas es batu dengan 150 gram air panas. 3. Sajikan di Cup Iced.',
                'items' => [['Biji Kopi Arabika (Filter)', 18], ['Air Mineral', 150], ['Cup Iced', 1]],
            ],
            'Coldbrew (Iced)' => [
                'cara' => '1. Tuang 120 gram konsentrat coldbrew ke Cup Iced berisi es batu. 2. Tambahkan 80 gram air dingin, aduk perlahan.',
                'items' => [['Coldbrew Concentrate', 120], ['Air Mineral', 80], ['Cup Iced', 1]],
            ],

            // 2. CLASSIC
            'Black (Hot)' => [
                'cara' => '1. Ekstrak 30 gram espresso Arabika. 2. Tambahkan 150 gram air panas, sajikan di Cup Hot.',
                'items' => [['Espresso', 30], ['Air Mineral', 150], ['Cup Hot', 1]],
            ],
            'Black (Iced)' => [
                'cara' => '1. Isi Cup Iced dengan es batu dan 150 gram air dingin. 2. Tuang 30 gram espresso di atasnya.',
                'items' => [['Espresso', 30], ['Air Mineral', 150], ['Cup Iced', 1]],
            ],
            'White (Hot)' => [
                'cara' => '1. Ekstrak 30 gram espresso ke Cup Hot. 2. Steam 150 gram fresh milk hingga 60C lalu tuang membentuk latte art.',
                'items' => [['Espresso', 30], ['Fresh Milk', 150], ['Cup Hot', 1]],
            ],
            'White (Iced)' => [
                'cara' => '1. Isi Cup Iced dengan es batu. 2. Tuang 150 gram fresh milk lalu tambahkan 30 gram espresso di atasnya.',
                'items' => [['Espresso', 30], ['Fresh Milk', 150], ['Cup Iced', 1]],
            ],
            'Mocha (Hot)' => [
                'cara' => '1. Larutkan 20 gram bubuk cokelat dengan 30 gram espresso. 2. Tuang 140 gram steamed fresh milk ke Cup Hot.',
                'items' => [['Espresso', 30], ['Bubuk Cokelat', 20], ['Fresh Milk', 140], ['Cup Hot', 1]],
            ],
            'Mocha (Iced)' => [
                'cara' => '1. Campur 20 gram bubuk cokelat dengan 30 gram espresso hingga larut. 2. Tuang 140 gram fresh milk dan es batu ke Cup Iced.',
                'items' => [['Espresso', 30], ['Bubuk Cokelat', 20], ['Fresh Milk', 140], ['Cup Iced', 1]],
            ],
            'Espresso (Hot)' => [
                'cara' => '1. Ekstrak double shot espresso 36 gram dari biji kopi Arabika pilihan. 2. Sajikan segera di Cup Hot.',
                'items' => [['Espresso', 36], ['Cup Hot', 1]],
            ],
            'Additional Milk : Oatside Milk' => [
                'cara' => 'Ganti susu fresh milk pada minuman pesanan dengan 150 gram Oatside Milk.',
                'items' => [['Oatside Milk', 150]],
            ],

            // 3. COFFEE MILK
            'Mr. Brown (Iced)' => [
                'cara' => '1. Masukkan 25 gram gula aren cair dan 10 gram creamer. 2. Tambahkan es batu, 130 gram fresh milk, dan 30 gram espresso.',
                'items' => [['Espresso', 30], ['Gula Aren Cair', 25], ['Creamer', 10], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],
            'Creamy Lush (Iced)' => [
                'cara' => '1. Campur 20 gram susu kental manis, 10 gram vanilla syrup, dan 130 gram fresh milk. 2. Tambahkan es batu dan 30 gram espresso.',
                'items' => [['Espresso', 30], ['Susu Kental Manis', 20], ['Vanilla Syrup', 10], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],
            'Mt. Alpen (Iced)' => [
                'cara' => '1. Campur 20 gram caramel sauce, 10 gram creamer, dan 130 gram fresh milk. 2. Tambahkan es batu dan 30 gram espresso.',
                'items' => [['Espresso', 30], ['Caramel Sauce', 20], ['Creamer', 10], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],
            'Lovely Almond (Iced)' => [
                'cara' => '1. Masukkan 20 gram almond syrup dan 130 gram fresh milk ke Cup Iced berisi es batu. 2. Tuang 30 gram espresso.',
                'items' => [['Espresso', 30], ['Almond Syrup', 20], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],
            'Love Haze Love (Iced)' => [
                'cara' => '1. Masukkan 20 gram hazelnut syrup dan 130 gram fresh milk ke Cup Iced berisi es batu. 2. Tuang 30 gram espresso.',
                'items' => [['Espresso', 30], ['Hazelnut Syrup', 20], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],
            'Cream Cheese Coffee (Iced)' => [
                'cara' => '1. Campur 15 gram gula aren, 120 gram fresh milk, es batu, dan 30 gram espresso. 2. Beri topping 30 gram cream cheese foam.',
                'items' => [['Espresso', 30], ['Gula Aren Cair', 15], ['Fresh Milk', 120], ['Cream Cheese Foam', 30], ['Cup Iced', 1]],
            ],
            'Caramel Macchiato (Iced)' => [
                'cara' => '1. Tuang 15 gram vanilla syrup, es batu, dan 130 gram fresh milk. 2. Tuang 30 gram espresso lalu drizzle 15 gram caramel sauce.',
                'items' => [['Espresso', 30], ['Vanilla Syrup', 15], ['Fresh Milk', 130], ['Caramel Sauce', 15], ['Cup Iced', 1]],
            ],

            // 4. NON COFFEE
            'Red Velvet (Hot)' => [
                'cara' => '1. Larutkan 25 gram red velvet powder dengan sedikit air hangat. 2. Tuang 150 gram steamed fresh milk ke Cup Hot.',
                'items' => [['Red Velvet Powder', 25], ['Fresh Milk', 150], ['Cup Hot', 1]],
            ],
            'Red Velvet (Iced)' => [
                'cara' => '1. Larutkan 25 gram red velvet powder dengan 30 gram air hangat. 2. Tuang ke Cup Iced berisi es batu dan 150 gram fresh milk.',
                'items' => [['Red Velvet Powder', 25], ['Fresh Milk', 150], ['Cup Iced', 1]],
            ],
            'Red Velvet (Blend)' => [
                'cara' => '1. Blender 30 gram red velvet powder, 140 gram fresh milk, 15 gram simple syrup, dan es batu hingga halus. 2. Sajikan dengan 20 gram whipped cream.',
                'items' => [['Red Velvet Powder', 30], ['Fresh Milk', 140], ['Simple Syrup', 15], ['Whipped Cream', 20], ['Cup Iced', 1]],
            ],
            'Taro (Hot)' => [
                'cara' => '1. Larutkan 25 gram taro powder dengan sedikit air hangat. 2. Tuang 150 gram steamed fresh milk ke Cup Hot.',
                'items' => [['Taro Powder', 25], ['Fresh Milk', 150], ['Cup Hot', 1]],
            ],
            'Taro (Iced)' => [
                'cara' => '1. Larutkan 25 gram taro powder dengan 30 gram air hangat. 2. Tuang ke Cup Iced berisi es batu dan 150 gram fresh milk.',
                'items' => [['Taro Powder', 25], ['Fresh Milk', 150], ['Cup Iced', 1]],
            ],
            'Taro (Blend)' => [
                'cara' => '1. Blender 30 gram taro powder, 140 gram fresh milk, 15 gram simple syrup, dan es batu hingga halus. 2. Beri topping 20 gram whipped cream.',
                'items' => [['Taro Powder', 30], ['Fresh Milk', 140], ['Simple Syrup', 15], ['Whipped Cream', 20], ['Cup Iced', 1]],
            ],

            // 5. CHOCO VARIATIONS
            'Choco (Hot)' => [
                'cara' => '1. Larutkan 25 gram bubuk cokelat dengan air hangat. 2. Tuang 150 gram steamed fresh milk ke Cup Hot.',
                'items' => [['Bubuk Cokelat', 25], ['Fresh Milk', 150], ['Cup Hot', 1]],
            ],
            'Choco (Iced)' => [
                'cara' => '1. Larutkan 25 gram bubuk cokelat dengan 30 gram air hangat. 2. Tuang ke Cup Iced berisi es batu dan 150 gram fresh milk.',
                'items' => [['Bubuk Cokelat', 25], ['Fresh Milk', 150], ['Cup Iced', 1]],
            ],
            'Choco (Blend)' => [
                'cara' => '1. Blender 30 gram bubuk cokelat, 140 gram fresh milk, 15 gram simple syrup, dan es batu. 2. Beri topping 20 gram whipped cream.',
                'items' => [['Bubuk Cokelat', 30], ['Fresh Milk', 140], ['Simple Syrup', 15], ['Whipped Cream', 20], ['Cup Iced', 1]],
            ],
            'Black Pink (Iced)' => [
                'cara' => '1. Tuang 25 gram strawberry syrup dan es batu ke Cup Iced. 2. Tambahkan 130 gram fresh milk lalu tuang larutan 20 gram bubuk cokelat di atasnya.',
                'items' => [['Bubuk Cokelat', 20], ['Strawberry Syrup', 25], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],
            'Kranky (Iced)' => [
                'cara' => '1. Larutkan 25 gram bubuk cokelat dan 15 gram hazelnut syrup. 2. Tuang ke Cup Iced bersama 140 gram fresh milk dan taburi 20 gram biskuit crumble.',
                'items' => [['Bubuk Cokelat', 25], ['Hazelnut Syrup', 15], ['Fresh Milk', 140], ['Biskuit Crumble', 20], ['Cup Iced', 1]],
            ],
            'Secret Love (Iced)' => [
                'cara' => '1. Larutkan 25 gram bubuk cokelat dengan 15 gram berry syrup. 2. Tuang 130 gram fresh milk, es batu, dan topping 25 gram cream cheese foam.',
                'items' => [['Bubuk Cokelat', 25], ['Berry Syrup', 15], ['Fresh Milk', 130], ['Cream Cheese Foam', 25], ['Cup Iced', 1]],
            ],

            // 6. MATCHA VARIATIONS
            'Matcha (Hot)' => [
                'cara' => '1. Kocok 20 gram matcha powder dengan 30 gram air hangat hingga halus. 2. Tuang 150 gram steamed fresh milk ke Cup Hot.',
                'items' => [['Matcha Powder', 20], ['Fresh Milk', 150], ['Cup Hot', 1]],
            ],
            'Matcha (Iced)' => [
                'cara' => '1. Larutkan 20 gram matcha powder dengan 30 gram air hangat. 2. Tuang ke Cup Iced berisi es batu dan 150 gram fresh milk.',
                'items' => [['Matcha Powder', 20], ['Fresh Milk', 150], ['Cup Iced', 1]],
            ],
            'Matcha (Blend)' => [
                'cara' => '1. Blender 25 gram matcha powder, 140 gram fresh milk, 15 gram simple syrup, dan es batu. 2. Beri topping 20 gram whipped cream.',
                'items' => [['Matcha Powder', 25], ['Fresh Milk', 140], ['Simple Syrup', 15], ['Whipped Cream', 20], ['Cup Iced', 1]],
            ],
            'Matcha Summer (Iced)' => [
                'cara' => '1. Tuang 25 gram mango syrup dan 120 gram air mineral ke Cup Iced berisi es batu. 2. Tuang larutan 15 gram matcha powder di atasnya.',
                'items' => [['Matcha Powder', 15], ['Mango Syrup', 25], ['Air Mineral', 120], ['Cup Iced', 1]],
            ],
            'Matcha Bloom (Iced)' => [
                'cara' => '1. Tuang 25 gram strawberry syrup dan 130 gram fresh milk ke Cup Iced berisi es batu. 2. Tuang larutan 18 gram matcha powder berlapis di atasnya.',
                'items' => [['Matcha Powder', 18], ['Strawberry Syrup', 25], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],
            'Matcha Espresso (Iced)' => [
                'cara' => '1. Larutkan 18 gram matcha powder dengan 130 gram fresh milk dan es batu di Cup Iced. 2. Tuang 30 gram espresso di lapisan atas.',
                'items' => [['Matcha Powder', 18], ['Espresso', 30], ['Fresh Milk', 130], ['Cup Iced', 1]],
            ],

            // 7. REFRESHMENT DRINKS
            'Lemon Tea (Hot)' => [
                'cara' => '1. Seduh 150 gram teh panas. 2. Campur 20 gram lemon syrup dan 10 gram simple syrup, sajikan di Cup Hot.',
                'items' => [['Teh Seduh', 150], ['Lemon Syrup', 20], ['Simple Syrup', 10], ['Cup Hot', 1]],
            ],
            'Lemon Tea (Iced)' => [
                'cara' => '1. Tuang 140 gram teh seduh dingin, 20 gram lemon syrup, dan 15 gram simple syrup ke Cup Iced berisi es batu.',
                'items' => [['Teh Seduh', 140], ['Lemon Syrup', 20], ['Simple Syrup', 15], ['Cup Iced', 1]],
            ],
            'Lychee Tea (Iced)' => [
                'cara' => '1. Tuang 140 gram teh seduh dingin dan 25 gram lychee syrup ke Cup Iced berisi es batu. 2. Tambahkan 20 gram buah leci.',
                'items' => [['Teh Seduh', 140], ['Lychee Syrup', 25], ['Buah Leci', 20], ['Cup Iced', 1]],
            ],
            'Happy Berry (Iced)' => [
                'cara' => '1. Masukkan 25 gram berry syrup, 10 gram lemon juice, dan es batu. 2. Tuang 150 gram air soda perlahan, aduk ringan.',
                'items' => [['Berry Syrup', 25], ['Lemon Juice', 10], ['Air Soda', 150], ['Cup Iced', 1]],
            ],
            'Peach Mango Soda (Iced)' => [
                'cara' => '1. Masukkan 15 gram peach syrup, 15 gram mango syrup, 5 gram lemon juice, dan es batu. 2. Tuang 150 gram air soda perlahan.',
                'items' => [['Peach Syrup', 15], ['Mango Syrup', 15], ['Lemon Juice', 5], ['Air Soda', 150], ['Cup Iced', 1]],
            ],
            'Americano On Fire (Iced)' => [
                'cara' => '1. Tuang 80 gram orange juice dan 80 gram air soda ke Cup Iced berisi es batu. 2. Tuang 30 gram espresso di lapisan atas.',
                'items' => [['Espresso', 30], ['Orange Juice', 80], ['Air Soda', 80], ['Cup Iced', 1]],
            ],
            'Summer Boost (Iced)' => [
                'cara' => '1. Campur 80 gram orange juice, 15 gram peach syrup, 5 gram lemon juice, dan es batu. 2. Tuang 90 gram air soda.',
                'items' => [['Orange Juice', 80], ['Peach Syrup', 15], ['Lemon Juice', 5], ['Air Soda', 90], ['Cup Iced', 1]],
            ],
            'Bitter Love (Iced)' => [
                'cara' => '1. Tuang 20 gram berry syrup, 10 gram lemon juice, dan 120 gram air soda ke Cup Iced berisi es batu. 2. Tuang 30 gram espresso di atasnya.',
                'items' => [['Espresso', 30], ['Berry Syrup', 20], ['Lemon Juice', 10], ['Air Soda', 120], ['Cup Iced', 1]],
            ],

            // 8. MAIN COURSE
            'Nasi Kebuli Daging' => [
                'cara' => '1. Panaskan 180 gram nasi kebuli rempah. 2. Sajikan bersama 120 gram daging sapi kebuli empuk dan acar/sambal.',
                'items' => [['Nasi Kebuli', 180], ['Daging Sapi Kebuli', 120]],
            ],
            'Nasi Kebuli Ayam' => [
                'cara' => '1. Panaskan 180 gram nasi kebuli rempah. 2. Sajikan bersama 130 gram ayam kebuli bumbu kapulaga dan kayu manis.',
                'items' => [['Nasi Kebuli', 180], ['Ayam Kebuli', 130]],
            ],
            'Chicken Sambal Matah' => [
                'cara' => '1. Balur 120 gram ayam fillet dengan 30 gram tepung crispy lalu goreng renyah. 2. Sajikan di atas 160 gram nasi putih dengan 50 gram telur dan 40 gram sambal matah.',
                'items' => [['Nasi Putih', 160], ['Ayam Fillet', 120], ['Tepung Crispy', 30], ['Telur', 50], ['Sambal Matah', 40]],
            ],
            'Chicken Salted Egg' => [
                'cara' => '1. Goreng crispy 120 gram ayam fillet dengan 30 gram tepung crispy. 2. Siram 45 gram saus salted egg creamy, sajikan bersama 160 gram nasi putih dan 50 gram telur.',
                'items' => [['Nasi Putih', 160], ['Ayam Fillet', 120], ['Tepung Crispy', 30], ['Telur', 50], ['Saus Salted Egg', 45]],
            ],
            'Chicken Teriyaki' => [
                'cara' => '1. Goreng 120 gram ayam fillet crispy, tumis sebentar dengan 40 gram saus teriyaki. 2. Sajikan dengan 160 gram nasi putih dan 50 gram telur.',
                'items' => [['Nasi Putih', 160], ['Ayam Fillet', 120], ['Tepung Crispy', 25], ['Telur', 50], ['Saus Teriyaki', 40]],
            ],
            'Beef Teriyaki' => [
                'cara' => '1. Tumis 120 gram daging sapi slice dengan 45 gram saus teriyaki hingga meresap. 2. Sajikan bersama 160 gram nasi putih dan 50 gram telur.',
                'items' => [['Nasi Putih', 160], ['Daging Sapi Slice', 120], ['Telur', 50], ['Saus Teriyaki', 45]],
            ],
            'Chicken Black Pepper' => [
                'cara' => '1. Tumis 120 gram ayam fillet dengan 45 gram saus black pepper hingga harum. 2. Sajikan hangat bersama 160 gram nasi putih.',
                'items' => [['Nasi Putih', 160], ['Ayam Fillet', 120], ['Saus Black Pepper', 45]],
            ],
            'Beef Black Pepper' => [
                'cara' => '1. Tumis 120 gram daging sapi slice dengan 45 gram saus black pepper hingga matang. 2. Sajikan hangat bersama 160 gram nasi putih.',
                'items' => [['Nasi Putih', 160], ['Daging Sapi Slice', 120], ['Saus Black Pepper', 45]],
            ],
            'Chicken Katsu' => [
                'cara' => '1. Balur 120 gram ayam fillet dengan 30 gram tepung panir lalu goreng keemasan. 2. Sajikan dengan 160 gram nasi putih, 100 gram saus kari Jepang, 50 gram wortel & kentang, dan 50 gram scrambled egg.',
                'items' => [['Nasi Putih', 160], ['Ayam Fillet', 120], ['Tepung Panir', 30], ['Saus Kari Jepang', 100], ['Wortel & Kentang', 50], ['Telur', 50]],
            ],
            'Sweet and Sour Chicken' => [
                'cara' => '1. Goreng crispy 120 gram ayam fillet dengan 25 gram tepung crispy. 2. Aduk cepat bersama 45 gram saus asam manis, sajikan dengan 160 gram nasi putih.',
                'items' => [['Nasi Putih', 160], ['Ayam Fillet', 120], ['Tepung Crispy', 25], ['Saus Asam Manis', 45]],
            ],
            'Chili Oil Noodles' => [
                'cara' => '1. Rebus 120 gram mi telur hingga kenyal. 2. Aduk rata dengan 25 gram chili oil homemade dan 15 gram kecap asin & wijen.',
                'items' => [['Mi Telur', 120], ['Chili Oil', 25], ['Kecap Asin & Wijen', 15]],
            ],
            'Beef Burger' => [
                'cara' => '1. Panggang 120 gram beef patty, 80 gram roti burger, dan 50 gram telur mata sapi. 2. Susun bersama 20 gram keju slice dan 30 gram saus black pepper, sajikan dengan 80 gram kentang goreng.',
                'items' => [['Beef Patty', 120], ['Roti Burger', 80], ['Telur', 50], ['Keju Slice', 20], ['Saus Black Pepper', 30], ['Kentang Frozen', 80]],
            ],

            // 9. SNACKS
            'Premium Mix Platters' => [
                'cara' => '1. Goreng 100 gram kentang, 100 gram chicken wings, 60 gram nugget, dan 60 gram sosis hingga matang keemasan. 2. Sajikan dengan 25 gram saus sambal dan 25 gram mayonnaise.',
                'items' => [['Kentang Frozen', 100], ['Chicken Wings Frozen', 100], ['Nugget Ayam Frozen', 60], ['Sosis', 60], ['Saus Sambal', 25], ['Mayonnaise', 25]],
            ],
            'Chicken Wings' => [
                'cara' => '1. Goreng 180 gram chicken wings hingga matang renyah. 2. Sajikan hangat dengan 25 gram saus sambal.',
                'items' => [['Chicken Wings Frozen', 180], ['Saus Sambal', 25]],
            ],
            'French Fries' => [
                'cara' => '1. Goreng 150 gram kentang frozen hingga keemasan. 2. Tiriskan dan sajikan bersama 20 gram saus sambal dan 15 gram mayonnaise.',
                'items' => [['Kentang Frozen', 150], ['Saus Sambal', 20], ['Mayonnaise', 15]],
            ],
            'Mix Platter' => [
                'cara' => '1. Goreng 80 gram kentang, 60 gram nugget, dan 50 gram sosis hingga matang. 2. Tata di piring saji bersama 20 gram saus sambal dan 20 gram mayonnaise.',
                'items' => [['Kentang Frozen', 80], ['Nugget Ayam Frozen', 60], ['Sosis', 50], ['Saus Sambal', 20], ['Mayonnaise', 20]],
            ],
            'Potato Wedges' => [
                'cara' => '1. Goreng 160 gram potato wedges frozen hingga renyah di luar. 2. Sajikan hangat dengan 25 gram saus keju.',
                'items' => [['Potato Wedges Frozen', 160], ['Saus Keju', 25]],
            ],
            'Chicken Nugget' => [
                'cara' => '1. Goreng 120 gram nugget ayam frozen hingga keemasan. 2. Sajikan dengan 20 gram saus sambal dan 15 gram mayonnaise.',
                'items' => [['Nugget Ayam Frozen', 120], ['Saus Sambal', 20], ['Mayonnaise', 15]],
            ],
            'Dimsum' => [
                'cara' => '1. Kukus 120 gram dimsum selama 10 menit hingga panas merata. 2. Sajikan bersama 20 gram chili oil.',
                'items' => [['Dimsum Frozen', 120], ['Chili Oil', 20]],
            ],
            'Fried Dumplings' => [
                'cara' => '1. Goreng 100 gram pangsit hingga renyah keemasan. 2. Sajikan hangat dengan 20 gram saus sambal.',
                'items' => [['Pangsit Goreng Frozen', 100], ['Saus Sambal', 20]],
            ],

            // 10. DESSERTS
            'Creamy Brulee' => [
                'cara' => '1. Siapkan 120 gram custard brulee dingin. 2. Taburi 15 gram gula pasir di permukaan lalu torch hingga menjadi karamel renyah.',
                'items' => [['Custard Brulee', 120], ['Gula Pasir', 15]],
            ],
            'Cheezy Bites' => [
                'cara' => '1. Goreng 120 gram kentang / bite keju hingga renyah. 2. Siram 35 gram saus keju dan taburi 15 gram keju parut.',
                'items' => [['Potato Wedges Frozen', 120], ['Saus Keju', 35], ['Keju Parut', 15]],
            ],
            'Classic Toast (Choco, Cheese, Srikaya)' => [
                'cara' => '1. Oles 90 gram roti tawar tebal dengan 15 gram mentega lalu panggang hingga kecokelatan. 2. Beri topping 25 gram selai cokelat/srikaya dan 20 gram keju parut.',
                'items' => [['Roti Tawar Tebal', 90], ['Mentega', 15], ['Selai Cokelat & Srikaya', 25], ['Keju Parut', 20]],
            ],
        ];

        foreach ($recipes as $menuName => $cfg) {
            $menu = Menu::where('nama_menu', $menuName)->first();
            if (!$menu) {
                continue;
            }

            $menu->update(['cara_membuat' => $cfg['cara']]);
            $menu->reseps()->delete();

            foreach ($cfg['items'] as [$bahanNama, $jumlah]) {
                if (!isset($bahanMap[$bahanNama])) {
                    continue;
                }
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahanMap[$bahanNama],
                    'jumlah_dibutuhkan' => $jumlah,
                ]);
            }
        }
    }
}
