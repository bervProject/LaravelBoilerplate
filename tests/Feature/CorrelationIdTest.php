<?php

namespace Tests\Feature;

use Tests\TestCase;

class CorrelationIdTest extends TestCase
{
    public function testGeneratesCorrelationId()
    {
        $response = $this->get('/');

        $this->assertNotEmpty($response->headers->get('X-Correlation-ID'));
    }

    public function testReusesValidIncomingCorrelationId()
    {
        $response = $this->get('/', ['X-Correlation-ID' => 'abc-123']);

        $response->assertHeader('X-Correlation-ID', 'abc-123');
    }

    public function testReplacesInvalidIncomingCorrelationId()
    {
        $response = $this->get('/', ['X-Correlation-ID' => "bad id\n<x>"]);

        $this->assertNotEquals("bad id\n<x>", $response->headers->get('X-Correlation-ID'));
    }
}
