<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\PassportVisaService;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\TicketService;
use App\Models\TourPackage;
use App\Models\TransportRental;
use Illuminate\Database\Seeder;

class HostingCatalogSyncSeeder extends Seeder
{
    /**
     * Synchronize public catalog & content data (packages, articles, testimonials,
     * galleries, partners, tickets, transports, passport/visa, and site settings)
     * without touching users, sessions, or inquiries.
     */
    public function run(): void
    {
        // 1. Categories
        $categories = [
            ['name' => 'Wisata Domestik', 'slug' => 'wisata-domestik', 'type' => 'tour', 'icon' => 'compass'],
            ['name' => 'Wisata Internasional', 'slug' => 'wisata-internasional', 'type' => 'tour', 'icon' => 'globe'],
            ['name' => 'Umrah & Hajj Plus', 'slug' => 'umrah-hajj', 'type' => 'umrah', 'icon' => 'moon'],
            ['name' => 'Sewa Transportasi', 'slug' => 'sewa-transport', 'type' => 'transport', 'icon' => 'car'],
            ['name' => 'Paket Tour & Wisata', 'slug' => 'tour-wisata', 'type' => 'tour', 'icon' => '✈️'],
            ['name' => 'Tiket Wisata', 'slug' => 'tiket-wisata', 'type' => 'ticket', 'icon' => '🎟️'],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $record = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
            $categoryMap[$cat['slug']] = $record->id;
        }

        // 2. Tour Packages
        $packages = [
            [
                'category_slug' => 'umrah-hajj',
                'title' => 'Paket Umrah Executive Bintang 5 - 9 Hari (Direct Flight)',
                'slug' => 'paket-umrah-executive-bintang-5-9-hari-direct-flight',
                'destination' => 'Makkah & Madinah, Arab Saudi',
                'meeting_point' => null,
                'price' => 32500000,
                'pricing_tiers' => null,
                'discount_price' => 29900000,
                'duration_days' => 9,
                'duration_nights' => 8,
                'description' => 'Ibadah Umrah khusyuk dengan fasilitas Hotel Bintang 5 persis di depan Pelataran Masjidil Haram (Pullman Zamzam / Hilton) & Masjid Nabawi (Frontel Al Harithia). Penerbangan Langsung Saudia Airlines.',
                'cover_image' => 'https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?q=80&w=1200',
                'gallery' => [
                    'https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?q=80&w=1200',
                    'https://images.unsplash.com/photo-1591604466107-ec97de577aff?q=80&w=1200',
                ],
                'sub_destinations' => null,
                'itinerary' => [
                    ['day' => 1, 'title' => 'Keberangkatan Surabaya/Jakarta - Madinah', 'description' => 'Berkumpul di Bandara, pengarahan pembimbing & penerbangan langsung ke Madinah.'],
                    ['day' => 2, 'title' => 'Ziarah Masjid Nabawi & Raudhah', 'description' => 'Ibadah di Masjid Nabawi, ziarah ke Raudhah (Taman Surga) & Makam Rasulullah SAW.'],
                    ['day' => 3, 'title' => 'Ziarah Kota Madinah (Masjid Quba & Uhud)', 'description' => 'Mengunjungi Masjid Quba, Kebun Kurma, & Jabal Uhud.'],
                    ['day' => 4, 'title' => 'Menuju Makkah & Pelaksanaan Umrah Pertama', 'description' => 'Mengambil Miqat di Bir Ali, perjalanan Kereta Cepat Haramain ke Makkah, & Tawaf/Sai Umrah.'],
                    ['day' => 5, 'title' => 'Perbanyak Ibadah di Masjidil Haram', 'description' => 'Ibadah mandiri di Masjidil Haram & iktikaf.'],
                    ['day' => 6, 'title' => 'Ziarah Kota Makkah (Jabal Tsur & Arafah)', 'description' => 'Ziarah ke Jabal Tsur, Padang Arafah, Jabal Rahmah, Muzdalifah, & Mina.'],
                    ['day' => 7, 'title' => 'Umrah Kedua & City Tour', 'description' => "Mengambil Miqat di Ji'ranah untuk Umrah kedua."],
                    ['day' => 8, 'title' => 'Tawaf Wada & Kepulangan ke Indonesia', 'description' => 'Pelaksanaan Tawaf Wada lalu transfer ke Bandara Jeddah.'],
                    ['day' => 9, 'title' => 'Tiba di Tanah Air', 'description' => 'Tiba di Surabaya/Jakarta dengan selamat & semoga menjadi Umrah Maqbullah.'],
                ],
                'inclusions' => [
                    'Tiket Pesawat Saudia Airlines PP Direct Flight',
                    'Visa Umrah Resmi & Asuransi Kesehatan',
                    'Hotel Makkah & Madinah Bintang 5 (Depan Pelataran)',
                    'Makan 3x Sehari Fullboard Buffet Indonesia',
                    'Pembimbing Ibadah (Muthawwif) Berpengalaman',
                    'Perlengkapan Umrah Lengkap (Koper, Ihram/Mukena, Batik)',
                    'Air Zamzam 5 Liter',
                ],
                'exclusions' => [
                    'Pembuatan Paspor',
                    'Pengeluaran Pribadi & Laundry Hotel',
                ],
                'badge' => 'Hot Promo',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'tour-wisata',
                'title' => 'Liburan Tanpa Batas di Lombok!',
                'slug' => 'liburan-tanpa-batas-di-lombok',
                'destination' => 'Lombok, West Nusa Tenggara',
                'meeting_point' => '',
                'price' => 1555000,
                'pricing_tiers' => [
                    ['pax' => 'Minimum 5 Pax', 'price' => '2099000', 'note' => 'Transport Inova'],
                    ['pax' => 'Minimum 10 Pax', 'price' => '1899000', 'note' => 'Transport Hi-Ace'],
                    ['pax' => 'Minimum 30 Pax', 'price' => '1599000', 'note' => 'Transport MedBus'],
                    ['pax' => 'Minimum 45 Pax', 'price' => '1555000', 'note' => 'Transport BigBus'],
                ],
                'discount_price' => null,
                'duration_days' => 3,
                'duration_nights' => 2,
                'description' => 'Nikmati sensasi wisata jelajah keindahan pulau Lombok, Sirkuit Mandalika, desa adat Sasak, dan eksotisme gili.',
                'cover_image' => 'https://www.airlanggatravel.com/storage/packages/3rraK0A5KZUlgsHI0t15H1qXbV9CBCz0noyePvDc.jpg',
                'gallery' => [
                    'https://images.unsplash.com/photo-1570784428784-2840de469335?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1200&q=80',
                    'https://www.airlanggatravel.com/storage/packages/gallery/9qeqJR1rk2rjTZePuNqg6T4GX3mvVPNF2jKYBh8H.jpg',
                ],
                'sub_destinations' => [
                    ['name' => 'Sasak Ende', 'image' => 'https://gomandalika.com/wp-content/uploads/2022/06/sasak-ende-2.jpeg'],
                    ['name' => 'Gili Trawangan', 'image' => 'https://images.lifestyleasia.com/wp-content/uploads/2018/12/30195451/Resort-Page-Gili-Trawangan-1200x800.jpg'],
                    ['name' => 'Bukit Seger', 'image' => 'https://lh5.googleusercontent.com/p/AF1QipOMII7h4U1bOAnXfb1SFydaiM1cORlS_1VRQ1Sg=s1600'],
                ],
                'itinerary' => null,
                'inclusions' => [
                    'Transportasi Lokal',
                    'Hotel *3 selama 2 malam',
                    'Snack & Air Mineral',
                    'Tiket Wisata (Bukit Merese, Pantai Kuta Mandalika, Desa Sukarare)',
                    'Makan sesuai program',
                    'Guide profesional',
                    'Boat penyeberangan Gili',
                ],
                'exclusions' => null,
                'badge' => 'Terpopuler Lombok',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'tour-wisata',
                'title' => 'Liburan Tanpa Batas di Bali!',
                'slug' => 'liburan-tanpa-batas-di-bali',
                'destination' => 'Kintamani, GWK, Banana boat, Panglipuran, Melasti',
                'meeting_point' => '',
                'price' => 1599000,
                'pricing_tiers' => [
                    ['pax' => '5 Pax', 'price' => '1999000', 'note' => 'Inova'],
                    ['pax' => '10 Pax', 'price' => '1799000', 'note' => 'Hi-Ace'],
                    ['pax' => '30 Pax', 'price' => '1699000', 'note' => 'MedBus (Free Foto & Video)'],
                    ['pax' => '45 Pax', 'price' => '1599000', 'note' => 'BigBus (Free Foto & Video)'],
                ],
                'discount_price' => null,
                'duration_days' => 3,
                'duration_nights' => 2,
                'description' => 'Jelajahi keindahan panorama pulau Dewata Bali, wisata kebudayaan Panglipuran, wahana water sport, dan pemandangan Gunung Kintamani.',
                'cover_image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=1200&q=80',
                ],
                'sub_destinations' => [
                    ['name' => 'Panglipuran', 'image' => 'https://tse2.mm.bing.net/th/id/OIP.y23fiHKjgOS0xpmBJ87c-QHaE7?r=0&pid=Api&P=0&h=180'],
                    ['name' => 'Water Sport', 'image' => 'https://balijoes.com/wp-content/uploads/2019/07/Nusa-Dua-Water-Sport-1024x731.jpg'],
                    ['name' => 'Kintamani', 'image' => 'https://www.baligoldentour.com/images/bali-interest-place/kintamani-village-view-volcano-bali-golden-tour.jpg'],
                ],
                'itinerary' => null,
                'inclusions' => [
                    'Transportasi Lokal',
                    'Hotel bintang 3 selama 2 malam',
                    'Snack & Air Mineral',
                    'Wisata (Kintamani, GWK, Banana boat, Panglipuran, Melasti)',
                    'Makan & Snack',
                    'Banner rombongan',
                ],
                'exclusions' => null,
                'badge' => 'Best Seller Bali',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'tour-wisata',
                'title' => 'Ziarah Wali Jatim',
                'slug' => 'ziarah-wali-jatim',
                'destination' => 'Sunan Ampel, Sunan Malik Ibrahim, Sunan Giri  Sunan Asmorokondi, Sunan Bonang',
                'meeting_point' => 'Surabaya, Sidoarjo',
                'price' => 265000,
                'pricing_tiers' => [
                    ['pax' => '40 Pax', 'price' => 345000, 'note' => '2x Makan'],
                    ['pax' => '50 Pax', 'price' => 295000, 'note' => '2x Makan'],
                    ['pax' => '59 Pax', 'price' => 265000, 'note' => '2x Makan'],
                    ['pax' => '40 Pax', 'price' => 375000, 'note' => '3x Makan'],
                    ['pax' => '50 Pax', 'price' => 320000, 'note' => '3x Makan'],
                    ['pax' => '59 Pax', 'price' => 295000, 'note' => '3x Makan'],
                ],
                'discount_price' => null,
                'duration_days' => 1,
                'duration_nights' => 0,
                'description' => 'Paket ziarah wali sanga Jawa Timur mengungjungi makam Sunan Ampel, Sunan Malik Ibrahim, Sunan Giri, Sunan Asmorokondi, dan Sunan Bonang.',
                'cover_image' => 'https://www.airlanggatravel.com/storage/packages/mWCa5mRYJQl9lPR2zjbiuMGr4gLaOq6S5uM96pPE.png',
                'gallery' => [
                    'https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1591604466107-ec97de577aff?auto=format&fit=crop&w=1200&q=80',
                    'https://www.airlanggatravel.com/storage/packages/gallery/EhSnxSt0cCbtYhoO8JClR2Uhs50HsHIBnFpv1IoT.png',
                ],
                'sub_destinations' => [],
                'itinerary' => null,
                'inclusions' => [
                    'Transportasi BigBus (Tol, Parkir, Tip Crew)',
                    'Ustadz pembimbing ziarah',
                    'Infaq lokasi',
                    'Snack & Air Mineral',
                    'Makan sesuai paket',
                    'Tour Leader berpengalaman',
                    'Banner & Dokumentasi',
                    'Asuransi Perjalanan',
                ],
                'exclusions' => null,
                'badge' => 'Paket Ziarah Rombongan',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'tour-wisata',
                'title' => 'Liburan Tanpa Batas di Trenggalek!',
                'slug' => 'liburan-tanpa-batas-di-trenggalek',
                'destination' => 'Pantai Prigi, Pantai Karanggoso, Hutan Mangrove, Pusat Batik Tulis Trenggalek',
                'meeting_point' => '',
                'price' => 1350000,
                'pricing_tiers' => [
                    ['pax' => '1 Pax', 'price' => '4550000', 'note' => ''],
                    ['pax' => '2 Pax', 'price' => '2450000', 'note' => ''],
                    ['pax' => '3 Pax', 'price' => '1850000', 'note' => ''],
                    ['pax' => '4 Pax', 'price' => '1500000', 'note' => ''],
                    ['pax' => '5 Pax', 'price' => '1350000', 'note' => ''],
                ],
                'discount_price' => null,
                'duration_days' => 3,
                'duration_nights' => 2,
                'description' => 'Transportasi Innova Reborn, Hotel 3 selama 1 malam, Snack, Air Mineral, Tiket Wisata (Pantai Prigi, Pantai Karanggoso, Hutan Mangrove, Pusat Batik Tulis Trenggalek), Makan.',
                'cover_image' => 'https://www.airlanggatravel.com/storage/packages/xAa9d2um0yxnyhLqIs3a9cNihnDQ8zgYEMuv704p.jpg',
                'gallery' => [
                    'https://www.airlanggatravel.com/storage/packages/gallery/KzyzQHo0jBuaYqySCfBOo0FNjV8bLkw9MAiYLUDu.jpg',
                ],
                'sub_destinations' => [
                    ['name' => 'Pantai Prigi', 'image' => 'https://www.nativeindonesia.com/foto/2018/11/Pantai-Prigi-Sky-View.jpg'],
                    ['name' => 'Pantai Karanggoso', 'image' => 'https://pesonakota.com/wp-content/uploads/Pantai-Karanggongso.png'],
                    ['name' => 'Hutan Mangrove Trenggalek', 'image' => 'https://jatimsmart.id/wp-content/uploads/2019/10/PicsArt_10-25-01.06.25.jpeg'],
                    ['name' => 'Pusat Batik Tulis Trenggalek', 'image' => 'https://thumb.viva.id/vlix/photo/1265x711/2022/05/18/628493fa2d0e2-batik-tulis-khas-trenggalek.jpg'],
                ],
                'itinerary' => null,
                'inclusions' => null,
                'exclusions' => null,
                'badge' => '',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'tour-wisata',
                'title' => 'Liburan Tanpa Batas di Banyuwangi!',
                'slug' => 'liburan-tanpa-batas-di-banyuwangi',
                'destination' => 'Djawatan, Snorkeling Bangsring, Air Terjun Jagir, Pantai Boom',
                'meeting_point' => '',
                'price' => 1499000,
                'pricing_tiers' => [
                    ['pax' => '5 Pax', 'price' => '1999000', 'note' => 'Innova'],
                    ['pax' => '10 Pax', 'price' => '1699000', 'note' => 'Hi-Ace'],
                    ['pax' => '30 Pax', 'price' => '1599000', 'note' => 'MedBus (Free Foto & Video)'],
                    ['pax' => '45 Pax', 'price' => '1499000', 'note' => 'BigBus (Free Foto & Video)'],
                ],
                'discount_price' => null,
                'duration_days' => 3,
                'duration_nights' => 2,
                'description' => 'Transportasi, Hotel *3 2malam, Snack, Air Mineral, Tiket Wisata (Djawatan, Snorkeling Bangsring, Air Terjun Jagir, Pantai Boom), Makan, Snack, Banner *Meeting pint : Surabaya',
                'cover_image' => 'https://www.airlanggatravel.com/storage/packages/QY7ITPPMWVOQPZimwwHHuw3v2qDDR3FppymIcFoz.jpg',
                'gallery' => [
                    'https://www.airlanggatravel.com/storage/packages/gallery/AbmgTUMoyYoxpS3Lz3kbcaDx9LZrwj9GIZHl8cn5.jpg',
                ],
                'sub_destinations' => [
                    ['name' => 'Djawatan', 'image' => 'https://assets.pikiran-rakyat.com/crop/0x0:0x0/x/photo/2023/01/11/1926996477.jpeg'],
                    ['name' => 'Snorkeling Bangsring', 'image' => 'https://www.yukbanyuwangi.co.id/wp-content/uploads/2025/03/bangsring_1519027694.jpg'],
                    ['name' => 'Air Terjun Jagir', 'image' => 'https://discoverbanyuwangi.com/wp-content/uploads/2023/01/air-terjun-jagir-long-exposur.jpeg'],
                    ['name' => 'Pantai Boom', 'image' => 'https://asset.kompas.com/crops/Ywf8mM2VYFY2LwSpVf_nkVsqAf8=/0x0:1200x800/750x500/data/photo/2020/09/12/5f5c6eb30c8af.jpg'],
                ],
                'itinerary' => null,
                'inclusions' => null,
                'exclusions' => null,
                'badge' => '',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'tour-wisata',
                'title' => 'Liburan Tanpa Batas di Yogyakarta!',
                'slug' => 'liburan-tanpa-batas-di-yogyakarta',
                'destination' => 'Obelix Sea View, Lava Tour Merapi, Museum Ullen Setalu',
                'meeting_point' => '',
                'price' => 1750000,
                'pricing_tiers' => [
                    ['pax' => '5 Pax', 'price' => '3550000', 'note' => 'Innova'],
                    ['pax' => '10 Pax', 'price' => '2400000', 'note' => 'Hi-Ace'],
                    ['pax' => '30 Pax', 'price' => '1900000', 'note' => 'MedBus (Free Foto & Video)'],
                    ['pax' => '45 Pax', 'price' => '1750000', 'note' => 'BigBus (Free Foto & Video)'],
                ],
                'discount_price' => null,
                'duration_days' => 3,
                'duration_nights' => 2,
                'description' => 'Transportasi, Inap 2 Malam, Snack, Air Mineral, Tiket Wisata (Obelix Sea View, Lava Tour Merapi, Museum Ullen Setalu), Makan, Tour Leader, Dokumentasi, Banner.',
                'cover_image' => 'https://www.airlanggatravel.com/storage/packages/kD1f14Djz0Q6YL9DbrjpTioFe7FjDZTOiYa1OECJ.jpg',
                'gallery' => [
                    'https://www.airlanggatravel.com/storage/packages/gallery/k6qNEwMXjM2YSyoS8fLSSet1X8TOwsUw2nhPQW2A.jpg',
                ],
                'sub_destinations' => [
                    ['name' => 'Obelix Sea View', 'image' => 'https://tse2.mm.bing.net/th/id/OIP.jqeyErfNw4zfszkMFOG5ggHaF7?r=0&pid=Api&P=0&h=180'],
                    ['name' => 'Lava Tour Merapi', 'image' => 'https://s-light.tiket.photos/t/01E25EBZS3W0FY9GTG6C42E1SE/original/events/2020/12/22/f33bce3b-efe8-467c-9f30-bba16c681d11-1608638265492-cbb68f88e68d885dd215678b30313e70.jpg'],
                    ['name' => 'Museum Ullen Setalu', 'image' => 'https://javaprivatetour.com/wp-content/uploads/2023/10/Ullen-Sentalu-Museum-Yogyakarta.jpeg'],
                ],
                'itinerary' => null,
                'inclusions' => null,
                'exclusions' => null,
                'badge' => '',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'wisata-domestik',
                'title' => 'Liburan Tanpa Batas di Semarang!',
                'slug' => 'liburan-tanpa-batas-di-semarang',
                'destination' => 'Kota Lama, Desa Wisata Lerep, Pinusia Park',
                'meeting_point' => '',
                'price' => 1950000,
                'pricing_tiers' => [
                    ['pax' => '5 Pax', 'price' => '3650000', 'note' => 'Innova'],
                    ['pax' => '10 Pax', 'price' => '2900000', 'note' => 'Hi-Ace'],
                    ['pax' => '30 Pax', 'price' => '1950000', 'note' => 'MedBus (Free Foto& Video)'],
                    ['pax' => '45 Pax', 'price' => '1850000', 'note' => 'BigBus (Free Foto& Video)'],
                ],
                'discount_price' => null,
                'duration_days' => 3,
                'duration_nights' => 2,
                'description' => 'Transportasi, Inap 2 Malam, Snack, Air Mineral, Tiket Wisata (Kota Lama, Desa Wisata Lerep, Pinusia Park), Makan, Tour Leader, Dokumentasi, Banner.',
                'cover_image' => 'https://www.airlanggatravel.com/storage/packages/9I8QuHmCqhpIueLnL1evPfOFCMcLWbg6eMtUemWZ.jpg',
                'gallery' => [
                    'https://www.airlanggatravel.com/storage/packages/gallery/3wtR8zQhjWVEuNb3eiO7i8ltoxuUx4hkFfD7K2LW.jpg',
                ],
                'sub_destinations' => [
                    ['name' => 'Kota Lama', 'image' => 'https://image.idntimes.com/post/20250912/gereja_blenduk_di_kota_lama_df7a983f-e488-45e3-ac45-b900b7976a1b.jpg'],
                    ['name' => 'Desa Wisata Lerep', 'image' => 'https://asset.kompas.com/crops/q7ZuBBbKtmwvH3M4xuUKigb-Xh8=/0x0:1278x852/750x500/data/photo/2021/04/03/6067b4391cdee.jpeg'],
                    ['name' => 'Pinusia Park', 'image' => 'https://magelangekspres.disway.id/upload/fac466523c4a0f82baa6e0b06fb4d644.jpeg'],
                ],
                'itinerary' => null,
                'inclusions' => null,
                'exclusions' => null,
                'badge' => '',
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $pkg) {
            $categoryId = $categoryMap[$pkg['category_slug']];
            unset($pkg['category_slug']);
            $pkg['category_id'] = $categoryId;

            TourPackage::updateOrCreate(
                ['slug' => $pkg['slug']],
                $pkg
            );
        }

        // 3. Ticket Services
        $tickets = [
            [
                'type' => 'pesawat',
                'title' => 'Tiket Pesawat Domestik & Internasional',
                'description' => 'Pesan tiket pesawat Garuda Indonesia, Lion Air, Citilink, Batik Air, AirAsia, Saudia, Singapore Airlines dengan harga promo agen & bantuan issued cepat 24 jam.',
                'icon' => 'plane',
                'wa_template_message' => 'Halo Airlangga Travel, saya ingin beli Tiket Pesawat:',
                'is_active' => true,
            ],
            [
                'type' => 'kereta',
                'title' => 'Tiket Kereta Api KAI (Eksekutif & Luxury)',
                'description' => 'Layanan pemesanan tiket kereta api antar kota seluruh Jawa & Sumatra (Eksekutif, Luxury Sleeper, Panoramic) tanpa perlu antre.',
                'icon' => 'train',
                'wa_template_message' => 'Halo Airlangga Travel, saya ingin reservasi Tiket Kereta Api:',
                'is_active' => true,
            ],
            [
                'type' => 'bus',
                'title' => 'Sewa Bus Pariwisata & Shuttle Travel',
                'description' => 'Armada Bus Pariwisata Medium (31 seat) & Big Bus (50 seat) karoseri Jetbus/Adiputro terbaru untuk keperluas karya wisata, rombongan kantor, & keluarga.',
                'icon' => 'bus',
                'wa_template_message' => 'Halo Airlangga Travel, saya ingin tanya ketersediaan Bus Pariwisata:',
                'is_active' => true,
            ],
        ];

        foreach ($tickets as $ticket) {
            TicketService::updateOrCreate(
                ['type' => $ticket['type'], 'title' => $ticket['title']],
                $ticket
            );
        }

        // 4. Transport Rentals
        TransportRental::updateOrCreate(
            ['slug' => 'pricelist-sewa-armada-surabaya-antar-kota'],
            [
                'title' => 'Pricelist Sewa Armada Surabaya - Antar Kota',
                'category' => 'Surabaya Area & Antar Kota',
                'inclusions' => ['BBM', 'Unit Armada Clean', 'Driver Profesional'],
                'fleet_items' => [
                    ['unit' => 'Innova Reborn', 'seat' => '7 pax', 'price_per_day' => 916000],
                    ['unit' => 'All New Avanza', 'seat' => '7 pax', 'price_per_day' => 855000],
                    ['unit' => 'Zenix', 'seat' => '7 pax', 'price_per_day' => 1588000],
                    ['unit' => 'HiAce Premio / Commuter', 'seat' => '10-12 pax', 'price_per_day' => 1465000],
                    ['unit' => 'Medium Bus', 'seat' => '30-35 pax', 'price_per_day' => 2442000],
                    ['unit' => 'Big Bus VIP', 'seat' => '50-59 pax', 'price_per_day' => 3358000],
                ],
                'cover_image' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=80',
                'detail_images' => [
                    'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1559297434-fae8a1916a79?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
                ],
                'description' => 'Layanan sewa armada kendaraan paling lengkap di Surabaya untuk keperluan perjalanan dinas, wisata keluarga, ziarah, dan city tour antar kota.',
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        // 5. Passport & Visa Services
        PassportVisaService::updateOrCreate(
            ['slug' => 'pembuatan-epaspor-dan-layanan-visa'],
            [
                'title' => 'Pembuatan E-Paspor & Layanan Visa',
                'type' => 'passport',
                'benefits' => [
                    'Tanpa antri kuota foto imigrasi',
                    'Datang langsung tinggal foto',
                    'Paspor jadi 3 hari kerja setelah foto (sabtu, minggu & tanggal merah tidak terhitung)',
                ],
                'pricing_options' => [
                    ['item' => 'Epaspor 5 tahun', 'price' => 1400000, 'note' => 'Berlaku 5 Tahun'],
                    ['item' => 'Epaspor 10 tahun', 'price' => 1800000, 'note' => 'Berlaku 10 Tahun'],
                    ['item' => 'Visa Jepang Waiver (epaspor)', 'price' => 550000, 'note' => 'Khusus Pemegang Epaspor'],
                    ['item' => 'Visa Jepang Reguler (paspor biasa)', 'price' => 1150000, 'note' => 'Paspor Biasa Non-Epaspor'],
                    ['item' => 'Visa Korea single entry', 'price' => 1650000, 'note' => 'Single Entry Visa'],
                    ['item' => 'Visa Korea multiple entry', 'price' => 2600000, 'note' => 'Multiple Entry Visa'],
                    ['item' => 'Visa Australia', 'price' => 2850000, 'note' => 'Tourist & Business Visa'],
                ],
                'cover_image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1200&q=80',
                'detail_images' => [
                    'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80',
                ],
                'description' => 'Jasa pengurusan E-Paspor resmi kilat 3 hari serta pengajuan dokumen Visa turis/bisnis ke berbagai negara tujuan favorit dunia.',
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        // 6. Articles / Blog
        $articles = [
            [
                'title' => '7 Tips Utama Memilih Paket Umrah Berizin Resmi Agar Ibadah Tenang',
                'slug' => '7-tips-utama-memilih-paket-umrah-berizin-resmi-agar-ibadah-tenang',
                'category' => 'Panduan Umrah',
                'excerpt' => 'Sebelum mendaftar Umrah, pastikan travel yang Anda pilih memiliki izin PPIU resmi dari Kementerian Agama dan menawarkan kepastian jadwal penerbangan.',
                'content' => '<p>Menjalankan ibadah Umrah ke tanah suci merupakan impian setiap umat muslim. Namun, maraknya penipuan agen travel abal-abal menuntut kita untuk ekstra waspada.</p><p>Berikut adalah 5 syarat penting yang wajib Anda cek (5 PASTI Umrah):</p><ul><li><strong>Pasti Travelnya Berizin:</strong> Cek nomor izin PPIU resmi Kemenag.</li><li><strong>Pasti Jadwalnya:</strong> Memiliki tiket penerbangan pergi-pulang yang jelas.</li><li><strong>Pasti Terbangnya:</strong> Menggunakan maskapai ternama tanpa transit berlebihan.</li><li><strong>Pasti Hotelnya:</strong> Lokasi hotel terverifikasi dan jelas bintangnya.</li><li><strong>Pasti Visanya:</strong> Visa terbit sebelum tanggal keberangkatan.</li></ul><p>Airlangga Travel menjamin seluruh paket Umrah kami memenuhi standar 5 PASTI Kementerian Agama RI.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?q=80&w=1200',
                'author' => 'Ustadz H. Ahmad (Pembimbing Ibadah)',
                'views' => 1465,
                'is_published' => true,
            ],
            [
                'title' => 'Panduan Lengkap Liburan ke Labuan Bajo: Waktu Terbaik & Destinasi Wajib',
                'slug' => 'panduan-lengkap-liburan-ke-labuan-bajo-waktu-terbaik-destinasi-wajib',
                'category' => 'Tips Wisata',
                'excerpt' => 'Ingin liburan ke surga Nusa Tenggara Timur? Simak rekomendasi bulan terbaik untuk trekking Pulau Padar & laut tenang untuk snorkeling bersama Manta Ray.',
                'content' => '<p>Labuan Bajo di Flores Barat telah menjadi destinasi impian dunia. Keindahan bukit savana dan perairan beningnya menyajikan pemandangan spektakuler.</p><p>Bulan April hingga November adalah waktu ideal untuk sailing karena ombak laut cenderung tenang dan cuaca cerah untuk trekking fotografi.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=1200',
                'author' => 'Tim Destinasi Airlangga',
                'views' => 931,
                'is_published' => true,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }

        // 7. Testimonials
        $testimonials = [
            [
                'client_name' => 'Bpk. H. Rahmat Santoso',
                'client_title' => 'Jamaah Umrah Executive 2025',
                'rating' => 5,
                'comment' => 'Alhamdulillah ibadah Umrah bersama Airlangga Travel sangat memuaskan. Hotelnya benar-benar di depan masjidil haram, makanannya selera Indonesia, dan Muthawwifnya sabar mendampingi jamaah sepuh.',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200',
                'package_name' => 'Umrah Executive Bintang 5',
            ],
            [
                'client_name' => 'Ibu Dr. Ratna Sari',
                'client_title' => 'Gathering Perusahaan PT Petrokimia',
                'rating' => 5,
                'comment' => 'Tour Bali & Nusa Penida untuk 45 orang staf kami berjalan lancar luar biasa! Pelayanan guide ramah, bus AC dingin, dan booking via WhatsApp sangat responsif.',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200',
                'package_name' => 'Exotic Bali Tour',
            ],
            [
                'client_name' => 'Kevin & Amanda',
                'client_title' => 'Honeymoon Trip Labuan Bajo',
                'rating' => 5,
                'comment' => 'Sailing 3D2N naik Phinisi dengan Airlangga Travel adalah keputusan terbaik untuk honeymoon kami. Dokumentasi dronenya keren banget dan kapal bersih berkelas!',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200',
                'package_name' => 'Labuan Bajo Phinisi Tour',
            ],
            [
                'client_name' => 'Rini Indriyani Eri Cahyadi',
                'client_title' => 'Ketua TP PKK Kota Surabaya',
                'rating' => 5,
                'comment' => 'Terimakasih kepada Airlangga Travel sudah memfasilitasi kita, nyaman banget pelayanan sat-set. Semoga makin sukses untuk kedepannya',
                'avatar' => 'https://www.airlanggatravel.com/storage/testimonials/H1wodlVwF3Hi5tOkmmB9VeCB2dm1PzVs7HjDJ9Hb.png',
                'package_name' => 'Airlangga Travel',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['client_name' => $testimonial['client_name'], 'package_name' => $testimonial['package_name']],
                $testimonial
            );
        }

        // 8. Documentation Galleries
        $galleries = [
            ['title' => null, 'image_url' => 'https://www.airlanggatravel.com/storage/galleries/yuqS8FsATuCJ2UVpLkO6d20xsDU9MOJqaZCwYTbe.jpg', 'sort_order' => 1, 'is_active' => true],
            ['title' => null, 'image_url' => 'https://www.airlanggatravel.com/storage/galleries/TC0tObsEaQhd5dDd9TzBhEHIKDJaHZEGwtxPTMa5.jpg', 'sort_order' => 2, 'is_active' => true],
            ['title' => null, 'image_url' => 'https://www.airlanggatravel.com/storage/galleries/cFDfaEhQdYLdHJKBVicbZHiIZb9dxSj3znR0NXtt.jpg', 'sort_order' => 3, 'is_active' => true],
            ['title' => null, 'image_url' => 'https://www.airlanggatravel.com/storage/galleries/KrQ8Lm9pn9ltjBK8Df5D7wIKxQ5LQsZZDmEn1bIq.jpg', 'sort_order' => 4, 'is_active' => true],
            ['title' => null, 'image_url' => 'https://www.airlanggatravel.com/storage/galleries/uxmnPMESzUOlc5NbGVKuH4CQFkz91FKILC9zfiw9.jpg', 'sort_order' => 5, 'is_active' => true],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(
                ['image_url' => $gallery['image_url']],
                $gallery
            );
        }

        // 9. Partners
        $partners = [
            ['name' => 'Universitas Airlangga', 'logo_url' => 'https://www.airlanggatravel.com/storage/partners/jPQG7dP9d71kqjUXKcA75wTFldzbajiCZ0YTUWBX.png', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'UIN Maulana Malik Ibrahim Malang', 'logo_url' => 'https://www.airlanggatravel.com/storage/partners/1cTvMelhw5lXEnJdjMdMzihpfnXmTVdFdDagmIjU.png', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'UIN Sunan Ampel Surabaya', 'logo_url' => 'https://www.airlanggatravel.com/storage/partners/2HOaOyNlEOrECU3NFMvbLIPH5LmVE3G8tMnYKPJQ.png', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'PELINDO', 'logo_url' => 'https://www.airlanggatravel.com/storage/partners/LwQdJB9swCxYv32VDrJOpbGYx1RiMpOyDH3X8kW8.png', 'sort_order' => 4, 'is_active' => true],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(
                ['name' => $partner['name']],
                $partner
            );
        }

        // 10. Ensure baseline SiteSettings keys exist without overwriting valid values
        $defaults = [
            'site_name' => 'Airlangga Travel & Tour Agency',
            'site_tagline' => 'Solusi Perjalanan Wisata, Umrah & Tiket Terpercaya #1',
            'whatsapp_number' => '6281233020117',
            'phone' => '(031) 8945-1234',
            'email' => 'info@airlanggatravel.com',
            'address' => 'Plaza Unair Kampus C, Mulyorejo, Kec. Mulyorejo, Surabaya, Jawa Timur 60115',
            'years_experience' => '15+',
            'happy_customers' => '25.000+',
            'destinations' => '150+',
            'certified_agency' => 'Izin Resmi Kemenag & ASITA',
            'about_company' => 'Airlangga Travel berdiri sejak tahun 2011 sebagai penyedia layanan tour & travel terkemuka di Indonesia. Kami melayani ribuan wisatawan domestik, mancanegara, serta jamaah ibadah Umrah & Hajj Plus dengan standar pelayanan profesional bintang lima.',
            'vision' => 'Menjadi perusahaan tour, travel, tiket, dan penyelenggara Umrah terpercaya yang memberikan kemudahan, keamanan, dan kebahagiaan bagi setiap pelanggan.',
            'mission' => 'Memberikan layanan perjalanan berkualitas tinggi, jaringan kemitraan maskapai & hotel terbaik, transaksi cepat via WhatsApp, serta pendampingan 24 jam.',
            'footer_whatsapp_display' => '0812-3302-0117',
            'whatsapp_message' => 'Halo Airlangga Travel, saya ingin konsultasi paket wisata',
            'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=Plaza+Unair+Kampus+C+Mulyorejo+Surabaya',
            'footer_company_name' => 'PT. Airlangga Global Traveling',
            'footer_parent_company' => 'PT Dharma Putra Airlangga',
            'footer_parent_url' => 'https://dpacorp.id',
            'footer_description' => 'Solusi perjalanan tour domestik, internasional, penyelenggara resmi Umrah & Hajj Plus, tiket & sewa armada terpercaya di Indonesia.',
            'instagram_username' => '@airlanggatravel_',
            'instagram_url' => 'https://www.instagram.com/airlanggatravel_/',
            'footer_legality_1' => '✓ Izin PPIU Kemenag No. 420/2021',
            'footer_legality_2' => '✓ Anggota Resmi ASITA',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
