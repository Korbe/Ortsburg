<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\ClosedDayController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\StatsEventController;
use App\Http\Middleware\RecordPageView;
use App\Mail\NewReservationRequest;
use App\Mail\ReservationStatusMail;
use App\Models\Reservation;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', HomeController::class)->middleware(RecordPageView::class)->name('home');

// Suchmaschinen & KI-Assistenten
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/llms.txt', [SeoController::class, 'llms']);
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull']);

Route::post('/reservierung', [ReservationController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('reservations.store');

Route::get('/impressum', fn () => Inertia::render('Legal/Impressum', [
    'gasthaus' => config('gasthaus'),
]))->middleware(RecordPageView::class)->name('impressum');

Route::get('/datenschutz', fn () => Inertia::render('Legal/Datenschutz', [
    'gasthaus' => config('gasthaus'),
]))->middleware(RecordPageView::class)->name('datenschutz');

// Besucherstatistik: ohne Session, daher auch ohne Cookies und CSRF-Token
Route::post('/statistik', StatsEventController::class)
    ->withoutMiddleware('web')
    ->middleware('throttle:120,1,statistik') // eigener Zähler, sonst sperren Klicks Login und Reservierung
    ->name('stats.store');

/*
|--------------------------------------------------------------------------
| Anmeldung & Dashboard für das Team
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');

    // Passwort vergessen → Link per E-Mail
    Route::get('/passwort-vergessen', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/passwort-vergessen', [PasswordResetController::class, 'email'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/passwort-zuruecksetzen/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/passwort-zuruecksetzen', [PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'auth.session'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/konto', [AccountController::class, 'edit'])->name('account');
    Route::patch('/konto', [AccountController::class, 'updateProfile'])->name('account.update');
    Route::put('/konto/passwort', [AccountController::class, 'updatePassword'])->middleware('throttle:6,1')->name('account.password');

    Route::redirect('/', '/admin/kalender')->name('home');
    Route::get('/kalender', [CalendarController::class, 'month'])->name('calendar');
    Route::get('/tag/{date}', [CalendarController::class, 'day'])->where('date', '\d{4}-\d{2}-\d{2}')->name('day');
    Route::post('/sperrtage', [ClosedDayController::class, 'store'])->name('closed-days.store');
    Route::delete('/sperrtage/{date}', [ClosedDayController::class, 'destroy'])->where('date', '\d{4}-\d{2}-\d{2}')->name('closed-days.destroy');
    Route::get('/statistik', StatsController::class)->name('stats');
    Route::get('/reservierungen', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservierungen', [AdminReservationController::class, 'store'])->name('reservations.store');
    Route::patch('/reservierungen/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::patch('/reservierungen/{reservation}/notiz', [AdminReservationController::class, 'updateNote'])->name('reservations.note');
});

// Nur lokal: Vorschau der E-Mails im Browser (/mail-vorschau/anfrage|confirmed|declined|cancelled)
if (app()->isLocal()) {
    Route::get('/mail-vorschau/{type}', function (string $type) {
        $r = Reservation::factory()->make([
            'date' => now()->next(CarbonInterface::SATURDAY),
            'time' => '19:00', 'guests' => 4, 'name' => 'Maria Huber',
            'email' => 'maria@example.com', 'phone' => '0664 1234567',
            'message' => 'Wir feiern einen Geburtstag – wäre ein Tisch auf der Terrasse möglich?',
            'status' => $type === 'anfrage' ? 'pending' : $type,
            'status_note' => $type === 'confirmed' ? null : 'Am Samstag ist der Festsaal für eine Hochzeit reserviert.',
        ]);

        return $type === 'anfrage' ? new NewReservationRequest($r) : new ReservationStatusMail($r);
    })->whereIn('type', ['anfrage', 'confirmed', 'declined', 'cancelled']);
}
