<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request){

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'cpf' => ['required', 'unique:users', 'max:14'],
            'password' => ['required', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'cpf' => $request->cpf,
            'password' => Hash::make($request->password)
        ]);
 
        return response()->json([
            'data' => $user],
             Response::HTTP_CREATED);
    }

    public function login(Request $request){

        $user = User::where('email', $request->email)->first();

        dd($request->email);
        dd($user);

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', Password::defaults()],
            'device_name' => ['required']
        ]);
     
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }
     
        return response()->json([
            'access_token' => $user->createToken($request->device_name)->plainTextToken],
             Response::HTTP_CREATED);

    }

    public function logout(Request $request){

        $request->user()->currentAccessToken()->delete();

        return response()->json(
            ['message' => 'success',]
        );
    }

}
