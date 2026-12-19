<?php

namespace App\Support;

/** Grobe Einordnung des User-Agent-Headers – mehr braucht die Statistik nicht. */
class UserAgent
{
    public static function isBot(string $ua): bool
    {
        return trim($ua) === ''
            || preg_match('~bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp/|headless|lighthouse|monitor|curl|wget|python|java/|go-http|httpclient|okhttp|axios|node~i', $ua) === 1;
    }

    /** @return array{device: string, browser: string, os: string} */
    public static function parse(string $ua): array
    {
        return [
            'device' => match (true) {
                preg_match('~iPad|Tablet|Android(?!.*Mobile)~i', $ua) === 1 => 'Tablet',
                preg_match('~Mobile|iPhone|Android~i', $ua) === 1 => 'Handy',
                default => 'Computer',
            },
            'browser' => self::first($ua, [
                'Instagram' => 'Instagram-App', 'FBA[NV]' => 'Facebook-App', 'Edg' => 'Edge', 'OPR|Opera' => 'Opera',
                'SamsungBrowser' => 'Samsung Internet', 'Firefox|FxiOS' => 'Firefox', 'Chrome|CriOS' => 'Chrome', 'Safari' => 'Safari',
            ]),
            'os' => self::first($ua, [
                'iPhone|iPad|iPod' => 'iOS', 'Android' => 'Android', 'Windows' => 'Windows', 'Macintosh|Mac OS' => 'macOS', 'Linux|CrOS' => 'Linux',
            ]),
        ];
    }

    private static function first(string $ua, array $patterns): string
    {
        foreach ($patterns as $pattern => $name) {
            if (preg_match("~{$pattern}~i", $ua)) {
                return $name;
            }
        }

        return 'Unbekannt';
    }
}
