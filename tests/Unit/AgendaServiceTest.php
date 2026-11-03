<?php

namespace Tests\Unit;

use App\Models\User;
use App\Repositories\AgendaRepository;
use App\Services\AgendaService;
use Mockery;
use Tests\TestCase;

class AgendaServiceTest extends TestCase
{
    public function test_pemohon_history_is_scoped_to_the_authenticated_user(): void
    {
        $repository = Mockery::mock(AgendaRepository::class);
        $repository->shouldReceive('agendaHistory')
            ->once()
            ->with(25)
            ->andReturn('scoped-history');

        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 25;
        $user->shouldReceive('hasRole')->with('pemohon')->andReturnTrue();

        $result = (new AgendaService($repository))->agendaHistory($user);

        $this->assertSame('scoped-history', $result);
    }
}
