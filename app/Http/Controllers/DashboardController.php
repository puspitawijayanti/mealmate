<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return $request->user()->isAdmin()
            ? $this->admin()
            : $this->user($request->user());
    }

    private function user(User $user): View
    {
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $weekPlans = $user->mealPlans()
            ->with('recipe')
            ->whereBetween('plan_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->get();

        $todayPlans = $weekPlans
            ->filter(fn (MealPlan $plan) => $plan->plan_date->isToday())
            ->sortBy(fn (MealPlan $plan) => array_search($plan->meal_type, array_keys(MealPlan::MEAL_TYPES)));

        // Estimasi biaya menu per hari (Senin - Minggu)
        $dailyCost = collect(range(0, 6))->map(function (int $offset) use ($weekStart, $weekPlans) {
            $date = $weekStart->copy()->addDays($offset);

            return [
                'label' => $date->translatedFormat('D'),
                'total' => $weekPlans->filter(fn ($p) => $p->plan_date->isSameDay($date))->sum('estimated_cost'),
            ];
        });

        // Pengeluaran 6 bulan terakhir
        $monthlyExpenses = collect(range(5, 0))->map(function (int $back) use ($user) {
            $month = now()->startOfMonth()->subMonths($back);

            return [
                'label' => $month->translatedFormat('M Y'),
                'total' => (int) $user->expenses()
                    ->whereBetween('spent_at', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
                    ->sum('amount'),
            ];
        });

        $monthExpenseQuery = $user->expenses()
            ->whereBetween('spent_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);

        $expenseByCategory = (clone $monthExpenseQuery)
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('dashboard.user', [
            'stats' => [
                'recipes' => $user->recipes()->count(),
                'week_meals' => $weekPlans->count(),
                'week_done' => $weekPlans->where('is_done', true)->count(),
                'week_cost' => $weekPlans->sum('estimated_cost'),
                'shopping_pending' => $user->shoppingItems()
                    ->where('week_start', $weekStart->toDateString())
                    ->where('is_purchased', false)
                    ->count(),
                'month_expense' => (int) $monthExpenseQuery->sum('amount'),
            ],
            'budget' => $user->monthly_budget,
            'todayPlans' => $todayPlans,
            'dailyCost' => $dailyCost,
            'monthlyExpenses' => $monthlyExpenses,
            'expenseByCategory' => collect(Expense::CATEGORIES)->map(fn ($label, $key) => [
                'label' => $label,
                'color' => Expense::CATEGORY_COLORS[$key],
                'total' => (int) ($expenseByCategory[$key] ?? 0),
            ])->values(),
            'latestRecipes' => $user->recipes()->with('category')->latest()->take(4)->get(),
        ]);
    }

    private function admin(): View
    {
        $registrations = collect(range(5, 0))->map(function (int $back) {
            $month = now()->startOfMonth()->subMonths($back);

            return [
                'label' => $month->translatedFormat('M Y'),
                'total' => User::whereBetween('created_at', [$month, $month->copy()->endOfMonth()])->count(),
            ];
        });

        $categories = Category::withCount('recipes')->orderByDesc('recipes_count')->get();

        $popularRecipes = Recipe::with(['category', 'user'])
            ->withCount('mealPlans')
            ->orderByDesc('meal_plans_count')
            ->take(5)
            ->get();

        // Aktivitas meal plan 14 hari terakhir
        $planActivity = collect(range(13, 0))->map(function (int $back) {
            $date = Carbon::today()->subDays($back);

            return [
                'label' => $date->translatedFormat('d M'),
                'total' => MealPlan::whereDate('plan_date', $date)->count(),
            ];
        });

        return view('dashboard.admin', [
            'stats' => [
                'users' => User::where('role', User::ROLE_USER)->count(),
                'admins' => User::where('role', User::ROLE_ADMIN)->count(),
                'recipes' => Recipe::count(),
                'public_recipes' => Recipe::where('is_public', true)->count(),
                'categories' => $categories->count(),
                'meal_plans' => MealPlan::count(),
                'expenses' => (int) Expense::sum('amount'),
            ],
            'registrations' => $registrations,
            'categories' => $categories,
            'popularRecipes' => $popularRecipes,
            'planActivity' => $planActivity,
            'latestUsers' => User::withCount('recipes')->latest()->take(5)->get(),
        ]);
    }
}
