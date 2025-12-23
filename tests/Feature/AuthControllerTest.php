<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_register_route(): void
    {
        $response = $this->postJson('api/register', [
            'name' => 'enusnata', 
            'email' => 'enusnata@gmail.com',
            'cpf' => '700.963-574-95', 
            'password' => 'password',
            'device_name' => 'smartphone']);

        $response->assertStatus(Response::HTTP_CREATED);
    }

    public function test_login_route(): void
    {
        $response = $this->postJson('api/login', [
            'email' => 'enusnata@gmail.com',
            'password' => 'password',
            'device_name' => 'smartphone']);

        $response->assertStatus(Response::HTTP_CREATED);
    }
}
