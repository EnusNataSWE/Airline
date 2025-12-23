<?php

use App\Models\Airplane;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('Factories', function(){

    test('UserFactory should be able to create a user', function (){
        $user = User::factory()->create();
        expect($user)
            ->toBeInstanceOf(User::class)
            ->toHaveKeys(['id','created_at','updated_at']);
    });

    test('TicketFactory should be able to create a ticket', function(){
        $ticket = Ticket::factory()->create();
        expect($ticket)
            ->toBeInstanceOf(Ticket::class)
            ->toHaveKeys(['id','created_at','updated_at','user_id','flight_id']);
    });

    test('AirplaneFactory should be able to create a airplane', function(){
        $airplane = Airplane::factory()->create();
        expect($airplane)
            ->toBeInstanceOf(Airplane::class)
            ->toHaveKeys(['id','created_at','updated_at','number','capacity']);
    });

    test('AirportFactory should be able to create a airport', function(){
        $airport = Airport::factory()->create();
        expect($airport)
            ->toBeInstanceOf(Airport::class)
            ->toHaveKeys(['id','created_at','updated_at','name','code']);
    });

    test('FlightFactory should be able to create a flight', function(){
        $flight = Flight::factory()->create();
        expect($flight)
            ->toBeInstanceOf(Flight::class)
            ->toHaveKeys(['id','created_at','updated_at','airplane_id']);
    });

    test('Should create a register across all tables', function(){
        $flight = Flight::factory()
            ->hasAttached(Airport::factory(),['status' => 'A'])
            ->create();

        $ticket = Ticket::factory()
            ->for($flight)
            ->create();

        $user = $ticket->user;
        $airplane = $flight->airplane;
        $airports = $flight->airports;

        expect($user)
            ->toBeInstanceOf(User::class)
            ->toHaveKeys(['id','created_at','updated_at']);

        expect($ticket)
            ->toBeInstanceOf(Ticket::class)
            ->toHaveKeys(['id','created_at','updated_at','user_id','flight_id']);

        expect($airplane)
            ->toBeInstanceOf(Airplane::class)
            ->toHaveKeys(['id','created_at','updated_at','number','capacity']);

        expect($flight)
            ->toBeInstanceOf(Flight::class)
            ->toHaveKeys(['id','created_at','updated_at','airplane_id']);

        expect($airports)
            ->toBeInstanceOf(Collection::class);
    });
});
