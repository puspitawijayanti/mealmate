<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ], [], ['from' => 'tanggal mulai', 'to' => 'tanggal akhir']);

        $query = $user->expenses()
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', '%'.$request->q.'%')
                ->orWhere('notes', 'like', '%'.$request->q.'%')))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('spent_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('spent_at', '<=', $request->to));

        $monthTotal = (int) $user->expenses()
            ->whereBetween('spent_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        return view('expenses.index', [
            'expenses' => (clone $query)->orderByDesc('spent_at')->orderByDesc('id')->paginate(10)->withQueryString(),
            'filteredTotal' => (int) (clone $query)->sum('amount'),
            'filteredCount' => (clone $query)->count(),
            'monthTotal' => $monthTotal,
            'budget' => $user->monthly_budget,
            'categories' => Expense::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('expenses.create', [
            'expense' => new Expense(['spent_at' => now(), 'category' => 'bahan_makanan']),
            'categories' => Expense::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->expenses()->create($this->validateExpense($request));

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function edit(Expense $expense): View
    {
        Gate::authorize('update', $expense);

        return view('expenses.edit', [
            'expense' => $expense,
            'categories' => Expense::CATEGORIES,
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        Gate::authorize('update', $expense);

        $expense->update($this->validateExpense($request));

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        Gate::authorize('delete', $expense);

        $expense->delete();

        return back()->with('success', 'Pengeluaran dihapus.');
    }

    private function validateExpense(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'category' => ['required', Rule::in(array_keys(Expense::CATEGORIES))],
            'amount' => ['required', 'integer', 'min:100', 'max:100000000'],
            'spent_at' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [], [
            'title' => 'keterangan',
            'category' => 'kategori',
            'amount' => 'nominal',
            'spent_at' => 'tanggal',
            'notes' => 'catatan',
        ]);
    }
}
