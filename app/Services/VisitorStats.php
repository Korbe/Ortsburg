<?php

namespace App\Services;

use App\Models\PageEvent;
use App\Support\UserAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

/**
 * Zählt Seitenaufrufe und Klicks nur anhand dessen, was der Browser bei einer
 * Anfrage ohnehin mitschickt. Es werden weder Cookies gesetzt noch IP-Adressen gespeichert.
 */
class VisitorStats
{
    private const SALT_KEY = 'statistik:tagesschluessel';

    public function record(Request $request, string $type, string $target): void
    {
        if ($this->shouldSkip($request)) {
            return;
        }

        // Die Statistik darf die Website nie stören
        try {
            $ua = (string) $request->userAgent();

            PageEvent::create([
                'type' => $type,
                'target' => $target,
                'visitor' => substr(hash_hmac('sha256', $request->ip().'|'.$ua, $this->dailySalt()), 0, 16),
                'referrer' => $type === 'view' ? $this->referrer($request) : null,
                ...UserAgent::parse($ua),
                'language' => $this->language($request),
                // nur die Stunde: so lässt sich ein Besuch nicht mit einer Reservierung abgleichen
                'occurred_at' => now()->startOfHour(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function shouldSkip(Request $request): bool
    {
        return $this->hasOptedOut($request) || UserAgent::isBot((string) $request->userAgent());
    }

    /** Widerspruch per Browser-Einstellung (so auch in der Datenschutzerklärung zugesagt). */
    public function hasOptedOut(Request $request): bool
    {
        return $request->header('DNT') === '1' || $request->header('Sec-GPC') === '1';
    }

    /**
     * Zufallsschlüssel, der nur bis Mitternacht gilt. Danach wird er ersetzt – gespeicherte
     * Kennungen lassen sich dann keiner IP-Adresse mehr zuordnen.
     */
    private function dailySalt(): string
    {
        if ($salt = Cache::get(self::SALT_KEY)) {
            return $salt;
        }

        // add() gewinnt nur eine Anfrage – die räumt dann auch gleich alte Einträge weg
        if (Cache::add(self::SALT_KEY, Str::random(40), now()->endOfDay())) {
            PageEvent::where('occurred_at', '<', now()->subMonthsNoOverflow(config('statistik.retention_months')))->delete();
        }

        return Cache::get(self::SALT_KEY) ?? Str::random(40);
    }

    /** Nur die Domain der verweisenden Seite, nie die ganze Adresse. */
    private function referrer(Request $request): ?string
    {
        $host = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);

        if (! is_string($host) || strcasecmp($host, $request->getHost()) === 0) {
            return null;
        }

        return Str::limit(preg_replace('~^www\.~', '', strtolower($host)), 120, '');
    }

    private function language(Request $request): ?string
    {
        return preg_match('~^([a-z]{2})(?:-([a-z]{2})\b)?~i', (string) $request->header('Accept-Language'), $m)
            ? strtolower($m[1]).(isset($m[2]) ? '-'.strtoupper($m[2]) : '')
            : null;
    }
}
