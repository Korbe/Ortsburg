<?php

/*
| Besucherstatistik – ohne Cookies und ohne fremde Dienste.
| Nur hier gelistete Seiten, Abschnitte und Klicks werden gezählt.
| Änderungen an Umfang oder Speicherdauer auch in der Datenschutzerklärung nachziehen!
*/

return [

    // Einzelne Einträge werden nach so vielen Monaten gelöscht
    'retention_months' => 12,

    'pages' => [
        '/' => 'Startseite',
        '/impressum' => 'Impressum',
        '/datenschutz' => 'Datenschutz',
    ],

    // id der <section> auf der Startseite
    'sections' => [
        'speisekarte' => 'Speisekarte',
        'specials' => 'Wochen-Specials',
        'raeume' => 'Festsaal & Terrasse',
        'reservieren' => 'Reservierung',
        'besuch' => 'Anfahrt & Zeiten',
    ],

    'clicks' => [
        'telefon' => 'Telefonnummer',
        'email' => 'E-Mail-Adresse',
        'route' => 'Route planen',
        'reservieren' => 'Tisch reservieren',
        'speisekarte' => 'Zur Speisekarte',
        'specials' => 'Menü: Wochen-Specials',
        'raeume' => 'Menü: Festsaal & Terrasse',
        'besuch' => 'Menü: Anfahrt & Zeiten',
        'tab-speisen' => 'Karte: Speisen',
        'tab-getraenke' => 'Karte: Getränke',
        'original-speisekarte' => 'Speisekarte (Original)',
        'original-getraenkekarte' => 'Getränkekarte (Original)',
    ],

];
