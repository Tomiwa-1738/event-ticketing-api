<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\loginRequest;
use App\Http\Requests\registerRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class authController extends Controller
{
    public function register(registerRequest $request){

        $user = User::create([
            'name' => $request->name,
            'email' =>$request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registered successfully.',
            'data' => ['user' => $user, 'token' => $token],
        ], 201);

       
    }

    public function login(loginRequest $request){
        if (! Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Credentials.',
            ], 401);
        }

        $user = user::where('email',$request->email)->firstOrFail();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Logged in successfully',
            'data' => ['user' => $user, 'token' => $token]
        ]);

    }

    public function logout(){
        request()->user()->currentAccessToken()->delete();

        return response()->json(['success'=> true, 'message' => 'Logged out successfully.']);

        
    }

    public function user(){

        return response()->json(['success' => true, 'data' => request()->user()]);
    }


    


}
