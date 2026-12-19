<?php

namespace App\Support;

/**
 * Meta-Tags und strukturierte Daten (schema.org) für die Blade-Hülle.
 * Die Seite wird ohne SSR ausgeliefert – was hier steht, sehen Google,
 * Facebook, WhatsApp & Co. beim ersten Abruf.
 */
class Seo
{
    private const SCHEMA_DAYS = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];

    /** @return array{title: string, description: string, canonical: ?string, robots: string} */
    public static function meta(?string $component): array
    {
        $g = config('gasthaus');

        $pages = [
            'Home' => [
                'title' => $g['seo']['title'],
                'description' => $g['seo']['description'],
                'canonical' => url('/').'/',
            ],
            'Legal/Impressum' => [
                'title' => 'Impressum · '.$g['name'],
                'description' => "Impressum und Offenlegung gemäß ECG und Mediengesetz für {$g['name']}, {$g['contact']['street']}, {$g['contact']['zip']} {$g['contact']['city']}.",
                'canonical' => url('/impressum'),
            ],
            'Legal/Datenschutz' => [
                'title' => 'Datenschutz · '.$g['name'],
                'description' => "Datenschutzerklärung von {$g['name']}: welche Daten bei Besuch der Website und bei der Online-Tischreservierung verarbeitet werden.",
                'canonical' => url('/datenschutz'),
            ],
        ];

        $page = $pages[$component] ?? null;
        $indexable = $page && app()->isProduction();

        return [
            'title' => $page['title'] ?? $g['name'],
            'description' => $page['description'] ?? $g['seo']['description'],
            'canonical' => $page['canonical'] ?? null,
            // Admin, Login, Fehlerseiten und Test-Umgebungen nie in den Index
            'robots' => $indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow',
        ];
    }

    /** schema.org-Graph: Restaurant inkl. Speisekarte + WebSite. */
    public static function schema(): array
    {
        $g = config('gasthaus');
        $c = $g['contact'];
        $home = url('/').'/';

        $restaurant = array_filter([
            '@type' => 'Restaurant',
            '@id' => $home.'#restaurant',
            'name' => $g['name'],
            'description' => $g['seo']['description'],
            'url' => $home,
            'logo' => asset('images/logo-ortsburg.webp'),
            'image' => [asset('images/og-image.jpg'), asset('images/header.jpg'), asset('images/schnitzel.jpg')],
            'telephone' => $c['phone_link'],
            'email' => $c['email'],
            'priceRange' => $g['seo']['price_range'],
            'currenciesAccepted' => 'EUR',
            'servesCuisine' => ['Österreichisch', 'Kärntner Küche', 'Wirtshausküche'],
            'foundingDate' => (string) $g['since'],
            'founder' => ['@type' => 'Person', 'name' => $g['owner']],
            'legalName' => $g['legal']['firmenname'] ?? null,
            'vatID' => $g['legal']['uid'] ?? null,
            'globalLocationNumber' => $g['legal']['gln'] ?? null,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $c['street'],
                'postalCode' => $c['zip'],
                'addressLocality' => $c['city'],
                'addressRegion' => 'Kärnten',
                'addressCountry' => 'AT',
            ],
            'geo' => $g['seo']['geo'] ? [
                '@type' => 'GeoCoordinates',
                'latitude' => $g['seo']['geo']['lat'],
                'longitude' => $g['seo']['geo']['lng'],
            ] : null,
            'hasMap' => $c['google_profile'],
            'openingHoursSpecification' => collect($g['opening_hours'])->map(fn ($h, $iso) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => self::SCHEMA_DAYS[$iso],
                'opens' => $h[0],
                'closes' => $h[1] === '24:00' ? '23:59' : $h[1],
            ])->values()->all(),
            'acceptsReservations' => 'True',
            'potentialAction' => [
                '@type' => 'ReserveAction',
                'target' => ['@type' => 'EntryPoint', 'urlTemplate' => $home.'#reservieren', 'inLanguage' => 'de-AT'],
                'result' => ['@type' => 'FoodEstablishmentReservation', 'name' => 'Tischreservierung'],
            ],
            'amenityFeature' => collect($g['rooms'])->map(fn ($room) => [
                '@type' => 'LocationFeatureSpecification',
                'name' => $room['title'],
                'value' => true,
            ])->all(),
            'hasMenu' => self::menu($home),
            'sameAs' => $g['seo']['same_as'] ?: null,
        ], fn ($v) => $v !== null);

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $restaurant,
                [
                    '@type' => 'WebSite',
                    '@id' => $home.'#website',
                    'url' => $home,
                    'name' => $g['name'],
                    'inLanguage' => 'de-AT',
                    'publisher' => ['@id' => $home.'#restaurant'],
                ],
            ],
        ];
    }

    private static function menu(string $home): array
    {
        $g = config('gasthaus');

        $section = fn (string $name, array $items) => [
            '@type' => 'MenuSection',
            'name' => $name,
            'hasMenuItem' => array_map(fn ($i) => array_filter([
                '@type' => 'MenuItem',
                'name' => trim($i['name'].' '.($i['size'] ?? '')),
                'description' => $i['desc'] ?? null,
                'offers' => ['@type' => 'Offer', 'price' => number_format($i['price'], 2, '.', ''), 'priceCurrency' => 'EUR'],
            ]), $items),
        ];

        return [
            '@type' => 'Menu',
            'name' => 'Speise- und Getränkekarte',
            'url' => $home.'#speisekarte',
            'inLanguage' => 'de-AT',
            'hasMenuSection' => [
                ...array_map(fn ($c) => $section($c['title'], $c['items']), $g['menu']),
                ...array_map(fn ($s) => $section('Special '.$s['day'], $s['items']), $g['specials']),
                ...array_map(fn ($c) => $section($c['title'], $c['items']), $g['drinks']),
            ],
        ];
    }
}
