<?php

namespace App\Http\Requests;

use App\Models\Recipe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Buang baris bahan yang dibiarkan kosong sebelum divalidasi. */
    protected function prepareForValidation(): void
    {
        $ingredients = collect($this->input('ingredients', []))
            ->filter(fn ($row) => is_array($row) && filled($row['name'] ?? null))
            ->values()
            ->all();

        $this->merge([
            'ingredients' => $ingredients,
            'is_public' => $this->boolean('is_public'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'prep_time' => ['required', 'integer', 'min:1', 'max:1440'],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'calories' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'difficulty' => ['required', Rule::in(array_keys(Recipe::DIFFICULTIES))],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_public' => ['boolean'],
            'ingredients' => ['required', 'array', 'min:1', 'max:40'],
            'ingredients.*.name' => ['required', 'string', 'max:100'],
            'ingredients.*.quantity' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'ingredients.*.unit' => ['nullable', 'string', 'max:20'],
            'ingredients.*.price' => ['nullable', 'integer', 'min:0', 'max:10000000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama menu',
            'category_id' => 'kategori',
            'description' => 'deskripsi',
            'instructions' => 'langkah memasak',
            'prep_time' => 'waktu masak',
            'servings' => 'jumlah porsi',
            'calories' => 'kalori',
            'difficulty' => 'tingkat kesulitan',
            'image' => 'foto',
            'ingredients' => 'bahan',
            'ingredients.*.name' => 'nama bahan',
            'ingredients.*.quantity' => 'jumlah bahan',
            'ingredients.*.unit' => 'satuan',
            'ingredients.*.price' => 'harga bahan',
        ];
    }

    public function messages(): array
    {
        return [
            'ingredients.required' => 'Tambahkan minimal satu bahan.',
        ];
    }
}
