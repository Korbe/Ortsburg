<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * Maschinenlesbare Dateien für Suchmaschinen und KI-Assistenten.
 * Alles wird aus config/gasthaus.php erzeugt – ändern sich Preise oder
 * Öffnungszeiten, sind llms.txt & Co. automatisch aktuell.
 */
class SeoController extends Controller
{
    private const DAYS = [1 => 'Montag', 2 => 'Dienstag', 3 => 'Mittwoch', 4 => 'Donnerstag', 5 => 'Freitag', 6 => 'Samstag', 7 => 'Sonntag'];

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Allow: /',
                'Disallow: /admin',
                'Disallow: /login',
                'Disallow: /passwort-vergessen',
                'Disallow: /passwort-zuruecksetzen',
                '',
                'Sitemap: '.url('/sitemap.xml'),
            ]
            // Test-/Entwicklungsumgebungen nie indexieren lassen
            : ['User-agent: *', 'Disallow: /'];

        return $this->text(implode("\n", $lines)."\n");
    }

    public function sitemap(): Response
    {
        $lastmod = date('Y-m-d', filemtime(config_path('gasthaus.php')));
        $urls = [
            ['loc' => url('/').'/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => url('/impressum'), 'priority' => '0.2', 'changefreq' => 'yearly'],
            ['loc' => url('/datenschutz'), 'priority' => '0.2', 'changefreq' => 'yearly'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= "  <url><loc>{$u['loc']}</loc><lastmod>{$lastmod}</lastmod>"
                ."<changefreq>{$u['changefreq']}</changefreq><priority>{$u['priority']}</priority></url>\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /** Kurzfassung nach https://llmstxt.org */
    public function llms(): Response
    {
        $g = config('gasthaus');
        $c = $g['contact'];

        $md = "# {$g['name']}\n\n"
            ."> {$g['seo']['description']}\n\n"
            ."Wirtshaus von {$g['owner']} in {$c['street']}, {$c['zip']} {$c['city']} ({$c['region']}, {$c['country']}), eröffnet {$g['since']}. "
            ."Geöffnet {$this->hoursSentence()} Montag bis Mittwoch Ruhetag. Tischreservierung online (in 30-Minuten-Schritten) oder telefonisch unter {$c['phone']}.\n\n"
            ."## Website\n\n"
            .'- [Startseite]('.url('/').'): Speisekarte, Wochen-Specials, Festsaal & Terrasse, Anfahrt und Öffnungszeiten'."\n"
            .'- [Speisekarte]('.url('/#speisekarte').'): Hauptspeisen, Nudelgerichte, Suppen, Süßes und Getränke mit Preisen'."\n"
            .'- [Tisch reservieren]('.url('/#reservieren').'): Online-Reservierungsanfrage, Bestätigung per E-Mail'."\n"
            .'- [Anfahrt]('.$c['maps_url'].'): Route in Google Maps'."\n"
            .'- [Google-Profil]('.$c['google_profile'].'): Bewertungen und Fotos auf Google Maps'."\n\n"
            ."## Details\n\n"
            .'- [Vollständige Informationen inkl. aller Gerichte und Preise]('.url('/llms-full.txt').")\n\n"
            ."## Optional\n\n"
            .'- [Impressum]('.url('/impressum').")\n"
            .'- [Datenschutz]('.url('/datenschutz').")\n";

        return $this->text($md, 'text/markdown');
    }

    /** Ausführliche Fassung mit kompletter Speise- und Getränkekarte. */
    public function llmsFull(): Response
    {
        $g = config('gasthaus');
        $c = $g['contact'];
        $r = $g['reservations'];

        $md = "# {$g['name']}\n\n> {$g['seo']['description']}\n\n";

        $md .= "## Auf einen Blick\n\n"
            ."- **Inhaber:** {$g['owner']}\n"
            ."- **Eröffnet:** {$g['since']}\n"
            ."- **Adresse:** {$c['street']}, {$c['zip']} {$c['city']}, {$c['region']}, {$c['country']}\n"
            ."- **Telefon:** {$c['phone']} ({$c['phone_link']})\n"
            ."- **E-Mail:** {$c['email']}\n"
            .'- **Website:** '.url('/')."\n"
            ."- **Küche:** Österreichische und Kärntner Wirtshausküche\n"
            ."- **Preisniveau:** {$g['seo']['price_range']} (Speisen ca. ".$this->priceSpan()." €)\n\n";

        $md .= "## Öffnungszeiten\n\n";
        foreach (self::DAYS as $iso => $day) {
            $h = $g['opening_hours'][$iso] ?? null;
            $md .= "- {$day}: ".($h ? "{$h[0]} – {$h[1]} Uhr" : 'Ruhetag')."\n";
        }
        $md .= "\n";

        $md .= "## Räumlichkeiten\n\n";
        foreach ($g['rooms'] as $room) {
            $md .= "### {$room['title']}\n\n{$room['text']}\n\n";
        }

        $md .= "## Reservierung\n\n"
            .'- Online unter '.url('/#reservieren')." – Anfrage wird vom Gasthaus bestätigt, der Gast erhält eine E-Mail.\n"
            ."- Zeiten in {$r['slot_minutes']}-Minuten-Schritten an allen Öffnungstagen, bis zu {$r['booking_window_days']} Tage im Voraus.\n"
            ."- Online bis {$r['max_guests']} Personen; größere Gruppen und Feiern im Festsaal bitte telefonisch unter {$c['phone']}.\n\n";

        $md .= "## Speisekarte\n\nAlle Preise in Euro inkl. MwSt.\n\n";
        foreach ($g['menu'] as $cat) {
            $md .= $this->section($cat['title'], $cat['items']);
        }

        $md .= "## Wochen-Specials\n\n";
        foreach ($g['specials'] as $special) {
            $md .= $this->section($special['day'], $special['items']);
        }

        $md .= "## Getränkekarte\n\n";
        foreach ($g['drinks'] as $cat) {
            $md .= $this->section($cat['title'], $cat['items']);
        }

        $md .= "## Anfahrt\n\n"
            ."{$g['name']}, {$c['street']}, {$c['zip']} {$c['city']} im Gailtal, Kärnten.\n"
            ."Route: {$c['maps_url']}  \nGoogle-Profil: {$c['google_profile']}  \nKoordinaten: {$g['seo']['geo']['lat']}, {$g['seo']['geo']['lng']}\n\n"
            ."## Häufige Fragen\n\n"
            ."**Wann hat das Gasthaus Ortsburg geöffnet?**  \n".ucfirst($this->hoursSentence())." Montag bis Mittwoch ist Ruhetag.\n\n"
            ."**Kann man einen Tisch reservieren?**  \nJa, online über die Website oder telefonisch unter {$c['phone']}.\n\n"
            ."**Gibt es einen Saal für Feiern?**  \nJa, einen großen Festsaal für Hochzeiten, Taufen, Geburtstage, Vereins- und Firmenfeiern. Anfragen bitte telefonisch.\n\n"
            ."**Gibt es eine Terrasse?**  \nJa, im Sommer eine Sonnenterrasse mit Blick auf die Gailtaler Berge.\n";

        return $this->text($md, 'text/markdown');
    }

    private function section(string $title, array $items): string
    {
        $out = "### {$title}\n\n";
        foreach ($items as $item) {
            $extra = collect([$item['size'] ?? null, $item['desc'] ?? null])->filter()->implode(', ');
            $out .= "- {$item['name']}".($extra ? " ({$extra})" : '').': '.number_format($item['price'], 2, ',', '.')." €\n";
        }

        return $out."\n";
    }

    private function hoursSentence(): string
    {
        $hours = config('gasthaus.opening_hours');
        $days = array_keys($hours);
        [$from, $to] = reset($hours);

        return 'von '.self::DAYS[min($days)].' bis '.self::DAYS[max($days)]." jeweils {$from} – {$to} Uhr.";
    }

    private function priceSpan(): string
    {
        $prices = collect(config('gasthaus.menu'))->flatMap(fn ($c) => array_column($c['items'], 'price'));

        return number_format($prices->min(), 0, ',', '.').'–'.number_format($prices->max(), 0, ',', '.');
    }

    private function text(string $body, string $type = 'text/plain'): Response
    {
        return response($body, 200, [
            'Content-Type' => "{$type}; charset=utf-8",
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
