<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MealPlanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $weekStart = $this->resolveWeek($request);
        $weekEnd = $weekStart->copy()->endOfWeek();

        $plans = $user->mealPlans()
            ->with('recipe.category')
            ->whereBetween('plan_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->when($request->filled('meal_type'), fn ($q) => $q->where('meal_type', $request->meal_type))
            ->orderBy('plan_date')
            ->get();

        $days = collect(range(0, 6))->map(function (int $offset) use ($weekStart, $plans) {
            $date = $weekStart->copy()->addDays($offset);
            $dayPlans = $plans->filter(fn (MealPlan $p) => $p->plan_date->isSameDay($date));

            return [
                'date' => $date,
                'plans' => $dayPlans->groupBy('meal_type'),
                'cost' => $dayPlans->sum('estimated_cost'),
            ];
        });

        return view('meal-plans.index', [
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'days' => $days,
            'summary' => [
                'total' => $plans->count(),
                'done' => $plans->where('is_done', true)->count(),
                'cost' => $plans->sum('estimated_cost'),
                'recipes' => $plans->pluck('recipe_id')->unique()->count(),
            ],
            'recipes' => $this->availableRecipes($request),
            'mealTypes' => MealPlan::MEAL_TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePlan($request);

        $plan = $request->user()->mealPlans()->create($data);

        return redirect()
            ->route('meal-plans.index', ['week' => $plan->plan_date->toDateString()])
            ->with('success', $plan->recipe->name.' ditambahkan ke '.$plan->meal_type_label.', '.$plan->plan_date->translatedFormat('l d M').'.');
    }

    public function edit(Request $request, MealPlan $mealPlan): View
    {
        Gate::authorize('update', $mealPlan);

        return view('meal-plans.edit', [
            'plan' => $mealPlan->load('recipe'),
            'recipes' => $this->availableRecipes($request),
            'mealTypes' => MealPlan::MEAL_TYPES,
        ]);
    }

    public function update(Request $request, MealPlan $mealPlan): RedirectResponse
    {
        Gate::authorize('update', $mealPlan);

        $mealPlan->update($this->validatePlan($request) + ['is_done' => $request->boolean('is_done')]);

        return redirect()
            ->route('meal-plans.index', ['week' => $mealPlan->plan_date->toDateString()])
            ->with('success', 'Rencana menu berhasil diperbarui.');
    }

    public function toggle(MealPlan $mealPlan): RedirectResponse
    {
        Gate::authorize('update', $mealPlan);

        $mealPlan->update(['is_done' => ! $mealPlan->is_done]);

        return back()->with('success', $mealPlan->is_done ? 'Mantap! Menu ditandai sudah dimasak.' : 'Status menu dikembalikan.');
    }

    public function destroy(MealPlan $mealPlan): RedirectResponse
    {
        Gate::authorize('delete', $mealPlan);

        $mealPlan->delete();

        return back()->with('success', 'Menu dihapus dari rencana.');
    }

    private function validatePlan(Request $request): array
    {
        return $request->validate([
            'recipe_id' => [
                'required', 'integer',
                Rule::exists('recipes', 'id')->where(fn ($q) => $q->where('user_id', $request->user()->id)->orWhere('is_public', true)),
            ],
            'plan_date' => ['required', 'date', 'after_or_equal:'.Carbon::today()->subYear()->toDateString(), 'before_or_equal:'.Carbon::today()->addYear()->toDateString()],
            'meal_type' => ['required', Rule::in(array_keys(MealPlan::MEAL_TYPES))],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [], [
            'recipe_id' => 'menu',
            'plan_date' => 'tanggal',
            'meal_type' => 'waktu makan',
            'servings' => 'porsi',
            'notes' => 'catatan',
        ]);
    }

    private function availableRecipes(Request $request)
    {
        return Recipe::availableTo($request->user())
            ->orderByRaw('user_id = ? desc', [$request->user()->id])
            ->orderBy('name')
            ->get(['id', 'name', 'user_id', 'servings', 'estimated_cost']);
    }
}
