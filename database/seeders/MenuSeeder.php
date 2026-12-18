<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus menu contoh lama jika belum pernah dipakai transaksi
        Menu::where('nama_menu', 'Es Kopi Susu Mantap')
            ->whereDoesntHave('details')
            ->delete();

        $img = [
            'iced_coffee'  => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=480&h=320&q=80',
            'espresso'     => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=480&h=320&q=80',
            'americano'    => 'https://images.unsplash.com/photo-1551030173-122aabc4489c?auto=format&fit=crop&w=480&h=320&q=80',
            'latte'        => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=480&h=320&q=80',
            'caramel'      => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=480&h=320&q=80',
            'mocha'        => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=480&h=320&q=80',
            'chocolate'    => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?auto=format&fit=crop&w=480&h=320&q=80',
            'matcha'       => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=480&h=320&q=80',
            'iced_tea'     => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=480&h=320&q=80',
            'red_velvet'   => 'https://images.unsplash.com/photo-1577805947697-89e18249d767?auto=format&fit=crop&w=480&h=320&q=80',
            'milk_drink'   => 'https://images.unsplash.com/photo-1563636619-e9143da7973b?auto=format&fit=crop&w=480&h=320&q=80',
            'mocktail_y'   => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=480&h=320&q=80',
            'mocktail_r'   => 'https://images.unsplash.com/photo-1497534446932-c925b458314e?auto=format&fit=crop&w=480&h=320&q=80',
            'mocktail_b'   => 'https://images.unsplash.com/photo-1536935338788-846bb9981813?auto=format&fit=crop&w=480&h=320&q=80',
            'bottle'       => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=480&h=320&q=80',
            'ramen'        => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=480&h=320&q=80',
            'chicken_rice' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=480&h=320&q=80',
            'squid_rice'   => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=480&h=320&q=80',
            'salad'        => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=480&h=320&q=80',
            'fries'        => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=480&h=320&q=80',
            'banana'       => 'https://images.unsplash.com/photo-1528750997573-59b89d56f4f7?auto=format&fit=crop&w=480&h=320&q=80',
            'nugget'       => 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=480&h=320&q=80',
            'sausage'      => 'https://images.unsplash.com/photo-1529042410759-befb1204b468?auto=format&fit=crop&w=480&h=320&q=80',
            'platter'      => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=480&h=320&q=80',
        ];

        $sizedMenus = [
            // Signature
            ['MUR Coffee', 'Signature', 18000, 23000, true, $img['iced_coffee']],
            ['Apple Fruittea', 'Signature', 18000, 23000, true, $img['iced_tea']],
            ['Vanilla Milk Signature', 'Signature', 18000, 23000, true, $img['milk_drink']],

            // Coffee
            ['Espresso', 'Coffee', 10000, null, false, $img['espresso']],
            ['Brown Coffee', 'Coffee', 15000, null, false, $img['iced_coffee']],
            ['Vietnam Drip', 'Coffee', 15000, null, false, $img['espresso']],
            ['Americano', 'Coffee', 15000, 20000, false, $img['americano']],
            ['Coffee Latte', 'Coffee', 20000, 25000, false, $img['latte']],
            ['Vanilla Coffee', 'Coffee', 20000, 25000, false, $img['latte']],
            ['Hazelnut Coffee', 'Coffee', 20000, 25000, true, $img['caramel']],
            ['Butterscotch Coffee', 'Coffee', 23000, 28000, true, $img['caramel']],
            ['Oatmilk Coffee', 'Coffee', 23000, 28000, true, $img['iced_coffee']],
            ['Aren Coffee', 'Coffee', 25000, 30000, false, $img['iced_coffee']],
            ['Caramel Machiato', 'Coffee', 25000, 30000, false, $img['caramel']],
            ['Regal Coffee', 'Coffee', 25000, 30000, false, $img['mocha']],
            ['Mochaccino', 'Coffee', 25000, 30000, false, $img['mocha']],

            // Non Coffee
            ['Dark Chocolate', 'Non Coffee', 18000, 23000, false, $img['chocolate']],
            ['Red Velvet', 'Non Coffee', 18000, 23000, false, $img['red_velvet']],
            ['Taro', 'Non Coffee', 18000, 23000, false, $img['red_velvet']],
            ['Thai Tea', 'Non Coffee', 18000, 23000, false, $img['iced_tea']],
            ['Lemon Tea', 'Non Coffee', 18000, 23000, false, $img['iced_tea']],
            ['Lychee Tea', 'Non Coffee', 18000, 23000, true, $img['iced_tea']],
            ['Matcha Latte', 'Non Coffee', 20000, 23000, true, $img['matcha']],
            ['Milky Regal Signature', 'Non Coffee', 23000, 28000, false, $img['milk_drink']],

            // Mocktail
            ['Yellow Squash', 'Mocktail', 20000, 25000, false, $img['mocktail_y']],
            ['Strawberry Squash', 'Mocktail', 20000, 25000, false, $img['mocktail_r']],
            ['Blue Squash', 'Mocktail', 23000, 28000, false, $img['mocktail_b']],
            ['Lychee Squash', 'Mocktail', 23000, 28000, false, $img['mocktail_y']],
        ];

        foreach ($sizedMenus as [$name, $kategori, $priceR, $priceL, $recommended, $gambar]) {
            if ($priceR !== null) {
                Menu::updateOrCreate(
                    ['nama_menu' => "{$name} (R)"],
                    [
                        'kategori' => $kategori,
                        'ukuran' => 'R',
                        'harga_jual' => $priceR,
                        'gambar' => $gambar,
                        'is_recommended' => $recommended,
                    ]
                );
            }
            if ($priceL !== null) {
                Menu::updateOrCreate(
                    ['nama_menu' => "{$name} (L)"],
                    [
                        'kategori' => $kategori,
                        'ukuran' => 'L',
                        'harga_jual' => $priceL,
                        'gambar' => $gambar,
                        'is_recommended' => $recommended,
                    ]
                );
            }
        }

        $singleMenus = [
            // Special Size
            ['Mur Coffee 300ml', 'Special Size', 23000, false, $img['bottle']],
            ['Mur Coffee 1000ml', 'Special Size', 60000, false, $img['bottle']],

            // Add On
            ['Extrashot Coffee', 'Add On', 5000, false, $img['espresso']],
            ['Freshmilk to Oatmilk', 'Add On', 5000, false, $img['milk_drink']],

            // Food
            ['Ramen Nori', 'Food', 23000, false, $img['ramen']],
            ['Nasi Ayam Bumbu Lengkuas', 'Food', 28000, false, $img['chicken_rice']],
            ['Nasi Ayam Rica - Rica', 'Food', 28000, false, $img['chicken_rice']],
            ['Nasi Ayam Bacem', 'Food', 28000, false, $img['chicken_rice']],
            ['Nasi Cumi Sambal Ijo', 'Food', 28000, false, $img['squid_rice']],

            // Snacks
            ['Salad MUR', 'Snacks', 15000, false, $img['salad']],
            ['Kentang Goreng', 'Snacks', 15000, false, $img['fries']],
            ['Pisang Kuantan', 'Snacks', 15000, false, $img['banana']],
            ['Nugget', 'Snacks', 18000, false, $img['nugget']],
            ['Sosis', 'Snacks', 18000, false, $img['sausage']],
            ['Mix Platter', 'Snacks', 25000, false, $img['platter']],
        ];

        foreach ($singleMenus as [$name, $kategori, $price, $recommended, $gambar]) {
            Menu::updateOrCreate(
                ['nama_menu' => $name],
                [
                    'kategori' => $kategori,
                    'ukuran' => null,
                    'harga_jual' => $price,
                    'gambar' => $gambar,
                    'is_recommended' => $recommended,
                ]
            );
        }
    }
}
