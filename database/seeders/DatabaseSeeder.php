<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@kateringku.com'],
            [
                'name' => 'Kateringku Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // Demo Customer Account
        User::updateOrCreate(
            ['email' => 'pelanggan@kateringku.com'],
            [
                'name' => 'Pelanggan Demo',
                'password' => bcrypt('password'),
                'role' => 'customer',
            ]
        );

        // Menu Items - Kategori: Nasi Arab
        $arabMenus = [
            ['name' => 'Nasi Biryani Kambing', 'slug' => 'nasi-biryani-kambing', 'price' => 125000, 'image_url' => '/images/nasi_briyani.png', 'desc' => 'Nasi biryani autentik dengan potongan daging kambing empuk kaya rempah.'],
            ['name' => 'Nasi Biryani Ayam', 'slug' => 'nasi-biryani-ayam', 'price' => 95000, 'image_url' => '/images/nasi_briyani.png', 'desc' => 'Nasi biryani lezat dengan ayam panggang rempah khas Timur Tengah.'],
            ['name' => 'Nasi Mandhi Kambing', 'slug' => 'nasi-mandhi-kambing', 'price' => 130000, 'image_url' => '/images/nasi_briyani.png', 'desc' => 'Nasi mandhi gurih dengan daging kambing asap yang lembut.'],
            ['name' => 'Nasi Mandhi Ayam', 'slug' => 'nasi-mandhi-ayam', 'price' => 100000, 'image_url' => '/images/nasi_briyani.png', 'desc' => 'Nasi mandhi lezat dengan ayam asap kaya rasa.'],
        ];
        foreach ($arabMenus as $menu) {
            MenuItem::updateOrCreate(['slug' => $menu['slug']], [
                'category' => 'Nasi Arab',
                'name' => $menu['name'],
                'description' => $menu['desc'],
                'price' => $menu['price'],
                'image_url' => $menu['image_url'],
                'rating' => rand(45, 50) / 10,
                'is_available' => true,
            ]);
        }

        // Menu Items - Kategori: Nasi Kotak
        $kotakMenus = [
            ['name' => 'Nasi Kotak Ayam Bakar', 'slug' => 'nasi-kotak-ayam-bakar', 'price' => 45000, 'image_url' => '/images/nasi_kotak.png', 'desc' => 'Nasi putih dengan ayam bakar kecap, tahu, tempe, lalapan, dan sambal.'],
            ['name' => 'Nasi Kotak Rendang Daging', 'slug' => 'nasi-kotak-rendang-daging', 'price' => 55000, 'image_url' => '/images/nasi_kotak.png', 'desc' => 'Nasi putih dengan rendang daging empuk bumbu khas minang.'],
            ['name' => 'Nasi Kotak Ikan Fillet', 'slug' => 'nasi-kotak-ikan-fillet', 'price' => 40000, 'image_url' => '/images/nasi_kotak.png', 'desc' => 'Nasi putih dengan ikan fillet asam manis yang renyah dan gurih.'],
            ['name' => 'Nasi Kotak Empal Gepuk', 'slug' => 'nasi-kotak-empal-gepuk', 'price' => 50000, 'image_url' => '/images/nasi_kotak.png', 'desc' => 'Nasi putih dengan empal gepuk daging sapi yang manis gurih.'],
        ];
        foreach ($kotakMenus as $menu) {
            MenuItem::updateOrCreate(['slug' => $menu['slug']], [
                'category' => 'Nasi Kotak',
                'name' => $menu['name'],
                'description' => $menu['desc'],
                'price' => $menu['price'],
                'image_url' => $menu['image_url'],
                'rating' => rand(45, 50) / 10,
                'is_available' => true,
            ]);
        }

        // Menu Items - Kategori: Nasi Tumpeng
        $tumpengMenus = [
            ['name' => 'Nasi Tumpeng Mini (10 Porsi)', 'slug' => 'nasi-tumpeng-mini', 'price' => 450000, 'image_url' => '/images/nasi_tumpeng.png', 'desc' => 'Tumpeng ukuran mini untuk 10 porsi lengkap dengan lauk tradisional.'],
            ['name' => 'Nasi Tumpeng Sedang (20 Porsi)', 'slug' => 'nasi-tumpeng-sedang', 'price' => 850000, 'image_url' => '/images/nasi_tumpeng.png', 'desc' => 'Tumpeng ukuran sedang untuk 20 porsi dengan lauk lengkap dan hiasan sayur.'],
            ['name' => 'Nasi Tumpeng Besar (30 Porsi)', 'slug' => 'nasi-tumpeng-besar', 'price' => 1200000, 'image_url' => '/images/nasi_tumpeng.png', 'desc' => 'Tumpeng ukuran besar untuk 30 porsi, cocok untuk acara besar keluarga.'],
        ];
        foreach ($tumpengMenus as $menu) {
            MenuItem::updateOrCreate(['slug' => $menu['slug']], [
                'category' => 'Nasi Tumpeng',
                'name' => $menu['name'],
                'description' => $menu['desc'],
                'price' => $menu['price'],
                'image_url' => $menu['image_url'],
                'rating' => rand(47, 50) / 10,
                'is_available' => true,
            ]);
        }

        // Testimonials
        \App\Models\Testimonial::updateOrCreate(
            ['name' => 'Ibu Budi'],
            [
                'role' => 'Arisan Keluarga',
                'rating' => 5.0,
                'review' => 'Nasi tumpengnya luar biasa! Tampilannya sangat mewah dan rasanya benar-benar autentik. Semua tamu keluarga memuji sajian ini.',
                'avatar_text' => 'IB',
                'is_visible' => true,
            ]
        );

        \App\Models\Testimonial::updateOrCreate(
            ['name' => 'Pak Andi'],
            [
                'role' => 'Syukuran Rumah',
                'rating' => 5.0,
                'review' => 'Pesan Nasi Kotak untuk acara syukuran kecil di rumah. Kemasannya sangat rapi dan elegan, rasanya pun mantap. Sangat direkomendasikan!',
                'avatar_text' => 'PA',
                'is_visible' => true,
            ]
        );

        \App\Models\Testimonial::updateOrCreate(
            ['name' => 'Sari & Rian'],
            [
                'role' => 'Ulang Tahun Pernikahan',
                'rating' => 4.5,
                'review' => 'Nasi Arabnya juara! Dagingnya empuk dan bumbunya meresap sempurna. Pengiriman juga tepat waktu. Terima kasih Kateringku.',
                'avatar_text' => 'SR',
                'is_visible' => true,
            ]
        );
    }
}
