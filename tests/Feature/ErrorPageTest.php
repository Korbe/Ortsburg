<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    public function test_unknown_page_shows_styled_404(): void
    {
        $this->get('/diese-seite-gibt-es-nicht')
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Error')
                ->where('status', 404)
                ->has('contact.phone'));
    }

    public function test_json_requests_keep_json_errors(): void
    {
        $this->getJson('/diese-seite-gibt-es-nicht')->assertNotFound()->assertJsonStructure(['message']);
    }
}
