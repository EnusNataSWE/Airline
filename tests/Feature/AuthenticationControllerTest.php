<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use function Pest\Laravel\postJson;
use function Pest\Faker\fake;

uses(RefreshDatabase::class);

describe('Authentication', function () {
    test('Registered user should be able to login', function(){
        $user = User::factory()->create();
        $data = [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'e2edevice'
        ];

        postJson(route('auth.login'), $data)
            ->assertJsonStructure(['access_token'])
            ->assertStatus(Response::HTTP_CREATED);
    });

    test('Unregistered user should not be able to login', function(){
        $data = [
            'email' => fake('pt_BR')->email,
            'password' => fake('pt_BR')->password,
            'device_name' => fake('pt_BR')->name
        ];
        postJson(route('auth.login'), $data)
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    });

    test('Authenticated user should be able to logout', function(){
        $user = User::factory()->create();
        $token = $user->createToken('e2edevice')->plainTextToken;
        
        postJson(route('auth.logout'), [], ['Authorization' => "Bearer {$token}"])
            ->assertJson(['message' => 'success'])    
            ->assertOk();
    });

    test('Unauthenticated user should not be able to logout', function(){
        postJson(route('auth.logout'), [], ['Authorization' => "Bearer {1234567}"])
            ->assertJson(['message' => 'Unauthenticated.'])
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    });


});
