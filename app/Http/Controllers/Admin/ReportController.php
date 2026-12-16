<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'categories' => Category::orderBy('name')->get(),
            'roles' => User::ROLES,
        ]);
    }

    /** Rekap seluruh pengguna beserta aktivitasnya. */
    public function users(Request $request): Response
    {
        $request->validate(['role' => ['nullable', Rule::in(array_keys(User::ROLES))]]);

        $users = User::query()
            ->withCount(['recipes', 'mealPlans'])
            ->withSum('expenses', 'amount')
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.admin-users', [
            'users' => $users,
            'role' => $request->role ? User::ROLES[$request->role] : 'Semua role',
        ])->setPaper('a4', 'landscape');

        return $this->output($request, $pdf, 'rekap-pengguna-mealmate.pdf');
    }

    /** Katalog resep (menu makanan) beserta estimasi biaya. */
    public function recipes(Request $request): Response
    {
        $request->validate([
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'visibility' => ['nullable', Rule::in(['public', 'private'])],
        ]);

        $recipes = Recipe::query()
            ->with(['category', 'user'])
            ->withCount(['ingredients', 'mealPlans'])
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->visibility === 'public', fn ($q) => $q->where('is_public', true))
            ->when($request->visibility === 'private', fn ($q) => $q->where('is_public', false))
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.admin-recipes', [
            'recipes' => $recipes,
            'category' => $request->filled('category') ? Category::find($request->category)?->name : 'Semua kategori',
        ])->setPaper('a4', 'landscape');

        return $this->output($request, $pdf, 'katalog-resep-mealmate.pdf');
    }

    private function output(Request $request, $pdf, string $filename): Response
    {
        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }
}
