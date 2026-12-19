<?php

namespace App\Http\Controllers;

use App\Services\VisitorStats;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Nimmt angesehene Abschnitte und Klicks von der Website entgegen. */
class StatsEventController extends Controller
{
    public function __invoke(Request $request, VisitorStats $stats): Response
    {
        // Nur Meldungen von der eigenen Website annehmen
        abort_unless($request->header('Sec-Fetch-Site', 'same-origin') === 'same-origin', 403);

        $type = $request->input('type');
        $target = $request->input('target');
        $allowed = match ($type) {
            'section' => config('statistik.sections'),
            'click' => config('statistik.clicks'),
            default => [],
        };

        abort_unless(is_string($target) && isset($allowed[$target]), 422);

        $stats->record($request, $type, $target);

        return response()->noContent();
    }
}
