<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('recipes')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new Category(['icon' => 'egg-fried', 'color' => '#10b981']),
            'icons' => Category::ICONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $category = Category::create($this->validateCategory($request));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori "'.$category->name.'" ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'icons' => Category::ICONS,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validateCategory($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->recipes()->count();
        $category->delete();

        return back()->with('success', 'Kategori "'.$category->name.'" dihapus'.($count ? ", {$count} resep kini tanpa kategori." : '.'));
    }

    private function validateCategory(Request $request, ?Category $category = null): array
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'slug' => [Rule::unique('categories', 'slug')->ignore($category?->id)],
            'icon' => ['required', Rule::in(array_keys(Category::ICONS))],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'slug.unique' => 'Kategori dengan nama ini sudah ada.',
            'color.regex' => 'Format warna harus seperti #10b981.',
        ], [
            'name' => 'nama kategori',
            'icon' => 'ikon',
            'color' => 'warna',
            'description' => 'deskripsi',
        ]);

        unset($data['slug']);

        return $data;
    }
}
