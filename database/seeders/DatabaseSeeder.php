<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use App\Services\ShoppingListGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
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
            $this->seedMealPlans($user, $recipes, weeksBack: 1, weeksAhead: 0, density: 0.45);
        }

        $this->seedShopping($users['demo']);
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
        [$budi, $dewi] = $users['others'];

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
            $recipes[$name] = $recipe;
        }

        return $recipes;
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
                    'is_done' => $date->lt(today()) ? mt_rand(1, 100) <= 85 : ($date->isToday() && $type === 'sarapan'),
                ]);
            }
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
