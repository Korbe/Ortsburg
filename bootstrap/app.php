<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo('/admin/kalender');

        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Fehlerseiten im Look der Website (404/403 immer, 500/503 nur ohne Debug-Modus)
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();

            if ($request->expectsJson() && ! $request->header('X-Inertia')) {
                return $response;
            }

            if ($status === 419) {
                return back()->withErrors(['session' => 'Die Seite war zu lange offen. Bitte noch einmal versuchen.']);
            }

            if (in_array($status, [403, 404], true) || (in_array($status, [500, 503], true) && ! config('app.debug'))) {
                return Inertia::render('Error', [
                    'status' => $status,
                    'contact' => config('gasthaus.contact'),
                ])->toResponse($request)->setStatusCode($status);
            }

            return $response;
        });
    })->create();
