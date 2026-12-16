<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\MealPlan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ], [], ['from' => 'tanggal mulai', 'to' => 'tanggal akhir']);

        $from = Carbon::parse($request->query('from', now()->startOfWeek()));
        $to = Carbon::parse($request->query('to', now()->endOfWeek()));

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'preview' => $this->reportData($request, $from, $to),
            'presets' => [
                'Minggu ini' => [now()->startOfWeek(), now()->endOfWeek()],
                'Minggu depan' => [now()->addWeek()->startOfWeek(), now()->addWeek()->endOfWeek()],
                'Bulan ini' => [now()->startOfMonth(), now()->endOfMonth()],
                'Bulan lalu' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            ],
        ]);
    }

    /** Laporan PDF rencana menu & biaya untuk periode tertentu. */
    public function mealPlan(Request $request): Response
    {
        $data = $request->validate([
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ], [], ['from' => 'tanggal mulai', 'to' => 'tanggal akhir']);

        $from = Carbon::parse($data['from']);
        $to = Carbon::parse($data['to']);

        abort_if($from->diffInDays($to) > 92, 422, 'Periode laporan maksimal 3 bulan.');

        $pdf = Pdf::loadView('reports.pdf.meal-plan', [
            'user' => $request->user(),
            'from' => $from,
            'to' => $to,
            ...$this->reportData($request, $from, $to),
        ])->setPaper('a4');

        $filename = 'laporan-mealmate-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf';

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }

    private function reportData(Request $request, Carbon $from, Carbon $to): array
    {
        $user = $request->user();
        $range = [$from->toDateString(), $to->toDateString()];

        $plans = $user->mealPlans()
            ->with('recipe.category')
            ->whereBetween('plan_date', $range)
            ->get()
            ->sortBy(fn (MealPlan $p) => $p->plan_date->format('Ymd').array_search($p->meal_type, array_keys(MealPlan::MEAL_TYPES)))
            ->values();

        $shopping = $user->shoppingItems()
            ->whereBetween('week_start', [$from->copy()->startOfWeek()->toDateString(), $to->toDateString()])
            ->orderBy('week_start')
            ->orderBy('name')
            ->get();

        $expenses = $user->expenses()->whereBetween('spent_at', $range)->orderBy('spent_at')->get();

        return [
            'plans' => $plans,
            'shopping' => $shopping,
            'expenses' => $expenses,
            'expenseByCategory' => collect(Expense::CATEGORIES)
                ->map(fn ($label, $key) => ['label' => $label, 'total' => $expenses->where('category', $key)->sum('amount')])
                ->filter(fn ($row) => $row['total'] > 0),
            'totals' => [
                'meals' => $plans->count(),
                'done' => $plans->where('is_done', true)->count(),
                'plan_cost' => $plans->sum('estimated_cost'),
                'shopping' => $shopping->sum('estimated_price'),
                'shopping_bought' => $shopping->where('is_purchased', true)->sum('estimated_price'),
                'expenses' => $expenses->sum('amount'),
            ],
        ];
    }
}
