<?php

/*
|--------------------------------------------------------------------------
| Gasthaus Ortsburg – Stammdaten & Speisekarte
|--------------------------------------------------------------------------
|
| Zentrale Inhalte der Landing Page. Später kann das 1:1 in Datenbank-
| Tabellen (z. B. menu_categories / menu_items) wandern – das Frontend
| erwartet dieselbe Struktur.
|
*/

return [

    'name' => 'Gasthaus Ortsburg',
    'owner' => 'Thomas Perschon',
    'since' => 2026,

    'contact' => [
        'street' => 'Vorderberg 5',
        'zip' => '9614',
        'city' => 'Vorderberg',
        'region' => 'Gailtal, Kärnten',
        'country' => 'Österreich',
        'phone' => '0650 5222753',
        'phone_link' => '+436505222753',
        'email' => 'perschon.t@gmail.com',
        // „Route planen“: Navigation direkt zum Haus
        'maps_url' => 'https://www.google.com/maps/dir/?api=1&destination=46.59570612819892,13.52295954245621',
        // Google-Unternehmensprofil (Bewertungen, Fotos, Öffnungszeiten)
        'google_profile' => 'https://maps.app.goo.gl/8ZUrYhNqSR1CDgyK9',
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'title' => 'Kärntner Wirtshaus in Vorderberg im Gailtal · Gasthaus Ortsburg',
        'description' => 'Gasthaus Ortsburg in Vorderberg im Gailtal (Kärnten): Kärntner Wirtshausküche mit Schnitzel, Kasnudeln & Schweinsbraten, großer Festsaal für Feiern und Sonnenterrasse. Do–So 10–24 Uhr – jetzt online reservieren.',
        'price_range' => '€€',
        // Koordinaten fürs Restaurant-Schema (Google Maps → Rechtsklick auf den Ort). null = weglassen.
        'geo' => ['lat' => 46.59570612819892, 'lng' => 13.52295954245621],
        // Profile, die zum Gasthaus gehören (Facebook, Instagram, Google-Unternehmensprofil …)
        'same_as' => [
            'https://maps.app.goo.gl/8ZUrYhNqSR1CDgyK9',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Impressum
    |--------------------------------------------------------------------------
    | Werte mit null werden im Impressum als „[noch zu ergänzen]“ markiert.
    | Bitte mit Thomas abklären und eintragen (siehe Gewerbeschein / GISA-Auszug).
    */
    'legal' => [
        'rechtsform' => 'Einzelunternehmen',
        'taetigkeit' => 'Gastgewerbe – Betrieb eines Gasthauses mit Festsaal und Terrasse.',
        'kammer' => 'Wirtschaftskammer Kärnten, Fachgruppe Gastronomie',
        // laut Gewerbedatenbank
        'firmenname' => 'Thomas Perschon',
        'uid' => 'ATU56444555',
        'gln' => '9110022382808',      // GLN der öffentlichen Verwaltung
        'gisa' => [],                  // eine oder mehrere GISA-Zahlen
        'behoerde' => 'Bezirkshauptmannschaft Hermagor',
        'bildrechte' => 'Die auf dieser Website verwendeten Bilder wurden entweder selbst erstellt oder mithilfe von Künstlicher Intelligenz (KI) generiert.',
    ],

    // ISO-Wochentag (1 = Montag … 7 = Sonntag) => [von, bis]
    'opening_hours' => [
        4 => ['10:00', '24:00'],
        5 => ['10:00', '24:00'],
        6 => ['10:00', '24:00'],
        7 => ['10:00', '24:00'],
    ],

    'reservations' => [
        'slot_minutes' => 30,
        // letzter reservierbarer Slot liegt so viele Minuten vor Sperrstunde
        'last_slot_before_close' => 90,
        // Online-Reservierungen für heute frühestens so viele Minuten im Voraus
        'lead_minutes' => 60,
        // wie weit im Voraus online reserviert werden kann
        'booking_window_days' => 60,
        // größere Gruppen bitte telefonisch (Festsaal)
        'max_guests' => 20,
        // Betriebsurlaub / geschlossene Gesellschaft, Format YYYY-MM-DD
        'closed_dates' => [],
        // an diese Adresse gehen neue Reservierungsanfragen (Standard: Kontakt-E-Mail)
        'notify_email' => env('RESERVATION_NOTIFY_EMAIL', 'perschon.t@gmail.com'),
    ],

    'rooms' => [
        [
            'key' => 'festsaal',
            'title' => 'Großer Festsaal',
            'text' => 'Hochzeiten, Taufen, Geburtstage, Vereinsfeiern oder Firmenfeste – unser großer Festsaal bietet Platz für richtig große Runden. Wir kümmern uns um Essen, Getränke und alles drumherum.',
        ],
        [
            'key' => 'gaststube',
            'title' => 'Gaststube',
            'text' => 'Rund 150 m² gemütliche Gaststube zum Einkehren, Essen und Zusammensitzen – ob zum Mittagessen, auf ein Bier nach der Arbeit oder zum Sonntagsbraten mit der Familie.',
        ],
        [
            'key' => 'terrasse',
            'title' => 'Sonnenterrasse',
            'text' => 'Im Sommer sitzt man bei uns draußen: mit Blick auf die Gailtaler Berge, einem kühlen Radler und einer Portion Kasnudeln.',
        ],
    ],

    'menu' => [
        [
            'title' => 'Hauptspeisen',
            'image' => 'schnitzel',
            'items' => [
                ['name' => 'Wiener Schnitzel', 'desc' => 'mit Pommes oder Kartoffelsalat und gemischtem Salat', 'price' => 17.90],
                ['name' => 'Cordon bleu', 'desc' => 'mit Pommes oder Kartoffelsalat und gemischtem Salat', 'price' => 18.90],
                ['name' => 'Grillteller', 'desc' => 'mit Schweinefleisch, Rindfleisch und Putenfleisch, dazu Pommes, Reis und gemischtem Salat', 'price' => 18.90],
                ['name' => 'Jägerpfanne', 'desc' => 'Schweinsmedaillons, Spätzle, Speckbohnen und gemischtem Salat', 'price' => 18.90],
                ['name' => 'Champignon', 'desc' => 'Panierte Champignon mit Sauce Tatare und grünem Salat', 'price' => 16.90],
            ],
        ],
        [
            'title' => 'Nudelgerichte',
            'image' => 'lasagne',
            'items' => [
                ['name' => 'Kärntner Kasnudeln', 'size' => '3 Stk.', 'desc' => 'mit grünem Salat', 'price' => 14.90],
                ['name' => 'Kärntner Fleischnudeln', 'size' => '3 Stk.', 'desc' => 'mit grünem Salat', 'price' => 14.90],
                ['name' => 'Tomaten-Mozzarella-Nudeln', 'size' => '3 Stk.', 'desc' => 'mit grünem Salat', 'price' => 14.90],
                ['name' => 'Käsespätzle', 'desc' => 'Spätzle mit verschiedenen Käsesorten und Röstzwiebel, dazu grüner Salat', 'price' => 14.90],
                ['name' => 'Lasagne', 'desc' => 'mit gemischtem Salat', 'price' => 16.90],
                ['name' => 'Spaghetti Bolognese', 'desc' => 'mit gemischtem Salat', 'price' => 16.50],
            ],
        ],
        [
            'title' => 'Suppen',
            'image' => 'suppe',
            'items' => [
                ['name' => 'Rindsuppe', 'desc' => 'mit Frittaten oder Leberknödel', 'price' => 4.90],
                ['name' => 'Kaspressknödelsuppe', 'price' => 5.50],
                ['name' => 'Knoblauchcremesuppe', 'price' => 5.20],
            ],
        ],
        [
            'title' => 'Süßes',
            'image' => 'kaiserschmarrn',
            'items' => [
                ['name' => 'Apfelstrudel', 'desc' => 'mit Schlag', 'price' => 6.50],
                ['name' => 'Topfenstrudel', 'desc' => 'mit Schlag', 'price' => 6.50],
                ['name' => 'Kaiserschmarrn', 'desc' => 'mit Rosinen und Apfelmus', 'price' => 13.90],
            ],
        ],
    ],

    'specials' => [
        [
            'day' => 'Freitags',
            'iso_day' => 5,
            'image' => 'forelle',
            'items' => [
                ['name' => 'Calamari fritti', 'desc' => 'mit Pommes, Sauce Tatare, Zitronenspalte und gemischtem Salat', 'price' => 19.90],
                ['name' => 'Calamari gegrillt', 'desc' => 'mit Petersilienkartoffeln, Knoblauch-Kräuterbutter und gemischtem Salat', 'price' => 21.90],
                ['name' => 'Geräucherte Forelle', 'desc' => 'warm serviert mit Kartoffeln nach Art des Hauses, Oberskren und grünem Salat', 'price' => 19.90],
            ],
        ],
        [
            'day' => 'Samstags',
            'iso_day' => 6,
            'image' => 'backhendl',
            'items' => [
                ['name' => 'Backhendl', 'desc' => 'Halbes Huhn paniert, mit Pommes und gemischtem Salat', 'price' => 18.90],
            ],
        ],
        [
            'day' => 'Sonntags',
            'iso_day' => 7,
            'image' => 'schweinsbraten',
            'items' => [
                ['name' => 'Schweinsbraten', 'desc' => 'vom Bauch und Schopf, mit Semmelknödel, Sauerkraut und gemischtem Salat', 'price' => 18.90],
            ],
        ],
    ],

    'drinks' => [
        [
            'title' => 'Bier & Radler',
            'image' => 'bier',
            'items' => [
                ['name' => 'Bier vom Fass', 'size' => '0,3 l', 'price' => 3.90],
                ['name' => 'Bier vom Fass', 'size' => '0,5 l', 'price' => 4.50],
                ['name' => 'Radler', 'size' => '0,3 l', 'price' => 3.90],
                ['name' => 'Radler', 'size' => '0,5 l', 'price' => 4.50],
            ],
        ],
        [
            'title' => 'Wein & Spritzer',
            'image' => 'wein',
            'items' => [
                ['name' => 'Weißwein', 'desc' => 'Hauswein', 'size' => '1/8 l', 'price' => 3.00],
                ['name' => 'Rotwein', 'desc' => 'Hauswein', 'size' => '1/8 l', 'price' => 3.00],
                ['name' => 'Weißer Spritzer', 'size' => '1/4 l', 'price' => 3.50],
                ['name' => 'Roter Spritzer', 'size' => '1/4 l', 'price' => 3.50],
                ['name' => 'Aperol Spritzer', 'size' => '0,25 l', 'price' => 4.50],
            ],
        ],
        [
            'title' => 'Alkoholfreie Getränke',
            'image' => 'softdrinks',
            'items' => [
                ['name' => 'Trixi Cola', 'size' => '0,3 l', 'price' => 3.50],
                ['name' => 'Trixi Orange', 'size' => '0,3 l', 'price' => 3.50],
                ['name' => 'Trixi Kräuter', 'size' => '0,3 l', 'price' => 3.50],
                ['name' => 'Trixi Himbeer', 'size' => '0,3 l', 'price' => 3.50],
                ['name' => 'Eistee Pfirsich', 'size' => '0,3 l', 'price' => 3.50],
                ['name' => 'Apfelsaft gespritzt', 'size' => '0,3 l', 'price' => 3.00],
                ['name' => 'Apfelsaft gespritzt', 'size' => '0,5 l', 'price' => 4.00],
                ['name' => 'Orangensaft', 'size' => '0,3 l', 'price' => 3.50],
                ['name' => 'Mineralwasser', 'size' => '0,3 l', 'price' => 3.00],
                ['name' => 'Mineralwasser', 'size' => '0,5 l', 'price' => 3.50],
            ],
        ],
        [
            'title' => 'Kaffee & Tee',
            'image' => 'kaffee',
            'items' => [
                ['name' => 'Verlängerter', 'price' => 3.00],
                ['name' => 'Espresso', 'price' => 2.50],
                ['name' => 'Cappuccino', 'price' => 3.50],
                ['name' => 'Latte Macchiato', 'price' => 3.90],
                ['name' => 'Heiße Schokolade', 'price' => 3.90],
                ['name' => 'Tee', 'desc' => 'verschiedene Sorten', 'price' => 2.50],
            ],
        ],
        [
            'title' => 'Spirituosen & Schnäpse',
            'image' => 'schnaps',
            'items' => [
                ['name' => 'Obstler', 'size' => '2 cl', 'price' => 3.00],
                ['name' => 'Marillenschnaps', 'size' => '2 cl', 'price' => 3.00],
                ['name' => 'Williamsbirne', 'size' => '2 cl', 'price' => 3.00],
                ['name' => 'Zwetschke', 'size' => '2 cl', 'price' => 3.00],
                ['name' => 'Apfelstrudel Likör', 'size' => '2 cl', 'price' => 3.00],
                ['name' => 'Zirbenschnaps', 'size' => '2 cl', 'price' => 3.00],
                ['name' => 'Baileys', 'size' => '2 cl', 'price' => 3.00],
                ['name' => 'Jägermeister', 'size' => '2 cl', 'price' => 3.00],
            ],
        ],
    ],

];
