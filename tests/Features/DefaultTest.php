<?php

namespace Tests\Features;

use Tests\TestCase;

class DefaultTest extends TestCase
{
    public function test_the_application_returns_a_successful_response()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}