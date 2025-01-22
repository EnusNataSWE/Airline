<?php

namespace Tests\Feature;

use App\Models\Airplane;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_integration_between_database_model_factory(): void
    {
        $flight = Flight::factory()
            ->hasAttached(Airport::factory(),['status' => 'A'])
            ->create();

        $ticket = Ticket::factory()
            ->for($flight)
            ->create();

        $user = $ticket->user;
        $airplane = $flight->airplane;
        $airport = $flight->airports;

        echo $user;
        echo $airplane;
        echo $airport;

        $this->assertTrue($user != []);
        $this->assertTrue($ticket != []);
        $this->assertTrue($flight != []);
        $this->assertTrue($airplane != []);
        $this->assertTrue($airport != []);
    }
}
