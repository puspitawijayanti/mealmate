<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use App\Services\ShoppingListGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    // Foto resep di resources/images
    private const RECIPE_PHOTOS = [
        'Nasi Goreng Kampung' => 'Nasi-Goreng-Kampung.jpg',
        'Ayam Geprek Sambal Bawang' => 'ayam-geprek-sambal-bawang.jpg',
        'Sayur Asem Jakarta' => 'Sayur-asem.jpg',
        'Soto Ayam Lamongan' => 'Soto-Ayam-Lamongan.jpg',
        'Oatmeal Pisang Madu' => 'Oatmel-Pisang-Madu.jpg',
        'Roti Telur Keju' => 'Roti-telur-keju.jpg',
        'Tumis Kangkung Terasi' => 'Kangkung.jpg',
        'Tempe Mendoan' => 'Mendoan.jpg',
        'Es Teh Lemon' => 'Lemon-Tea.jpg',
        'Puding Coklat Susu' => 'Puding-coklat.jpg',
        'Capcay Kuah Seafood' => 'Capcay-Kuah-Seafood.jpg',
        'Mie Goreng Jawa' => 'Mie-Goreng-Jawa.jpg',
        'Smoothie Bowl Buah Naga' => 'Smoothies-buah-naga.jpg',
        'Salad Sayur Wijen' => 'Salad-Sayur-Wijen.jpg',
        'Pisang Goreng Kremes' => 'Pisang-Goreng-Kremes.jpg',
        'Rendang Daging Sapi' => 'Rendang.jpg',
        'Bubur Ayam Kampus' => 'Bubur-Ayam-Kampus.jpg',
        'Pecel Sayur Madiun' => 'Nasi-pecel.jpg',
        'Klepon Gula Merah' => 'Klepon-Gula-Merah.jpg',
        'Ayam Bakar Kecap' => 'Ayam-Bakar-Kecap.jpg',
        'Wedang Jahe Serai' => 'Jahe.jpg',
        'Sop Iga Sapi' => 'Sop-iga-sapi.jpg',
        'Nasi Uduk Betawi' => 'Nasi-uduk.jpg',
        'Cumi Saus Padang' => 'Cumi.jpg',
        'Cireng Bumbu Rujak' => 'Cireng.jpg',
        'Pepes Tahu Jamur' => 'Pepes-tahu-telur.jpg',
        'Es Kopi Susu Gula Aren' => 'Es-Kopi-Susu-Gula-Aren.jpg',
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        mt_srand(2026);

        $categories = $this->seedCategories();
        $users = $this->seedUsers();
        $recipes = $this->seedRecipes($users, $categories);

        $this->seedMealPlans($users['demo'], $recipes, weeksBack: 1, weeksAhead: 1);
        foreach ($users['others'] as $user) {
            $this->seedMealPlans($user, $recipes, weeksBack: 1, weeksAhead: 1, density: 0.6);
        }

        // Pantry diisi dulu agar daftar belanja hanya berisi bahan yang kurang
        foreach ([$users['demo'], ...$users['others']] as $user) {
            $this->seedPantry($user);
            $this->seedShopping($user);
        }
        $this->seedExpenses($users['demo'], intensity: 1.0);
        foreach ($users['others'] as $user) {
            $this->seedExpenses($user, intensity: 0.4);
        }
    }

    private function seedCategories(): array
    {
        $rows = [
            ['Sarapan', 'egg-fried', '#f59e0b', 'Menu pagi yang cepat dan mengenyangkan.'],
            ['Makanan Utama', 'fire', '#ef4444', 'Menu makan siang dan makan malam.'],
            ['Sup & Berkuah', 'droplet', '#0ea5e9', 'Soto, sop, dan masakan berkuah hangat.'],
            ['Sayuran', 'tree', '#22c55e', 'Tumisan dan olahan sayur.'],
            ['Sehat & Diet', 'heart-pulse', '#14b8a6', 'Menu rendah kalori dan kaya serat.'],
            ['Camilan', 'cookie', '#8b5cf6', 'Gorengan dan camilan teman belajar.'],
            ['Minuman', 'cup-straw', '#06b6d4', 'Minuman segar maupun hangat.'],
            ['Dessert', 'cake2', '#ec4899', 'Puding, kue, dan makanan penutup.'],
            ['Seafood', 'water', '#3b82f6', 'Olahan udang, ikan, dan cumi.'],
        ];

        $categories = [];
        foreach ($rows as [$name, $icon, $color, $description]) {
            $categories[$name] = Category::create(compact('name', 'icon', 'color', 'description'));
        }

        return $categories;
    }

    private function seedUsers(): array
    {
        $admin = User::create([
            'name' => 'Admin MealMate',
            'email' => 'admin@mealmate.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'monthly_budget' => 2000000,
        ]);
        $admin->forceFill(['created_at' => now()->subMonths(6)])->save();

        $demo = User::create([
            'name' => 'Rina Aulia',
            'email' => 'user@mealmate.test',
            'password' => 'password',
            'role' => User::ROLE_USER,
            'monthly_budget' => 1500000,
        ]);
        $demo->forceFill(['created_at' => now()->subMonths(5)->subDays(3)])->save();

        $others = collect([
            ['Budi Santoso', 'budi@mealmate.test', 1200000, 5],
            ['Dewi Lestari', 'dewi@mealmate.test', 1000000, 4],
            ['Fajar Nugroho', 'fajar@mealmate.test', null, 3],
            ['Siti Rahmawati', 'siti@mealmate.test', 900000, 2],
            ['Andi Pratama', 'andi@mealmate.test', 1300000, 1],
            ['Nadia Putri', 'nadia@mealmate.test', 800000, 0],
        ])->map(function (array $row) {
            [$name, $email, $budget, $monthsAgo] = $row;
            $user = User::create(['name' => $name, 'email' => $email, 'password' => 'password', 'role' => User::ROLE_USER, 'monthly_budget' => $budget]);
            $user->forceFill(['created_at' => now()->subMonths($monthsAgo)->subDays(mt_rand(0, 20))])->save();

            return $user;
        })->all();

        return ['admin' => $admin, 'demo' => $demo, 'others' => $others];
    }

    private function seedRecipes(array $users, array $categories): array
    {
        [$budi, $dewi, $fajar, $siti, $andi, $nadia] = $users['others'];

        // [pemilik, kategori, nama, deskripsi, menit, porsi, kalori, kesulitan, publik, bahan[], langkah[]]
        $data = [
            [$users['demo'], 'Makanan Utama', 'Nasi Goreng Kampung', 'Nasi goreng sederhana ala rumahan dengan telur dan cabai rawit.', 20, 2, 550, 'mudah', true,
                [['Nasi putih', 400, 'gram', 6000], ['Telur ayam', 2, 'butir', 4000], ['Bawang merah', 4, 'siung', 2000], ['Bawang putih', 2, 'siung', 1000], ['Cabai rawit', 5, 'buah', 1500], ['Kecap manis', 2, 'sdm', 1500], ['Minyak goreng', 2, 'sdm', 1000]],
                ['Haluskan bawang merah, bawang putih, dan cabai rawit.', 'Tumis bumbu halus hingga harum.', 'Masukkan telur, orak-arik sebentar.', 'Tambahkan nasi dan kecap manis, aduk rata dengan api besar.', 'Koreksi rasa lalu sajikan selagi hangat.']],
            [$users['demo'], 'Makanan Utama', 'Ayam Geprek Sambal Bawang', 'Ayam goreng tepung renyah yang digeprek dengan sambal bawang pedas.', 35, 2, 650, 'sedang', true,
                [['Dada ayam', 500, 'gram', 22000], ['Tepung bumbu', 1, 'bungkus', 5000], ['Cabai rawit', 15, 'buah', 4000], ['Bawang putih', 4, 'siung', 2000], ['Minyak goreng', 250, 'ml', 5000], ['Nasi putih', 400, 'gram', 6000]],
                ['Potong dada ayam, balut dengan tepung bumbu basah lalu kering.', 'Goreng ayam hingga keemasan dan renyah.', 'Ulek cabai rawit dan bawang putih, siram minyak panas.', 'Geprek ayam di atas sambal, sajikan dengan nasi.']],
            [$users['demo'], 'Sup & Berkuah', 'Sayur Asem Jakarta', 'Sayur berkuah segar asam manis, cocok untuk makan siang.', 40, 4, 180, 'mudah', true,
                [['Labu siam', 1, 'buah', 3000], ['Jagung manis', 1, 'buah', 4000], ['Kacang panjang', 1, 'ikat', 3000], ['Melinjo', 50, 'gram', 3000], ['Asam jawa', 2, 'sdm', 1500], ['Gula merah', 1, 'sdm', 1000], ['Bumbu sayur asem', 1, 'bungkus', 3000]],
                ['Rebus air bersama bumbu sayur asem.', 'Masukkan jagung dan melinjo, masak hingga setengah matang.', 'Tambahkan labu siam dan kacang panjang.', 'Bumbui dengan asam jawa dan gula merah, masak hingga matang.']],
            [$users['demo'], 'Sup & Berkuah', 'Soto Ayam Lamongan', 'Soto kuning dengan taburan koya gurih khas Lamongan.', 60, 4, 320, 'sedang', false,
                [['Ayam kampung', 500, 'gram', 35000], ['Soun', 1, 'bungkus', 4000], ['Tauge', 100, 'gram', 2000], ['Telur ayam', 4, 'butir', 8000], ['Kunyit', 2, 'ruas', 1000], ['Daun jeruk', 3, 'lembar', 500], ['Koya', 2, 'sdm', 3000], ['Seledri', 1, 'ikat', 1500]],
                ['Rebus ayam hingga empuk, angkat dan suwir dagingnya.', 'Tumis bumbu kuning bersama daun jeruk, masukkan ke kaldu.', 'Rebus telur dan seduh soun.', 'Tata soun, tauge, ayam suwir, dan telur di mangkuk.', 'Siram kuah panas, taburi koya dan seledri.']],
            [$users['demo'], 'Sarapan', 'Oatmeal Pisang Madu', 'Sarapan praktis tinggi serat, siap dalam 10 menit.', 10, 1, 300, 'mudah', true,
                [['Oat', 50, 'gram', 4000], ['Susu UHT', 200, 'ml', 5000], ['Pisang', 1, 'buah', 2000], ['Madu', 1, 'sdm', 2000]],
                ['Masak oat bersama susu dengan api kecil sambil diaduk.', 'Tuang ke mangkuk, beri potongan pisang.', 'Siram dengan madu dan sajikan.']],
            [$users['demo'], 'Sarapan', 'Roti Telur Keju', 'Roti tawar isi telur dan keju leleh, favorit anak kos.', 15, 2, 380, 'mudah', false,
                [['Roti tawar', 4, 'lembar', 5000], ['Telur ayam', 2, 'butir', 4000], ['Keju cheddar', 40, 'gram', 6000], ['Margarin', 1, 'sdm', 1000]],
                ['Kocok telur lalu dadar tipis.', 'Olesi roti dengan margarin.', 'Isi roti dengan telur dadar dan keju parut.', 'Panggang di teflon hingga keju meleleh.']],
            [$users['demo'], 'Sayuran', 'Tumis Kangkung Terasi', 'Tumisan kangkung cepat dengan aroma terasi yang menggoda.', 15, 2, 120, 'mudah', true,
                [['Kangkung', 2, 'ikat', 6000], ['Bawang merah', 4, 'siung', 2000], ['Bawang putih', 3, 'siung', 1500], ['Cabai merah', 3, 'buah', 2000], ['Terasi', 1, 'sdt', 1000], ['Saus tiram', 1, 'sdm', 1500]],
                ['Petik dan cuci bersih kangkung.', 'Tumis bawang, cabai, dan terasi hingga harum.', 'Masukkan kangkung dan saus tiram, masak cepat dengan api besar.']],
            [$users['demo'], 'Camilan', 'Tempe Mendoan', 'Tempe tipis berbalut adonan tepung berbumbu, digoreng setengah matang.', 25, 3, 280, 'mudah', true,
                [['Tempe', 1, 'papan', 6000], ['Tepung terigu', 100, 'gram', 2000], ['Daun bawang', 2, 'batang', 1500], ['Ketumbar bubuk', 1, 'sdt', 500], ['Minyak goreng', 200, 'ml', 4000]],
                ['Iris tempe tipis-tipis.', 'Buat adonan tepung, ketumbar, garam, dan daun bawang.', 'Celupkan tempe ke adonan.', 'Goreng sebentar hingga setengah matang, sajikan dengan kecap cabai.']],
            [$budi, 'Minuman', 'Es Teh Lemon', 'Minuman segar untuk menemani makan siang.', 5, 2, 90, 'mudah', true,
                [['Teh celup', 2, 'buah', 1000], ['Lemon', 1, 'buah', 4000], ['Gula pasir', 3, 'sdm', 1500], ['Es batu', 1, 'bungkus', 2000]],
                ['Seduh teh dengan air panas dan gula.', 'Peras lemon ke dalam teh.', 'Tuang ke gelas berisi es batu.']],
            [$budi, 'Dessert', 'Puding Coklat Susu', 'Puding lembut rasa coklat susu, bisa untuk stok seminggu.', 30, 6, 200, 'mudah', true,
                [['Agar-agar coklat', 1, 'bungkus', 5000], ['Susu UHT', 500, 'ml', 11000], ['Gula pasir', 100, 'gram', 2000], ['Coklat bubuk', 2, 'sdm', 3000]],
                ['Campur semua bahan dalam panci.', 'Masak sambil diaduk hingga mendidih.', 'Tuang ke cetakan, dinginkan di kulkas.']],
            [$budi, 'Seafood', 'Capcay Kuah Seafood', 'Capcay sayur berkuah dengan udang dan bakso ikan.', 30, 3, 250, 'sedang', true,
                [['Udang', 200, 'gram', 20000], ['Bakso ikan', 10, 'buah', 8000], ['Sawi hijau', 1, 'ikat', 3000], ['Wortel', 1, 'buah', 2000], ['Kembang kol', 150, 'gram', 4000], ['Bawang putih', 3, 'siung', 1500], ['Saus tiram', 2, 'sdm', 2000]],
                ['Tumis bawang putih hingga harum.', 'Masukkan udang dan bakso ikan, aduk hingga berubah warna.', 'Tambahkan air, wortel, dan kembang kol.', 'Masukkan sawi dan saus tiram, masak sebentar.']],
            [$users['demo'], 'Makanan Utama', 'Mie Goreng Jawa', 'Mie goreng manis gurih dengan sayuran dan telur.', 25, 2, 600, 'mudah', false,
                [['Mie telur', 200, 'gram', 6000], ['Telur ayam', 2, 'butir', 4000], ['Kol', 100, 'gram', 2000], ['Sawi hijau', 1, 'ikat', 3000], ['Kecap manis', 3, 'sdm', 2000], ['Bawang putih', 3, 'siung', 1500]],
                ['Rebus mie hingga setengah matang, tiriskan.', 'Tumis bawang putih, masukkan telur dan orak-arik.', 'Tambahkan kol, sawi, dan mie.', 'Bumbui kecap manis, aduk rata hingga matang.']],
            [$users['demo'], 'Sehat & Diet', 'Smoothie Bowl Buah Naga', 'Sarapan segar penuh warna dengan topping granola.', 10, 1, 250, 'mudah', true,
                [['Buah naga', 1, 'buah', 8000], ['Pisang', 1, 'buah', 2000], ['Yoghurt', 100, 'gram', 6000], ['Granola', 30, 'gram', 5000]],
                ['Blender buah naga, pisang beku, dan yoghurt hingga kental.', 'Tuang ke mangkuk.', 'Beri topping granola dan potongan buah.']],
            [$dewi, 'Sehat & Diet', 'Salad Sayur Wijen', 'Salad renyah dengan dressing wijen ala Jepang.', 15, 2, 180, 'mudah', true,
                [['Selada', 1, 'ikat', 5000], ['Tomat', 2, 'buah', 3000], ['Timun', 1, 'buah', 2000], ['Jagung manis', 100, 'gram', 4000], ['Saus wijen', 3, 'sdm', 6000]],
                ['Cuci dan potong semua sayuran.', 'Rebus jagung sebentar.', 'Campur sayuran, siram saus wijen sebelum disajikan.']],
            [$users['admin'], 'Camilan', 'Pisang Goreng Kremes', 'Pisang goreng dengan kremesan renyah di luar, lembut di dalam.', 20, 4, 320, 'mudah', true,
                [['Pisang kepok', 6, 'buah', 9000], ['Tepung beras', 100, 'gram', 2500], ['Tepung terigu', 50, 'gram', 1000], ['Gula pasir', 2, 'sdm', 1000], ['Minyak goreng', 300, 'ml', 6000]],
                ['Buat adonan encer dari tepung beras, terigu, gula, dan air.', 'Celupkan pisang ke adonan.', 'Goreng sambil disiram adonan agar berkremes.', 'Angkat saat kuning keemasan.']],
            [$budi, 'Makanan Utama', 'Rendang Daging Sapi', 'Rendang Padang dimasak perlahan hingga bumbu meresap dan kering.', 180, 6, 480, 'sulit', true,
                [['Daging sapi', 1000, 'gram', 130000], ['Kelapa parut', 2, 'butir', 20000], ['Bumbu rendang', 1, 'bungkus', 6000], ['Cabai merah', 10, 'buah', 5000], ['Serai', 2, 'batang', 1000], ['Daun jeruk', 4, 'lembar', 500], ['Lengkuas', 1, 'ruas', 1000]],
                ['Potong daging melawan serat, sekitar 4 cm.', 'Peras kelapa parut menjadi santan kental.', 'Masak santan bersama bumbu rendang, cabai, serai, daun jeruk, dan lengkuas.', 'Masukkan daging, masak dengan api kecil sambil sesekali diaduk.', 'Lanjutkan hingga santan mengering dan bumbu berwarna coklat gelap.']],
            [$budi, 'Sarapan', 'Bubur Ayam Kampus', 'Bubur nasi gurih dengan suwiran ayam, cakwe, dan kerupuk.', 45, 3, 350, 'sedang', true,
                [['Beras', 150, 'gram', 2500], ['Dada ayam', 250, 'gram', 11000], ['Cakwe', 2, 'buah', 4000], ['Kecap asin', 1, 'sdm', 1000], ['Daun bawang', 2, 'batang', 1500], ['Bawang goreng', 2, 'sdm', 2000], ['Kerupuk', 1, 'bungkus', 3000]],
                ['Masak beras dengan banyak air dan sedikit garam hingga menjadi bubur.', 'Rebus ayam, lalu suwir dagingnya.', 'Tuang bubur ke mangkuk, beri kecap asin.', 'Taburi ayam suwir, cakwe, daun bawang, bawang goreng, dan kerupuk.']],
            [$dewi, 'Sayuran', 'Pecel Sayur Madiun', 'Aneka sayur rebus disiram sambal kacang pedas manis.', 25, 3, 290, 'mudah', true,
                [['Bayam', 1, 'ikat', 3000], ['Kacang panjang', 1, 'ikat', 3000], ['Tauge', 100, 'gram', 2000], ['Kol', 100, 'gram', 2000], ['Bumbu pecel', 150, 'gram', 10000], ['Rempeyek', 1, 'bungkus', 6000]],
                ['Rebus semua sayuran secara terpisah, tiriskan.', 'Larutkan bumbu pecel dengan air hangat.', 'Tata sayuran di piring, siram sambal pecel.', 'Sajikan bersama rempeyek.']],
            [$dewi, 'Dessert', 'Klepon Gula Merah', 'Bola ketan pandan berisi gula merah cair, dibalur kelapa parut.', 40, 4, 220, 'sedang', true,
                [['Tepung ketan', 250, 'gram', 6000], ['Gula merah', 100, 'gram', 3000], ['Kelapa parut', 1, 'butir', 10000], ['Daun pandan', 5, 'lembar', 1000]],
                ['Blender daun pandan dengan air, saring airnya.', 'Uleni tepung ketan dengan air pandan hingga kalis.', 'Isi adonan dengan potongan gula merah, bulatkan.', 'Rebus hingga mengapung, lalu gulingkan di kelapa parut.']],
            [$fajar, 'Makanan Utama', 'Ayam Bakar Kecap', 'Ayam bakar manis gurih dengan olesan kecap dan bumbu kuning.', 60, 4, 420, 'sedang', true,
                [['Ayam potong', 1, 'ekor', 40000], ['Kecap manis', 5, 'sdm', 3000], ['Bawang merah', 6, 'siung', 3000], ['Bawang putih', 4, 'siung', 2000], ['Kunyit', 2, 'ruas', 1000], ['Jeruk nipis', 1, 'buah', 1000]],
                ['Lumuri ayam dengan jeruk nipis, diamkan 10 menit.', 'Ungkep ayam dengan bumbu halus hingga air menyusut.', 'Olesi ayam dengan kecap manis.', 'Bakar di teflon atau arang sambil dibolak-balik.']],
            [$fajar, 'Minuman', 'Wedang Jahe Serai', 'Minuman hangat penghangat badan saat musim hujan.', 15, 2, 80, 'mudah', false,
                [['Jahe', 2, 'ruas', 2000], ['Serai', 2, 'batang', 1000], ['Gula merah', 50, 'gram', 1500], ['Daun pandan', 2, 'lembar', 500]],
                ['Bakar jahe sebentar lalu geprek.', 'Rebus jahe, serai, pandan, dan gula merah hingga mendidih.', 'Saring dan sajikan hangat.']],
            [$siti, 'Sup & Berkuah', 'Sop Iga Sapi', 'Sop bening iga sapi dengan wortel dan kentang, kaldunya kaya rasa.', 120, 4, 450, 'sulit', true,
                [['Iga sapi', 750, 'gram', 90000], ['Wortel', 2, 'buah', 4000], ['Kentang', 3, 'buah', 6000], ['Bawang putih', 4, 'siung', 2000], ['Seledri', 1, 'ikat', 1500], ['Daun bawang', 2, 'batang', 1500], ['Pala bubuk', 1, 'sdt', 1000]],
                ['Rebus iga, buang air rebusan pertama.', 'Rebus kembali iga dengan air baru hingga empuk.', 'Tumis bawang putih, masukkan ke kaldu bersama pala.', 'Tambahkan wortel dan kentang, masak hingga lunak.', 'Taburi seledri dan daun bawang.']],
            [$siti, 'Sarapan', 'Nasi Uduk Betawi', 'Nasi gurih dimasak dengan santan dan rempah, lengkap dengan telur balado.', 50, 3, 520, 'sedang', false,
                [['Beras', 300, 'gram', 5000], ['Kelapa parut', 1, 'butir', 10000], ['Serai', 1, 'batang', 500], ['Daun salam', 3, 'lembar', 500], ['Telur ayam', 3, 'butir', 6000], ['Cabai merah', 5, 'buah', 2500], ['Bawang goreng', 2, 'sdm', 2000]],
                ['Masak beras dengan santan, serai, dan daun salam.', 'Rebus telur, kupas, lalu goreng sebentar.', 'Masak telur dengan sambal balado cabai merah.', 'Sajikan nasi uduk dengan telur balado dan bawang goreng.']],
            [$andi, 'Seafood', 'Cumi Saus Padang', 'Cumi empuk dalam saus padang pedas manis yang kental.', 30, 3, 310, 'sedang', true,
                [['Cumi', 400, 'gram', 32000], ['Saus tomat', 3, 'sdm', 2000], ['Saus sambal', 3, 'sdm', 2000], ['Bawang bombay', 1, 'buah', 3000], ['Cabai merah', 5, 'buah', 2500], ['Daun bawang', 2, 'batang', 1500]],
                ['Bersihkan cumi, potong cincin.', 'Tumis bawang bombay dan cabai merah hingga layu.', 'Masukkan saus tomat, saus sambal, dan sedikit air.', 'Tambahkan cumi, masak sebentar agar tetap empuk.', 'Taburi daun bawang.']],
            [$andi, 'Camilan', 'Cireng Bumbu Rujak', 'Aci goreng kenyal dengan cocolan bumbu rujak pedas manis.', 30, 4, 260, 'mudah', true,
                [['Tepung tapioka', 250, 'gram', 4000], ['Tepung terigu', 50, 'gram', 1000], ['Bawang putih', 2, 'siung', 1000], ['Gula merah', 50, 'gram', 1500], ['Cabai rawit', 5, 'buah', 1500], ['Minyak goreng', 250, 'ml', 5000]],
                ['Campur tapioka, terigu, bawang putih halus, dan air panas.', 'Bentuk adonan pipih.', 'Goreng hingga mengembang dan renyah.', 'Ulek gula merah dan cabai rawit untuk bumbu rujak.']],
            [$nadia, 'Sehat & Diet', 'Pepes Tahu Jamur', 'Pepes kukus rendah minyak dengan tahu, jamur, dan kemangi.', 40, 3, 160, 'mudah', false,
                [['Tahu putih', 4, 'buah', 4000], ['Jamur tiram', 150, 'gram', 5000], ['Kemangi', 1, 'ikat', 2000], ['Bawang merah', 4, 'siung', 2000], ['Cabai merah', 3, 'buah', 1500], ['Daun pisang', 5, 'lembar', 2000]],
                ['Hancurkan tahu, campur dengan jamur dan bumbu halus.', 'Tambahkan daun kemangi.', 'Bungkus dengan daun pisang.', 'Kukus selama 30 menit, lalu bakar sebentar jika suka.']],
            [$nadia, 'Minuman', 'Es Kopi Susu Gula Aren', 'Kopi susu kekinian ala kafe, lebih hemat dibuat sendiri.', 10, 2, 180, 'mudah', true,
                [['Kopi bubuk', 2, 'sdm', 3000], ['Susu UHT', 300, 'ml', 7000], ['Gula aren cair', 3, 'sdm', 3000], ['Es batu', 1, 'bungkus', 2000]],
                ['Seduh kopi dengan sedikit air panas.', 'Tuang gula aren ke gelas berisi es batu.', 'Tambahkan susu, lalu tuang kopi di atasnya.']],
        ];

        $recipes = [];
        foreach ($data as [$owner, $cat, $name, $desc, $time, $servings, $kcal, $difficulty, $public, $ingredients, $steps]) {
            $recipe = $owner->recipes()->create([
                'category_id' => $categories[$cat]->id,
                'name' => $name,
                'description' => $desc,
                'instructions' => implode("\n", $steps),
                'prep_time' => $time,
                'servings' => $servings,
                'calories' => $kcal,
                'difficulty' => $difficulty,
                'is_public' => $public,
            ]);

            $recipe->ingredients()->createMany(array_map(fn ($i) => [
                'name' => $i[0], 'quantity' => $i[1], 'unit' => $i[2], 'price' => $i[3],
            ], $ingredients));

            $recipe->recalculateCost();
            $this->attachPhoto($recipe);
            $recipes[$name] = $recipe;
        }

        return $recipes;
    }

    private function attachPhoto(Recipe $recipe): void
    {
        $file = self::RECIPE_PHOTOS[$recipe->name] ?? null;
        $source = $file ? resource_path('images/'.$file) : null;

        if (! $source || ! is_file($source)) {
            return;
        }

        $path = 'recipes/'.Str::slug($recipe->name).'.'.pathinfo($source, PATHINFO_EXTENSION);
        Storage::disk('public')->put($path, file_get_contents($source));
        $recipe->update(['image' => $path]);
    }

    private function seedMealPlans(User $user, array $recipes, int $weeksBack, int $weeksAhead, float $density = 1.0): void
    {
        $available = collect($recipes)->filter(fn (Recipe $r) => $r->is_public || $r->user_id === $user->id);

        $pools = [
            'sarapan' => $available->filter(fn ($r) => in_array($r->category->name, ['Sarapan', 'Sehat & Diet'])),
            'makan_siang' => $available->filter(fn ($r) => in_array($r->category->name, ['Makanan Utama', 'Sup & Berkuah', 'Seafood', 'Sayuran'])),
            'makan_malam' => $available->filter(fn ($r) => in_array($r->category->name, ['Makanan Utama', 'Sup & Berkuah', 'Seafood', 'Sayuran', 'Sehat & Diet'])),
            'camilan' => $available->filter(fn ($r) => in_array($r->category->name, ['Camilan', 'Dessert', 'Minuman'])),
        ];

        $notes = ['Masak lebih banyak untuk bekal kuliah', 'Makan bareng teman kos', 'Pakai sisa bahan kemarin', 'Kurangi pedasnya', 'Siapkan bahan dari malam sebelumnya'];

        $start = now()->startOfWeek()->subWeeks($weeksBack);
        $end = now()->endOfWeek()->addWeeks($weeksAhead);

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            foreach ($pools as $type => $pool) {
                $chance = ($type === 'camilan' ? 0.35 : 0.85) * $density;
                // Minggu depan baru sebagian direncanakan
                if ($date->gt(now()->endOfWeek())) {
                    $chance *= 0.5;
                }
                if ($pool->isEmpty() || mt_rand(1, 100) > $chance * 100) {
                    continue;
                }

                $recipe = $pool->values()[mt_rand(0, $pool->count() - 1)];

                $user->mealPlans()->create([
                    'recipe_id' => $recipe->id,
                    'plan_date' => $date->toDateString(),
                    'meal_type' => $type,
                    'servings' => min($recipe->servings, mt_rand(1, 2)),
                    'notes' => mt_rand(1, 100) <= 12 ? $notes[array_rand($notes)] : null,
                    'is_done' => $date->lt(today()) ? mt_rand(1, 100) <= 85 : ($date->isToday() && $type === 'sarapan'),
                ]);
            }
        }
    }

    private function seedPantry(User $user): void
    {
        // [nama, satuan, jumlah min, maks, kelipatan, stok minimum, lokasi, kedaluwarsa (hari)]
        $pool = [
            ['Beras', 'kg', 1, 5, 1, 1, 'Lemari penyimpanan', null],
            ['Telur ayam', 'butir', 2, 12, 1, 4, 'Kulkas', [5, 20]],
            ['Minyak goreng', 'liter', 1, 4, 0.5, 1, 'Rak dapur', [60, 180]],
            ['Bawang merah', 'gram', 1, 6, 50, 100, 'Rak dapur', [10, 30]],
            ['Bawang putih', 'gram', 1, 4, 50, 50, 'Rak dapur', [10, 30]],
            ['Kecap manis', 'botol', 1, 2, 1, 0, 'Rak dapur', [90, 300]],
            ['Gula pasir', 'kg', 1, 2, 0.5, 0.5, 'Lemari penyimpanan', null],
            ['Susu UHT', 'ml', 1, 4, 250, 250, 'Kulkas', [-2, 30]],
            ['Mie telur', 'bungkus', 1, 3, 1, 1, 'Lemari penyimpanan', [30, 120]],
            ['Dada ayam', 'gram', 1, 4, 250, 0, 'Freezer', [10, 40]],
            ['Tahu putih', 'buah', 2, 8, 1, 0, 'Kulkas', [-3, 6]],
            ['Roti tawar', 'bungkus', 1, 1, 1, 0, 'Rak dapur', [-1, 5]],
            ['Tepung terigu', 'gram', 1, 4, 250, 250, 'Lemari penyimpanan', [60, 200]],
            ['Kopi bubuk', 'sachet', 2, 10, 1, 3, 'Rak dapur', [60, 200]],
            ['Kangkung', 'ikat', 1, 2, 1, 0, 'Kulkas', [-2, 3]],
            ['Pisang', 'buah', 2, 6, 1, 0, 'Rak dapur', [1, 6]],
        ];

        $picked = collect($pool)->shuffle(mt_rand())->take(mt_rand(9, 13));

        foreach ($picked as [$name, $unit, $min, $max, $step, $minimum, $location, $expiry]) {
            $user->pantryItems()->create([
                'name' => $name,
                'unit' => $unit,
                'quantity' => mt_rand($min, $max) * $step,
                'minimum_stock' => $minimum,
                'location' => $location,
                'expiry_date' => $expiry ? today()->addDays(mt_rand(...$expiry))->toDateString() : null,
                'notes' => mt_rand(1, 100) <= 20 ? 'Beli di pasar dekat kos' : null,
            ]);
        }
    }

    private function seedShopping(User $user): void
    {
        $generator = app(ShoppingListGenerator::class);

        // Minggu lalu: semua sudah dibeli
        $lastWeek = now()->startOfWeek()->subWeek();
        $generator->generate($user, $lastWeek);
        $user->shoppingItems()->where('week_start', $lastWeek->toDateString())
            ->update(['is_purchased' => true, 'purchased_at' => $lastWeek->copy()->addDay()]);

        // Minggu ini: sebagian sudah dibeli + satu item manual
        $thisWeek = now()->startOfWeek();
        $generator->generate($user, $thisWeek);
        $user->shoppingItems()->create([
            'week_start' => $thisWeek->toDateString(),
            'name' => 'Air mineral galon',
            'quantity' => 1,
            'unit' => 'galon',
            'estimated_price' => 20000,
            'note' => 'Isi ulang di depot dekat kos',
        ]);

        $user->shoppingItems()->where('week_start', $thisWeek->toDateString())->get()
            ->each(function ($item) use ($thisWeek) {
                if (mt_rand(1, 100) <= 45) {
                    $item->update(['is_purchased' => true, 'purchased_at' => $thisWeek->copy()->addHours(10)]);
                }
            });
    }

    private function seedExpenses(User $user, float $intensity): void
    {
        $outside = ['Makan siang di warteg', 'Bakso depan kampus', 'Nasi padang', 'Mie ayam', 'Pecel lele', 'Ayam bakar', 'Gado-gado'];
        $snacks = ['Kopi susu', 'Boba', 'Martabak manis', 'Gorengan', 'Es campur', 'Roti bakar', 'Cilok'];

        for ($week = 25; $week >= 0; $week--) {
            $weekStart = now()->startOfWeek()->subWeeks($week);

            if (mt_rand(1, 100) <= 90 * $intensity + 10) {
                $this->expense($user, $weekStart->copy()->addDays(mt_rand(0, 1)), 'Belanja mingguan di pasar', 'bahan_makanan', mt_rand(24, 44) * 5000);
            }

            $outsideCount = (int) round(mt_rand(1, 4) * $intensity);
            for ($i = 0; $i < $outsideCount; $i++) {
                $this->expense($user, $weekStart->copy()->addDays(mt_rand(0, 6)), $outside[array_rand($outside)], 'makan_di_luar', mt_rand(12, 45) * 1000);
            }

            $snackCount = (int) round(mt_rand(1, 3) * $intensity);
            for ($i = 0; $i < $snackCount; $i++) {
                $this->expense($user, $weekStart->copy()->addDays(mt_rand(0, 6)), $snacks[array_rand($snacks)], 'jajan', mt_rand(5, 28) * 1000);
            }

            if (mt_rand(1, 100) <= 20 * $intensity) {
                $this->expense($user, $weekStart->copy()->addDays(mt_rand(0, 6)), 'Gas LPG 3 kg', 'lainnya', 22000);
            }
        }
    }

    private function expense(User $user, Carbon $date, string $title, string $category, int $amount): void
    {
        if ($date->isFuture()) {
            return;
        }

        $user->expenses()->create([
            'title' => $title,
            'category' => $category,
            'amount' => $amount,
            'spent_at' => $date->toDateString(),
        ]);
    }
}
