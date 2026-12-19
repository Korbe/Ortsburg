<?php

namespace App\Http\Middleware;

use App\Services\VisitorStats;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /** Läuft erst nach dem Absenden der Antwort – bremst die Seite also nicht. */
    public function terminate(Request $request, Response $response): void
    {
        $isReload = $request->hasHeader('X-Inertia-Partial-Data');
        $isPrefetch = in_array('prefetch', [$request->header('Purpose'), $request->header('Sec-Purpose')], true);

        // Eigene Aufrufe des Teams zählen nicht
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200 || $isReload || $isPrefetch || $request->user()) {
            return;
        }

        app(VisitorStats::class)->record($request, 'view', '/'.ltrim($request->path(), '/'));
    }
}
