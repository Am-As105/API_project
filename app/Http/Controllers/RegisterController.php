<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function  register(Request $request)
    {
        $user =  User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' =>  Hash::make($request->password),
            
        ]); 
        
        $gentoken = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'Registered',
            'success' => true ,
            'data' => [
                'user' =>$user,
                'token' => $gentoken,
            ]
            
            
            

        ]);
        
        
    }
}
