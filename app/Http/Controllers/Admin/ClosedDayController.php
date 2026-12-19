<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClosedDay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClosedDayController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'reason' => ['nullable', 'string', 'max:150'],
        ], [
            'date.after_or_equal' => 'Vergangene Tage können nicht gesperrt werden.',
        ]);

        ClosedDay::updateOrCreate(
            ['date' => $data['date']],
            ['reason' => $data['reason'] ?? null, 'created_by' => $request->user()->id],
        );

        return Inertia::flash('toast', 'Tag für Online-Reservierungen gesperrt.')->back();
    }

    public function destroy(string $date): RedirectResponse
    {
        ClosedDay::where('date', $date)->delete();

        return Inertia::flash('toast', 'Tag wieder freigegeben.')->back();
    }
}
