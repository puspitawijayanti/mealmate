<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

abstract class Controller
{
    /** Ambil hari Senin dari minggu yang dipilih lewat ?week=YYYY-MM-DD (default minggu ini). */
    protected function resolveWeek(Request $request): Carbon
    {
        try {
            $date = Carbon::parse($request->query('week', $request->input('week', 'today')));
        } catch (\Throwable) {
            $date = Carbon::today();
        }

        return $date->startOfWeek();
    }
}
