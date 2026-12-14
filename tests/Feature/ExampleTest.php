<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_sends_guests_to_the_dashboard(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
    }
}
