<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $u = fn (string $id): string => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=480&h=320&q=80";

        // Format: [nama_menu, kategori, ukuran/varian, harga_jual, is_recommended, gambar_unik]
        // Seluruh 67 menu memiliki foto unik (tanpa duplikasi) yang disesuaikan dengan nama menu.
        $menus = [
            // 1. FILTER (3)
            ['Hand Brew (Hot)', 'Filter', 'Hot', 30000, false, $u('1495474472287-4d71bcdd2085')],
            ['Hand Brew (Iced)', 'Filter', 'Iced', 32000, false, $u('1517701604599-bb29b565090c')],
            ['Coldbrew (Iced)', 'Filter', 'Iced', 30000, false, $u('1517701550927-30cf4ba1dba5')],

            // 2. CLASSIC (8)
            ['Black (Hot)', 'Classic', 'Hot', 22000, false, $u('1514432324607-a09d9b4aefdd')],
            ['Black (Iced)', 'Classic', 'Iced', 22000, false, $u('1551030173-122aabc4489c')],
            ['White (Hot)', 'Classic', 'Hot', 26000, false, $u('1541167760496-1628856ab772')],
            ['White (Iced)', 'Classic', 'Iced', 26000, false, $u('1461023058943-07fcbe16d735')],
            ['Mocha (Hot)', 'Classic', 'Hot', 28000, false, $u('1572442388796-11668a67e53d')],
            ['Mocha (Iced)', 'Classic', 'Iced', 28000, false, $u('1578314675249-a6910f80cc4e')],
            ['Espresso (Hot)', 'Classic', 'Hot', 18000, false, $u('1510591509098-f4fdc6d0ff04')],
            ['Additional Milk : Oatside Milk', 'Classic', null, 5000, false, $u('1563636619-e9143da7973b')],

            // 3. COFFEE MILK (7) - semua foto jelas gelas dingin berisi es batu
            ['Mr. Brown (Iced)', 'Coffee Milk', 'Iced', 25000, false, 'https://www.thecocktaildb.com/images/media/drink/rqpypv1441245650.jpg'],
            ['Creamy Lush (Iced)', 'Coffee Milk', 'Iced', 25000, false, 'https://www.thecocktaildb.com/images/media/drink/ytprxy1454513855.jpg'],
            ['Mt. Alpen (Iced)', 'Coffee Milk', 'Iced', 28000, false, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/d2/Maple_Cream_Cold_Brew_-_Trading_Post_Coffee_Roasters_2026-07-16.jpg/500px-Maple_Cream_Cold_Brew_-_Trading_Post_Coffee_Roasters_2026-07-16.jpg'],
            ['Lovely Almond (Iced)', 'Coffee Milk', 'Iced', 28000, false, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/be/Ice_Coffee_meets_Soy_Milk.jpg/500px-Ice_Coffee_meets_Soy_Milk.jpg'],
            ['Love Haze Love (Iced)', 'Coffee Milk', 'Iced', 28000, false, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/31/Iced_Ipoh_White_Coffee.jpg/500px-Iced_Ipoh_White_Coffee.jpg'],
            ['Cream Cheese Coffee (Iced)', 'Coffee Milk', 'Iced', 30000, false, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/5b/Cold_brew_with_whipped_cream.jpg/500px-Cold_brew_with_whipped_cream.jpg'],
            ['Caramel Macchiato (Iced)', 'Coffee Milk', 'Iced', 30000, false, $u('1485808191679-5f86510681a2')],

            // 4. NON COFFEE (6)
            ['Red Velvet (Hot)', 'Non Coffee', 'Hot', 25000, false, $u('1577805947697-89e18249d767')],
            ['Red Velvet (Iced)', 'Non Coffee', 'Iced', 25000, false, 'https://www.thecocktaildb.com/images/media/drink/qyqtpv1468876144.jpg'],
            ['Red Velvet (Blend)', 'Non Coffee', 'Blend', 30000, false, $u('1553530666-ba11a7da3888')],
            ['Taro (Hot)', 'Non Coffee', 'Hot', 25000, false, $u('1558857563-b371033873b8')],
            ['Taro (Iced)', 'Non Coffee', 'Iced', 25000, false, 'https://www.thecocktaildb.com/images/media/drink/54z5h71487603583.jpg'],
            ['Taro (Blend)', 'Non Coffee', 'Blend', 30000, false, $u('1568901839119-631418a3910d')],

            // 5. CHOCO VARIATIONS (6)
            ['Choco (Hot)', 'Choco Variations', 'Hot', 25000, false, $u('1542990253-0d0f5be5f0ed')],
            ['Choco (Iced)', 'Choco Variations', 'Iced', 25000, false, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/50/Iced_chocolate_with_cream.jpg/500px-Iced_chocolate_with_cream.jpg'],
            ['Choco (Blend)', 'Choco Variations', 'Blend', 30000, false, $u('1572490122747-3968b75cc699')],
            ['Black Pink (Iced)', 'Choco Variations', 'Iced', 30000, false, 'https://www.thecocktaildb.com/images/media/drink/vtwyyx1441246448.jpg'],
            ['Kranky (Iced)', 'Choco Variations', 'Iced', 30000, true, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0d/Iced_Mont_Blanc_%26_Terry%27s_Iced_Chocolate_-_T_%40_The_Dials_2026-07-08.jpg/500px-Iced_Mont_Blanc_%26_Terry%27s_Iced_Chocolate_-_T_%40_The_Dials_2026-07-08.jpg'],
            ['Secret Love (Iced)', 'Choco Variations', 'Iced', 32000, true, 'https://www.thecocktaildb.com/images/media/drink/sxtxrp1454514223.jpg'],

            // 6. MATCHA VARIATIONS (6)
            ['Matcha (Hot)', 'Matcha Variations', 'Hot', 25000, false, $u('1515823064-d6e0c04616a7')],
            ['Matcha (Iced)', 'Matcha Variations', 'Iced', 25000, false, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/54/Iced_Matcha_Tea_%28small%29_-_GAIL%27s_Bakery_2026-05-23.jpg/500px-Iced_Matcha_Tea_%28small%29_-_GAIL%27s_Bakery_2026-05-23.jpg'],
            ['Matcha (Blend)', 'Matcha Variations', 'Blend', 30000, false, $u('1582793988951-9aed5509eb97')],
            ['Matcha Summer (Iced)', 'Matcha Variations', 'Iced', 28000, false, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/5b/Iced_Blondie_Matcha_-_Blank_Street_Coffee%2C_Brighton_2026-07-24.jpg/500px-Iced_Blondie_Matcha_-_Blank_Street_Coffee%2C_Brighton_2026-07-24.jpg'],
            ['Matcha Bloom (Iced)', 'Matcha Variations', 'Iced', 30000, false, $u('1536256263959-770b48d82b0a')],
            ['Matcha Espresso (Iced)', 'Matcha Variations', 'Iced', 30000, true, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/ce/Matcha_Latte_with_Seasalt_Cream.jpg/500px-Matcha_Latte_with_Seasalt_Cream.jpg'],

            // 7. REFRESHMENT DRINKS (8)
            ['Lemon Tea (Hot)', 'Refreshment Drinks', 'Hot', 20000, false, $u('1576092768241-dec231879fc3')],
            ['Lemon Tea (Iced)', 'Refreshment Drinks', 'Iced', 20000, false, $u('1556679343-c7306c1976bc')],
            ['Lychee Tea (Iced)', 'Refreshment Drinks', 'Iced', 22000, false, 'https://www.thecocktaildb.com/images/media/drink/trvwpu1441245568.jpg'],
            ['Happy Berry (Iced)', 'Refreshment Drinks', 'Iced', 28000, false, 'https://www.thecocktaildb.com/images/media/drink/mzgaqu1504389248.jpg'],
            ['Peach Mango Soda (Iced)', 'Refreshment Drinks', 'Iced', 28000, false, $u('1513558161293-cdaf765ed2fd')],
            ['Americano On Fire (Iced)', 'Refreshment Drinks', 'Iced', 28000, true, $u('1544145945-f90425340c7e')],
            ['Summer Boost (Iced)', 'Refreshment Drinks', 'Iced', 28000, true, 'https://www.thecocktaildb.com/images/media/drink/vuquyv1468876052.jpg'],
            ['Bitter Love (Iced)', 'Refreshment Drinks', 'Iced', 30000, true, $u('1536935338788-846bb9981813')],

            // 8. MAIN COURSE (12)
            ['Nasi Kebuli Daging', 'Main Course', null, 40000, false, 'https://www.themealdb.com/images/media/meals/1nalo51765188375.jpg'],
            ['Nasi Kebuli Ayam', 'Main Course', null, 35000, false, 'https://www.themealdb.com/images/media/meals/er4d081765186828.jpg'],
            ['Chicken Sambal Matah', 'Main Course', null, 32000, false, $u('1626082927389-6cd097cdc6ec')],
            ['Chicken Salted Egg', 'Main Course', null, 35000, false, $u('1604908176997-125f25cc6f3d')],
            ['Chicken Teriyaki', 'Main Course', null, 32000, false, 'https://www.themealdb.com/images/media/meals/wvpsxx1468256321.jpg'],
            ['Beef Teriyaki', 'Main Course', null, 38000, false, $u('1544025162-d76694265947')],
            ['Chicken Black Pepper', 'Main Course', null, 32000, false, $u('1598515214211-89d3c73ae83b')],
            ['Beef Black Pepper', 'Main Course', null, 38000, false, 'https://www.themealdb.com/images/media/meals/pkopc31683207947.jpg'],
            ['Chicken Katsu', 'Main Course', null, 35000, false, 'https://www.themealdb.com/images/media/meals/vwrpps1503068729.jpg'],
            ['Sweet and Sour Chicken', 'Main Course', null, 32000, false, 'https://www.themealdb.com/images/media/meals/arzs741766434335.jpg'],
            ['Chili Oil Noodles', 'Main Course', null, 27000, false, 'https://www.themealdb.com/images/media/meals/568t931763584227.jpg'],
            ['Beef Burger', 'Main Course', null, 45000, false, $u('1568901346375-23c9450c58cd')],

            // 9. SNACKS (8)
            ['Premium Mix Platters', 'Snacks', null, 40000, false, $u('1555939594-58d7cb561ad1')],
            ['Chicken Wings', 'Snacks', null, 35000, false, $u('1527477396000-e27163b481c2')],
            ['French Fries', 'Snacks', null, 20000, false, $u('1573080496219-bb080dd4f877')],
            ['Mix Platter', 'Snacks', null, 28000, false, $u('1504674900247-0877df9cc836')],
            ['Potato Wedges', 'Snacks', null, 25000, false, $u('1518013431117-eb1465fa5752')],
            ['Chicken Nugget', 'Snacks', null, 25000, false, $u('1562967914-608f82629710')],
            ['Dimsum', 'Snacks', null, 25000, false, $u('1496116218417-1a781b1c416c')],
            ['Fried Dumplings', 'Snacks', null, 22000, false, 'https://www.themealdb.com/images/media/meals/1525876468.jpg'],

            // 10. DESSERTS (3)
            ['Creamy Brulee', 'Desserts', null, 20000, false, 'https://www.themealdb.com/images/media/meals/uryqru1511798039.jpg'],
            ['Cheezy Bites', 'Desserts', null, 25000, false, $u('1541592106381-b31e9677c0e5')],
            ['Classic Toast (Choco, Cheese, Srikaya)', 'Desserts', null, 20000, false, $u('1525351484163-7529414344d8')],
        ];

        $validNames = array_column($menus, 0);

        // Arsipkan (soft-delete) seluruh menu lama di luar daftar resmi Satu.rasi
        Menu::whereNotIn('nama_menu', $validNames)->each(function ($oldMenu) {
            $oldMenu->reseps()->delete();
            if ($oldMenu->details()->exists()) {
                $oldMenu->delete();
            } else {
                $oldMenu->forceDelete();
            }
        });

        foreach ($menus as [$name, $category, $variant, $price, $recommended, $image]) {
            $existing = Menu::withTrashed()->where('nama_menu', $name)->first();
            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update([
                    'kategori' => $category,
                    'ukuran' => $variant,
                    'harga_jual' => $price,
                    'is_recommended' => $recommended,
                    'gambar' => $image,
                ]);
            } else {
                Menu::create([
                    'nama_menu' => $name,
                    'kategori' => $category,
                    'ukuran' => $variant,
                    'harga_jual' => $price,
                    'is_recommended' => $recommended,
                    'gambar' => $image,
                ]);
            }
        }
    }
}
