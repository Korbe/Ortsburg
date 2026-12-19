<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_llms_txt_lists_the_gasthaus(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/markdown; charset=utf-8')
            ->assertSee('# Gasthaus Ortsburg', false)
            ->assertSee('/llms-full.txt', false);
    }

    public function test_llms_full_contains_menu_with_prices_and_hours(): void
    {
        $this->get('/llms-full.txt')
            ->assertOk()
            ->assertSee('Wiener Schnitzel')
            ->assertSee('17,90 €')
            ->assertSee('Montag: Ruhetag')
            ->assertSee('Donnerstag: 10:00 – 24:00 Uhr');
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
        $this->get('/')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_production_robots_and_meta_allow_indexing_but_hide_admin(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')
            ->assertSee('Allow: /')
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));

        $this->get('/')->assertSee('content="index, follow', false);
        $this->get('/login')->assertSee('content="noindex, nofollow"', false);
    }

    public function test_sitemap_lists_public_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<loc>'.url('/').'/</loc>', false)
            ->assertSee('<loc>'.url('/impressum').'</loc>', false)
            ->assertDontSee('/admin');
    }

    public function test_home_has_valid_restaurant_schema_and_social_tags(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="'.url('/').'/">', $html);
        $this->assertStringContainsString('og:image" content="'.asset('images/og-image.jpg'), $html);

        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $m);
        $schema = json_decode($m[1] ?? '', true);

        $this->assertSame('Restaurant', $schema['@graph'][0]['@type']);
        $this->assertSame('9614', $schema['@graph'][0]['address']['postalCode']);
        $this->assertCount(4, $schema['@graph'][0]['openingHoursSpecification']);
        $this->assertNotEmpty($schema['@graph'][0]['hasMenu']['hasMenuSection']);
    }
}
