<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\PantryItem;

class PantryController extends Controller
{
    /**
     * Menampilkan seluruh bahan milik user.
     */
    public function index(Request $request): View
    {
        $baseQuery = $request->user()->pantryItems();

        $items = (clone $baseQuery)
            ->when(
                $request->filled('q'),
                fn ($query) => $query->where(
                    'name',
                    'like',
                    '%' . $request->input('q') . '%'
                )
            )
            ->when(
                $request->status === 'low',
                fn ($query) => $query
                    ->whereColumn('quantity', '<=', 'minimum_stock')
                    ->where('minimum_stock', '>', 0)
            )
            ->when(
                $request->status === 'expired',
                fn ($query) => $query
                    ->whereDate('expiry_date', '<', today())
            )
            ->when(
                $request->status === 'expiring',
                fn ($query) => $query->whereBetween(
                    'expiry_date',
                    [today(), today()->addDays(7)]
                )
            )
            ->orderByRaw(
                'CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END'
            )
            ->orderBy('expiry_date')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $allItems = (clone $baseQuery)->get();

        return view('pantry.index', [
            'items' => $items,

            'summary' => [
                'total' => $allItems->count(),

                'low' => $allItems
                    ->filter(fn ($item) => $item->isLowStock())
                    ->count(),

                'expiring' => $allItems
                    ->filter(fn ($item) => $item->isExpiringSoon())
                    ->count(),

                'expired' => $allItems
                    ->filter(fn ($item) => $item->isExpired())
                    ->count(),
            ],
        ]);
    }

    /**
     * Menampilkan form tambah bahan.
     */
    public function create(): View
    {
        return view('pantry.create', [
            'item' => new PantryItem([
                'minimum_stock' => 0,
            ]),
        ]);
    }

    /**
     * Menyimpan bahan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->user()->pantryItems()->create(
            $this->validatedData($request)
        );

        return redirect()
            ->route('pantry.index')
            ->with('success', 'Bahan berhasil ditambahkan ke pantry.');
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(
        Request $request,
        int $pantry
    ): View {
        $item = $request->user()
            ->pantryItems()
            ->findOrFail($pantry);

        return view('pantry.edit', compact('item'));
    }

    /**
     * Memperbarui bahan.
     */
    public function update(
        Request $request,
        int $pantry
    ): RedirectResponse {
        $item = $request->user()
            ->pantryItems()
            ->findOrFail($pantry);

        $item->update(
            $this->validatedData($request)
        );

        return redirect()
            ->route('pantry.index')
            ->with('success', 'Data bahan berhasil diperbarui.');
    }

    /**
     * Menghapus bahan.
     */
    public function destroy(
        Request $request,
        int $pantry
    ): RedirectResponse {
        $item = $request->user()
            ->pantryItems()
            ->findOrFail($pantry);

        $name = $item->name;

        $item->delete();

        return redirect()
            ->route('pantry.index')
            ->with('success', '"' . $name . '" dihapus dari pantry.');
    }

    /**
     * Validasi seluruh input Pantry.
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                'max:99999999',
            ],

            'unit' => [
                'required',
                'string',
                'max:20',
            ],

            'minimum_stock' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999999',
            ],

            'expiry_date' => [
                'nullable',
                'date',
            ],

            'location' => [
                'nullable',
                'string',
                'max:60',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [], [
            'name' => 'nama bahan',
            'quantity' => 'jumlah stok',
            'unit' => 'satuan',
            'minimum_stock' => 'batas stok minimum',
            'expiry_date' => 'tanggal kedaluwarsa',
            'location' => 'lokasi penyimpanan',
            'notes' => 'catatan',
        ]);
    }
}