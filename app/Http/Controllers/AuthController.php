<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;  
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
       
        $user = User::create([
            "first_name" => $request -> first_name,
            'last_name' => $request -> last_name,
            'email' => $request -> email,
            'password' => $request->password, 
              'role' => 'user', 
        ]);
         $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
       
    }
    public function login(LoginRequest $request)
{
   
    $credentials = $request->only('email', 'password');
    
    
    if (!Auth::attempt($credentials)) {
        
        return response()->json([
            'message' => 'Email ou mot de passe incorrect'
        ], 401);
    }
    
    
    $user = Auth::user();
    
    
    $token = $user->createToken('auth_token')->plainTextToken;
    
    
    return response()->json([
        'message' => 'Connexion réussie',
        'user' => $user,
        'token' => $token
    ], 200);
}
public function logout(Request $request)
{
    
    $request->user()->currentAccessToken()->delete();
    
    
    return response()->json([
        'message' => 'Déconnexion réussie'
    ], 200);
}
}
