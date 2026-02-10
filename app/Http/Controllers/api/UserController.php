<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request){
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:6'
        ]);

        if($validated->fails()){
            return response()->json($validated->errors(), 403);
        }

        try{
            $users = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);

            // $token = $users->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'users' => $users,
                // 'token' => $token,
                'message' => 'Register Successfully' 
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                'error' => $e->getMessage()
            ], 403);
        }
    }

    public function login(Request $request){
        $validated = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|min:6'
        ]);

        if($validated->fails()){
            return response()->json($validated->errors(), 403);
        }
        
        $credentials = ['email' => $request->email, 'password' => $request->password];

        try{
            if(!Auth::attempt($request->only('email', 'password'))){
                return response()->json([
                    'error' => 'Invalid credentials'
                ], 423);
            }
            $users = User::where('email', $request->email)->firstOrFail();

           $token = $users->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'users' => $users,
                'token' => $token,
                'message' => 'Login Successfully'
            ], 200);
        }catch(\Exception $th){
            return response()->json([
                'error' => $th->getMessage()
            ], 403);
        }
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'User Logged out successfully'
        ], 200);
    }
}

