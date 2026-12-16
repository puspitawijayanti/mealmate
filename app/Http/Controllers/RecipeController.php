<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Category;
use App\Models\MealPlan;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $scope = $request->query('scope', 'mine');

        if ($scope === 'all' && ! $user->isAdmin()) {
            $scope = 'mine';
        }

        $recipes = Recipe::query()
            ->with(['category', 'user'])
            ->withCount('ingredients')
            ->when($scope === 'mine', fn ($q) => $q->where('user_id', $user->id))
            ->when($scope === 'community', fn ($q) => $q->where('is_public', true)->where('user_id', '!=', $user->id))
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('description', 'like', '%'.$request->q.'%')
                    ->orWhereHas('ingredients', fn ($i) => $i->where('name', 'like', '%'.$request->q.'%'));
            }))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('difficulty'), fn ($q) => $q->where('difficulty', $request->difficulty))
            ->when($request->filled('max_cost'), fn ($q) => $q->where('estimated_cost', '<=', (int) $request->max_cost));

        match ($request->query('sort', 'latest')) {
            'cheapest' => $recipes->orderBy('estimated_cost'),
            'fastest' => $recipes->orderBy('prep_time'),
            'name' => $recipes->orderBy('name'),
            default => $recipes->latest(),
        };

        return view('recipes.index', [
            'recipes' => $recipes->paginate(9)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'scope' => $scope,
        ]);
    }

    public function create(): View
    {
        return view('recipes.create', [
            'recipe' => new Recipe(['servings' => 2, 'prep_time' => 20, 'difficulty' => 'mudah']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(RecipeRequest $request): RedirectResponse
    {
        $recipe = DB::transaction(function () use ($request) {
            $recipe = $request->user()->recipes()->create($this->recipeData($request));
            $this->syncIngredients($recipe, $request->validated('ingredients'));

            return $recipe;
        });

        return redirect()->route('recipes.show', $recipe)->with('success', 'Resep "'.$recipe->name.'" berhasil ditambahkan.');
    }

    public function show(Request $request, Recipe $recipe): View
    {
        Gate::authorize('view', $recipe);

        $recipe->load(['category', 'user', 'ingredients']);

        return view('recipes.show', [
            'recipe' => $recipe,
            'mealTypes' => MealPlan::MEAL_TYPES,
            'timesPlanned' => $recipe->mealPlans()->where('user_id', $request->user()->id)->count(),
        ]);
    }

    public function edit(Recipe $recipe): View
    {
        Gate::authorize('update', $recipe);

        return view('recipes.edit', [
            'recipe' => $recipe->load('ingredients'),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(RecipeRequest $request, Recipe $recipe): RedirectResponse
    {
        Gate::authorize('update', $recipe);

        DB::transaction(function () use ($request, $recipe) {
            $recipe->update($this->recipeData($request, $recipe));
            $this->syncIngredients($recipe, $request->validated('ingredients'));
        });

        return redirect()->route('recipes.show', $recipe)->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        Gate::authorize('delete', $recipe);

        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }

        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Resep "'.$recipe->name.'" telah dihapus.');
    }

    private function recipeData(RecipeRequest $request, ?Recipe $recipe = null): array
    {
        $data = collect($request->validated())->except(['ingredients', 'image', 'remove_image'])->all();

        $removeOld = $request->hasFile('image') || $request->boolean('remove_image');

        if ($recipe?->image && $removeOld) {
            Storage::disk('public')->delete($recipe->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('recipes', 'public');
        }

        return $data;
    }

    private function syncIngredients(Recipe $recipe, array $ingredients): void
    {
        $recipe->ingredients()->delete();

        $recipe->ingredients()->createMany(collect($ingredients)->map(fn (array $row) => [
            'name' => trim($row['name']),
            'quantity' => $row['quantity'] ?? null,
            'unit' => $row['unit'] ?? null,
            'price' => (int) ($row['price'] ?? 0),
        ])->all());

        $recipe->recalculateCost();
    }
}
