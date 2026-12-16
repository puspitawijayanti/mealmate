<?php

namespace App\Http\Controllers;

use App\Models\ShoppingItem;
use App\Services\ShoppingListGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ShoppingItemController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $weekStart = $this->resolveShoppingWeek($request);
        $weekItems = $user->shoppingItems()
            ->where('week_start', $weekStart->toDateString());

        $items = (clone $weekItems)
            ->when(
                $request->filled('q'),
                fn ($q) => $q->where(
                    'name',
                    'like',
                    '%' . $request->q . '%'
                )
            )
            ->when(
                $request->status === 'pending',
                fn ($q) => $q->where('is_purchased', false)
            )
            ->when(
                $request->status === 'purchased',
                fn ($q) => $q->where('is_purchased', true)
            )
            ->orderBy('is_purchased')
            ->orderBy('name')
            ->get();

        $all = $weekItems->get();

        return view('shopping.index', [
            'weekStart' => $weekStart,
            'weekEnd' => $weekStart->copy()->endOfWeek(),
            'items' => $items,
            'summary' => [
                'total' => $all->count(),
                'purchased' => $all
                    ->where('is_purchased', true)
                    ->count(),
                'estimated' => $all->sum('estimated_price'),
                'spent' => $all
                    ->where('is_purchased', true)
                    ->sum('estimated_price'),
            ],

            'plannedMeals' => $user->mealPlans()
                ->whereBetween('plan_date', [
                    $weekStart->toDateString(),
                    $weekStart->copy()->endOfWeek()->toDateString(),
                ])
                ->count(),
        ]);
    }

    // Menambahkan item belanja secara manual.
    public function store(Request $request): RedirectResponse
    {
        $weekStart = $this->resolveShoppingWeek($request);
        $request->user()->shoppingItems()->create(
            $this->validateItem($request) + [
                'week_start' => $weekStart->toDateString(),
                'source' => 'manual',
            ]
        );

        return redirect()
            ->route('shopping.index', [
                'week' => $weekStart->toDateString(),
            ])
            ->with('success', 'Item belanja ditambahkan.');
    }

    // Menampilkan form edit.
    public function edit(ShoppingItem $shoppingItem): View
    {
        Gate::authorize('update', $shoppingItem);

        return view('shopping.edit', [
            'item' => $shoppingItem,
        ]);
    }

    // Memperbarui item belanja.
    public function update(
        Request $request,
        ShoppingItem $shoppingItem
    ): RedirectResponse {
        Gate::authorize('update', $shoppingItem);

        $purchased = $request->boolean('is_purchased');

        $shoppingItem->update(
            $this->validateItem($request) + [
                'is_purchased' => $purchased,

                'purchased_at' => $purchased
                    ? ($shoppingItem->purchased_at ?? now())
                    : null,
            ]
        );

        return redirect()
            ->route('shopping.index', [
                'week' => $shoppingItem->week_start->toDateString(),
            ])
            ->with('success', 'Item belanja diperbarui.');
    }

    // Mengubah status pembelian.
    public function toggle(
        ShoppingItem $shoppingItem
    ): RedirectResponse {
        Gate::authorize('update', $shoppingItem);

        $shoppingItem->update([
            'is_purchased' => ! $shoppingItem->is_purchased,

            'purchased_at' => $shoppingItem->is_purchased
                ? null
                : now(),
        ]);

        return back();
    }

    // Menghapus item belanja.
    public function destroy(
        ShoppingItem $shoppingItem
    ): RedirectResponse {
        Gate::authorize('delete', $shoppingItem);

        $name = $shoppingItem->name;
        $shoppingItem->delete();

        return back()->with(
            'success',
            'Item "' . $name . '" dihapus.'
        );
    }

    // Generate Smart Shopping List. Menghitung kebutuhan Meal Planner dikurangi seluruh stok My Pantry.
    public function generate(
        Request $request,
        ShoppingListGenerator $generator
    ): RedirectResponse {
        $weekStart = $this->resolveShoppingWeek($request);

        $result = $generator->generate(
            $request->user(),
            $weekStart
        );

        if ($result['meals'] === 0) {
            return back()->with(
                'error',
                'Belum ada menu di meal planner minggu ini. Tambahkan menu dulu, ya.'
            );
        }

        if ($result['items'] === 0) {
            return redirect()
                ->route('shopping.index', [
                    'week' => $weekStart->toDateString(),
                ])
                ->with(
                    'success',
                    'Yeay! Semua kebutuhan bahan sudah tersedia di My Pantry. Tidak ada bahan yang perlu dibeli lagi! 🥑'
                );
        }

        $message = $result['items']
            . ' bahan berhasil dimasukkan ke Shopping List. ';

        $message .= $result['covered']
            . ' kebutuhan sudah terpenuhi oleh stok Pantry.';

        if ($result['matched'] > 0) {
            $message .= ' '
                . $result['matched']
                . ' jenis bahan berhasil dicocokkan dengan Pantry.';
        }

        return redirect()
            ->route('shopping.index', [
                'week' => $weekStart->toDateString(),
            ])
            ->with('success', $message);
    }

    // Mencatat item yang sudah dibeli sebagai pengeluaran.
    public function recordExpense(Request $request): RedirectResponse
    {
        $user = $request->user();
        $weekStart = $this->resolveShoppingWeek($request);

        $total = (int) $user->shoppingItems()
            ->where('week_start', $weekStart->toDateString())
            ->where('is_purchased', true)
            ->sum('estimated_price');

        if ($total === 0) {
            return back()->with(
                'error',
                'Belum ada item yang ditandai sudah dibeli.'
            );
        }

        $user->expenses()->create([
            'title' => 'Belanja mingguan '
                . $weekStart->translatedFormat('d M')
                . ' - '
                . $weekStart->copy()->endOfWeek()->translatedFormat('d M Y'),
            'category' => 'bahan_makanan',
            'amount' => $total,
            'spent_at' => now()->toDateString(),
            'notes' => 'Dicatat otomatis dari daftar belanja.',
        ]);

        return redirect()
            ->route('expenses.index')
            ->with(
                'success',
                'Pengeluaran belanja '
                . rupiah($total)
                . ' berhasil dicatat.'
            );
    }

    // Validasi item belanja.
    private function validateItem(Request $request): array
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'quantity' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999',
            ],
            'unit' => [
                'nullable',
                'string',
                'max:20',
            ],
            'estimated_price' => [
                'nullable',
                'integer',
                'min:0',
                'max:100000000',
            ],
            'note' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [], [
            'name' => 'nama item',
            'quantity' => 'jumlah',
            'unit' => 'satuan',
            'estimated_price' => 'estimasi harga',
            'note' => 'catatan',
        ]);

        $data['estimated_price'] = (int) (
            $data['estimated_price'] ?? 0
        );

        return $data;
    }

    // Menentukan awal minggu.
    private function resolveShoppingWeek(Request $request): \Illuminate\Support\Carbon
    {
        $date = $request->input('week')
            ? \Illuminate\Support\Carbon::parse($request->input('week'))
            : now();

        return $date->startOfWeek();
    }
}