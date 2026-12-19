<?php

namespace Tests\Feature;

use App\Models\PageEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    private const IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withHeaders(['User-Agent' => self::IPHONE, 'Accept-Language' => 'de-AT,de;q=0.9']);
    }

    public function test_page_view_is_recorded_without_personal_data(): void
    {
        $this->travelTo(now()->setTime(14, 37, 12));
        $this->get('/', ['Referer' => 'https://www.google.com/search?q=gasthaus'])->assertOk();

        $event = PageEvent::sole();
        $this->assertSame(['view', '/', 'google.com', 'Handy', 'Safari', 'iOS', 'de-AT'], [
            $event->type, $event->target, $event->referrer, $event->device, $event->browser, $event->os, $event->language,
        ]);
        $this->assertSame('14:00:00', $event->occurred_at->format('H:i:s'));
        $this->assertStringNotContainsString('127.0.0.1', $event->toJson());
        $this->assertStringNotContainsString('AppleWebKit', $event->toJson());
    }

    public function test_visitor_id_is_stable_within_a_day_but_changes_the_next_day(): void
    {
        $this->travelTo(now()->setTime(12, 0));
        $this->get('/');
        $this->get('/impressum');
        $this->travel(1)->days();
        $this->get('/');

        [$a, $b, $c] = PageEvent::orderBy('id')->pluck('visitor')->all();
        $this->assertSame($a, $b);
        $this->assertNotSame($a, $c);
    }

    #[DataProvider('ignoredHeaders')]
    public function test_bots_and_opted_out_visitors_are_not_counted(array $headers): void
    {
        $this->get('/', $headers)->assertOk();
        $this->postJson('/statistik', ['type' => 'click', 'target' => 'telefon'], $headers)->assertNoContent();

        $this->assertSame(0, PageEvent::count());
    }

    public static function ignoredHeaders(): array
    {
        return [
            'Googlebot' => [['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)']],
            'Do Not Track' => [['DNT' => '1']],
            'Global Privacy Control' => [['Sec-GPC' => '1']],
        ];
    }

    public function test_logged_in_team_is_not_counted(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertOk();

        $this->assertSame(0, PageEvent::count());
    }

    public function test_clicks_and_sections_are_recorded_without_cookies(): void
    {
        $response = $this->postJson('/statistik', ['type' => 'click', 'target' => 'telefon'])->assertNoContent();
        $this->postJson('/statistik', ['type' => 'section', 'target' => 'speisekarte'])->assertNoContent();

        $this->assertSame([], $response->headers->getCookies());
        $this->assertSame(['telefon', 'speisekarte'], PageEvent::orderBy('id')->pluck('target')->all());
    }

    public function test_unknown_targets_and_foreign_sites_are_rejected(): void
    {
        $this->postJson('/statistik', ['type' => 'click', 'target' => 'quatsch'])->assertUnprocessable();
        $this->postJson('/statistik', ['type' => 'view', 'target' => '/'])->assertUnprocessable();
        $this->postJson('/statistik', ['type' => 'click', 'target' => ['x']])->assertUnprocessable();
        $this->postJson('/statistik', ['type' => 'click', 'target' => 'telefon'], ['Sec-Fetch-Site' => 'cross-site'])->assertForbidden();

        $this->assertSame(0, PageEvent::count());
    }

    public function test_many_clicks_do_not_block_reservations_or_login(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/statistik', ['type' => 'click', 'target' => 'speisekarte'])->assertNoContent();
        }

        $this->postJson('/reservierung', [])->assertUnprocessable();
        $this->postJson('/login', [])->assertUnprocessable();
    }

    public function test_visit_after_logout_is_counted(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
        $this->get('/')->assertOk();

        $this->assertSame(1, PageEvent::count());
    }

    public function test_dashboard_warns_if_own_browser_is_not_counted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/statistik')->assertInertia(fn (AssertableInertia $page) => $page->where('ownBrowserOptedOut', false));
        $this->get('/admin/statistik', ['DNT' => '1'])->assertInertia(fn (AssertableInertia $page) => $page->where('ownBrowserOptedOut', true));
    }

    public function test_old_entries_are_deleted(): void
    {
        $this->get('/');
        $this->travel(13)->months();
        $this->get('/impressum');

        $this->assertSame(['/impressum'], PageEvent::pluck('target')->all());
    }

    public function test_dashboard_shows_totals_and_recent_visitors(): void
    {
        $this->get('/admin/statistik')->assertRedirect('/login');

        $this->get('/', ['Referer' => 'https://www.google.com/']);
        $this->postJson('/statistik', ['type' => 'section', 'target' => 'speisekarte']);
        $this->postJson('/statistik', ['type' => 'click', 'target' => 'telefon']);
        $this->postJson('/statistik', ['type' => 'click', 'target' => 'telefon']);

        $this->actingAs(User::factory()->create());

        foreach (['heute', '7', '30', '365'] as $period) {
            $this->get("/admin/statistik?zeitraum={$period}")->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Stats')
                ->where('period', $period)
                ->where('totals', ['visitors' => 1, 'views' => 1, 'clicks' => 2, 'reservations' => 0])
                ->where('series', fn ($series) => $series->sum('visitors') === 1 && $series->sum('clicks') === 2)
                ->where('sources', [['label' => 'google.com', 'total' => 1]])
                ->where('recent.0.sections.0.label', 'Speisekarte')
                ->where('recent.0.clicks.0', ['label' => 'Telefonnummer', 'count' => 2]));
        }
    }
}
