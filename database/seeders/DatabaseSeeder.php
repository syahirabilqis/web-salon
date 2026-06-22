<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Service;
use App\Models\Gallery;
use App\Models\Promotion;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'adminsalon@gmail.com'],
            [
                'name'     => 'Admin Salon',
                'email'    => 'adminsalon@gmail.com',
                'password' => Hash::make('123456'),
            ]
        );

        // Services
        $services = [
            ['name' => 'Hair Spa',       'description' => 'Perawatan rambut intensif dengan bahan alami pilihan untuk menutrisi dan memperkuat rambut dari akar hingga ujung.', 'price' => 75000],
            ['name' => 'Hair Coloring',  'description' => 'Pewarnaan rambut profesional dengan cat rambut berkualitas tinggi, tahan lama dan tidak merusak rambut.', 'price' => 150000],
            ['name' => 'Creambath',      'description' => 'Perawatan rambut klasik dengan krim nutrisi dan pijatan kepala yang menenangkan untuk rambut sehat berkilau.', 'price' => 60000],
            ['name' => 'Smoothing',      'description' => 'Perawatan pelurus rambut semi-permanen yang membuat rambut lurus, halus, dan mudah diatur.', 'price' => 300000],
            ['name' => 'Rebonding',      'description' => 'Pelurusan rambut permanen dengan teknik profesional untuk hasil yang lebih tahan lama dan natural.', 'price' => 350000],
            ['name' => 'Facial',         'description' => 'Perawatan wajah lengkap dengan produk premium untuk membersihkan, melembapkan, dan mencerahkan kulit wajah.', 'price' => 100000],
            ['name' => 'Makeup',         'description' => 'Rias wajah profesional untuk berbagai kesempatan, dari makeup natural sehari-hari hingga makeup pesta glamor.', 'price' => 200000],
            ['name' => 'Nail Art',       'description' => 'Kreasi seni kuku unik dan kreatif dengan berbagai desain modern, dari simple hingga full nail art 3D.', 'price' => 80000],
            ['name' => 'Manicure',       'description' => 'Perawatan tangan lengkap meliputi pembersihan, penataan kuku, dan perawatan kulit tangan yang lembap.', 'price' => 50000],
            ['name' => 'Pedicure',       'description' => 'Perawatan kaki lengkap meliputi pembersihan, penataan kuku kaki, scrub, dan perawatan kulit kaki.', 'price' => 55000],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['name' => $service['name']], $service);
        }

        // Gallery categories
        $categories = ['Hair Treatment', 'Hair Coloring', 'Nail Art', 'Makeup', 'Facial'];
        foreach ($categories as $cat) {
            Gallery::create(['image' => 'gallery/placeholder.jpg', 'category' => $cat]);
        }

        // Promotions
        Promotion::updateOrCreate(
            ['title' => 'Promo Spesial Lebaran'],
            [
                'title'       => 'Promo Spesial Lebaran',
                'description' => 'Dapatkan diskon spesial untuk semua layanan perawatan rambut dan wajah selama bulan Lebaran. Tampil cantik dan segar di hari istimewa!',
                'discount'    => 30,
                'start_date'  => now()->subDays(5),
                'end_date'    => now()->addDays(30),
            ]
        );

        Promotion::updateOrCreate(
            ['title' => 'Member Baru'],
            [
                'title'       => 'Member Baru',
                'description' => 'Daftarkan diri sebagai member baru dan nikmati diskon eksklusif untuk kunjungan pertama Anda.',
                'discount'    => 20,
                'start_date'  => now()->subDays(10),
                'end_date'    => now()->addDays(60),
            ]
        );

        // Settings
        $settings = [
            'salon_name'    => 'Salon',
            'address'       => 'Jl. Pangeran Hidayatullah No. 8, Sawah Gede, Kec. Cianjur, Kabupaten Cianjur, Jawa Barat 43211, Indonesia',
            'whatsapp'      => '62895626950607',
            'email'         => 'info@salon.com',
            'opening_hours' => 'Senin - Sabtu: 08.00 - 20.00 WIB | Minggu: 09.00 - 17.00 WIB',
            'google_maps'   => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.59572884671803!2d107.13497462490129!3d-6.826668519202424!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6853e2f2032301%3A0xa8b59ef4175667e1!2sShantty%20Salon!5e0!3m2!1sen!2sid!4v1780016784488!5m2!1sen!2sid',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
