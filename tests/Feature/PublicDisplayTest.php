<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicDisplayTest extends TestCase
{
    public function test_public_display_route_is_not_protected_by_authentication(): void
    {
        $route = collect(app('router')->getRoutes()->getRoutes())
            ->first(fn ($route) => $route->getName() === 'display.agendas');

        $this->assertNotNull($route);
        $this->assertSame('display/jadwal-pimpinan', $route->uri());
        $this->assertNotContains('auth', $route->gatherMiddleware());
    }
}
