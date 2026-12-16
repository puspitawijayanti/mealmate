<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MealMateTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@mealmate.test')->first();
        $this->user = User::where('email', 'user@mealmate.test')->first();
    }

    public function test_landing_and_auth_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('MealMate');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_register_login_and_logout(): void
    {
        $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@mealmate.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertSame(User::ROLE_USER, User::where('email', 'baru@mealmate.test')->value('role'));

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/login', ['email' => 'baru@mealmate.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'baru@mealmate.test', 'password' => 'rahasia123'])->assertRedirect(route('dashboard'));
    }

    public function test_user_pages_render(): void
    {
        $recipe = $this->user->recipes()->first();
        $plan = $this->user->mealPlans()->first();
        $item = $this->user->shoppingItems()->first();
        $expense = $this->user->expenses()->first();

        $this->actingAs($this->user);

        foreach ([
            route('dashboard'),
            route('recipes.index'),
            route('recipes.index', ['scope' => 'community', 'q' => 'ayam', 'sort' => 'cheapest']),
            route('recipes.create'),
            route('recipes.show', $recipe),
            route('recipes.edit', $recipe),
            route('meal-plans.index'),
            route('meal-plans.index', ['week' => now()->subWeek()->toDateString(), 'meal_type' => 'sarapan']),
            route('meal-plans.edit', $plan),
            route('shopping.index'),
            route('shopping.index', ['status' => 'pending', 'q' => 'a']),
            route('shopping.edit', $item),
            route('expenses.index'),
            route('expenses.index', ['category' => 'jajan', 'from' => now()->subMonth()->toDateString(), 'to' => now()->toDateString()]),
            route('expenses.create'),
            route('expenses.edit', $expense),
            route('reports.index'),
            route('profile.edit'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_pages_render_and_are_protected(): void
    {
        $this->actingAs($this->admin);

        foreach ([
            route('dashboard'),
            route('recipes.index', ['scope' => 'all']),
            route('admin.users.index'),
            route('admin.users.index', ['role' => 'user', 'q' => 'a']),
            route('admin.users.create'),
            route('admin.users.edit', $this->user),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', Category::first()),
            route('admin.reports.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($this->user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($this->user)->get(route('admin.categories.index'))->assertForbidden();
    }

    public function test_pdf_reports_are_generated(): void
    {
        $this->actingAs($this->user)
            ->get(route('reports.meal-plan', ['from' => now()->startOfWeek()->toDateString(), 'to' => now()->endOfWeek()->toDateString()]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($this->admin)->get(route('admin.reports.users'))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs($this->admin)->get(route('admin.reports.recipes', ['visibility' => 'public']))->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->actingAs($this->user)->get(route('reports.meal-plan', ['from' => '2026-12-10', 'to' => '2026-12-01']))->assertSessionHasErrors('to');
    }

    public function test_recipe_crud_with_ingredients_and_image(): void
    {
        Storage::fake('public');
        $this->actingAs($this->user);

        $response = $this->post(route('recipes.store'), [
            'name' => 'Telur Balado',
            'category_id' => Category::first()->id,
            'prep_time' => 20,
            'servings' => 2,
            'difficulty' => 'mudah',
            'is_public' => '1',
            'image' => UploadedFile::fake()->image('balado.jpg'),
            'ingredients' => [
                ['name' => 'Telur ayam', 'quantity' => 4, 'unit' => 'butir', 'price' => 8000],
                ['name' => '', 'quantity' => '', 'unit' => '', 'price' => ''],
                ['name' => 'Cabai merah', 'quantity' => 5, 'unit' => 'buah', 'price' => 3500],
            ],
        ]);

        $recipe = Recipe::where('name', 'Telur Balado')->firstOrFail();
        $response->assertRedirect(route('recipes.show', $recipe));
        $this->assertSame(11500, $recipe->estimated_cost);
        $this->assertCount(2, $recipe->ingredients);
        Storage::disk('public')->assertExists($recipe->image);

        $this->put(route('recipes.update', $recipe), [
            'name' => 'Telur Balado Pedas',
            'prep_time' => 25,
            'servings' => 2,
            'difficulty' => 'sedang',
            'ingredients' => [['name' => 'Telur ayam', 'quantity' => 6, 'unit' => 'butir', 'price' => 12000]],
        ])->assertRedirect(route('recipes.show', $recipe));
        $this->assertSame(12000, $recipe->fresh()->estimated_cost);

        $this->post(route('recipes.store'), ['name' => '', 'ingredients' => []])
            ->assertSessionHasErrors(['name', 'prep_time', 'servings', 'difficulty', 'ingredients']);

        $this->delete(route('recipes.destroy', $recipe))->assertRedirect(route('recipes.index'));
        $this->assertModelMissing($recipe);
    }

    public function test_user_cannot_modify_other_users_data(): void
    {
        $other = User::where('email', 'budi@mealmate.test')->first();
        $privateRecipe = $other->recipes()->create(['name' => 'Rahasia', 'prep_time' => 5, 'servings' => 1, 'difficulty' => 'mudah', 'is_public' => false]);
        $otherExpense = $other->expenses()->first();

        $this->actingAs($this->user);
        $this->get(route('recipes.show', $privateRecipe))->assertForbidden();
        $this->get(route('recipes.edit', $privateRecipe))->assertForbidden();
        $this->delete(route('recipes.destroy', $privateRecipe))->assertForbidden();
        $this->get(route('expenses.edit', $otherExpense))->assertForbidden();
        $this->delete(route('expenses.destroy', $otherExpense))->assertForbidden();

        // Resep pribadi orang lain tidak boleh dipakai di meal plan
        $this->post(route('meal-plans.store'), [
            'recipe_id' => $privateRecipe->id, 'plan_date' => today()->toDateString(), 'meal_type' => 'sarapan', 'servings' => 1,
        ])->assertSessionHasErrors('recipe_id');

        // Admin boleh memoderasi resep siapa pun
        $this->actingAs($this->admin)->get(route('recipes.edit', $privateRecipe))->assertOk();
    }

    public function test_meal_plan_shopping_and_expense_flow(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::where('name', 'Nasi Goreng Kampung')->first(); // publik, 2 porsi, Rp17.000
        $this->actingAs($user);

        $this->post(route('meal-plans.store'), [
            'recipe_id' => $recipe->id, 'plan_date' => now()->startOfWeek()->toDateString(), 'meal_type' => 'makan_malam', 'servings' => 4,
        ])->assertRedirect();

        $plan = $user->mealPlans()->first();
        $this->assertSame(34000, $plan->estimated_cost);

        $this->patch(route('meal-plans.toggle', $plan));
        $this->assertTrue($plan->fresh()->is_done);

        $this->post(route('shopping.generate'))->assertRedirect();
        $egg = $user->shoppingItems()->where('name', 'Telur ayam')->first();
        $this->assertEquals(4, $egg->quantity); // 2 butir x (4/2 porsi)
        $this->assertSame('butir', $egg->unit);
        $this->assertSame(8000, $egg->estimated_price);

        // Takaran sendok dibelanjakan per kemasan: 4 sdm kecap manis -> 1 botol, bukan pecahan ml/sdm
        $kecap = $user->shoppingItems()->where('name', 'Kecap manis')->first();
        $this->assertEquals(1, $kecap->quantity);
        $this->assertSame('botol', $kecap->unit);

        $this->patch(route('shopping.toggle', $egg))->assertRedirect();
        $this->assertTrue($egg->fresh()->is_purchased, 'toggle gagal');
        $this->post(route('shopping.record-expense'))->assertRedirect(route('expenses.index'));
        $this->assertDatabaseHas('expenses', ['user_id' => $user->id, 'amount' => 8000, 'category' => 'bahan_makanan']);

        $this->post(route('expenses.store'), ['title' => 'x', 'category' => 'invalid', 'amount' => 5, 'spent_at' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors(['title', 'category', 'amount', 'spent_at']);

        $this->post(route('expenses.store'), ['title' => 'Bakso', 'category' => 'makan_di_luar', 'amount' => 15000, 'spent_at' => today()->toDateString()])
            ->assertRedirect(route('expenses.index'));
        $expense = Expense::where('title', 'Bakso')->first();
        $this->put(route('expenses.update', $expense), ['title' => 'Bakso urat', 'category' => 'makan_di_luar', 'amount' => 18000, 'spent_at' => today()->toDateString()]);
        $this->assertSame(18000, $expense->fresh()->amount);

        $this->delete(route('meal-plans.destroy', $plan));
        $this->assertModelMissing($plan);
    }

    public function test_admin_manages_users_and_categories(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.users.store'), [
            'name' => 'Admin Kedua', 'email' => 'admin2@mealmate.test', 'role' => 'admin',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'admin2@mealmate.test', 'role' => 'admin']);

        $this->put(route('admin.users.update', $this->admin), ['name' => 'Admin', 'email' => 'admin@mealmate.test', 'role' => 'user'])
            ->assertSessionHas('error');
        $this->delete(route('admin.users.destroy', $this->admin))->assertSessionHas('error');

        $this->post(route('admin.categories.store'), ['name' => 'Bakaran', 'icon' => 'fire', 'color' => '#ff0000'])
            ->assertRedirect(route('admin.categories.index'));
        $this->post(route('admin.categories.store'), ['name' => 'Bakaran', 'icon' => 'tidak-ada', 'color' => 'merah'])
            ->assertSessionHasErrors(['slug', 'icon', 'color']);

        $category = Category::where('name', 'Sarapan')->first();
        $this->delete(route('admin.categories.destroy', $category));
        $this->assertSame(0, Recipe::where('category_id', $category->id)->count());
        $this->assertGreaterThan(0, Recipe::whereNull('category_id')->count());
    }

    public function test_meal_plan_cost_scales_with_servings(): void
    {
        $plan = MealPlan::with('recipe')->first();
        $expected = (int) round($plan->recipe->estimated_cost * $plan->servings / $plan->recipe->servings / 100) * 100;

        $this->assertSame($expected, $plan->estimated_cost);
    }
}
