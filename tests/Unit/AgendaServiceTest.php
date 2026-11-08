<?php

namespace Tests\Unit;

use App\Models\Location;
use App\Models\User;
use App\Repositories\AgendaRepository;
use App\Services\AgendaService;
use Illuminate\Validation\ValidationException;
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

    public function test_request_cannot_be_scheduled_outside_leader_working_hours(): void
    {
        $repository = Mockery::mock(AgendaRepository::class);
        $repository->shouldNotReceive('activeLocation');
        $repository->shouldNotReceive('requestConflict');

        $this->expectException(ValidationException::class);

        (new AgendaService($repository))->createRequest(
            Mockery::mock(User::class),
            [
                'leader_id' => 10,
                'agenda_date' => '2026-11-10',
                'start_time' => '06:59',
                'end_time' => '08:00',
            ]
        );
    }

    public function test_request_cannot_overlap_a_scheduled_agenda_for_the_same_leader(): void
    {
        $repository = Mockery::mock(AgendaRepository::class);
        $repository->shouldReceive('activeLocation')
            ->once()
            ->with(3)
            ->andReturn(new Location(['name' => 'Ruang Rapat']));
        $repository->shouldReceive('requestConflict')
            ->once()
            ->with(10, '2026-11-10', '09:00', '10:00', null)
            ->andReturnTrue();

        $this->expectException(ValidationException::class);

        (new AgendaService($repository))->createRequest(
            Mockery::mock(User::class),
            [
                'leader_id' => 10,
                'location_id' => 3,
                'agenda_date' => '2026-11-10',
                'start_time' => '09:00',
                'end_time' => '10:00',
            ]
        );
    }
}
