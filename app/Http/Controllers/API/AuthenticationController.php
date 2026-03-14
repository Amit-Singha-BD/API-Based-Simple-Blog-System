<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthenticationController extends Controller {
    public function login(Request $request){
        $validatedData = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:8|max:20',
        ], [
            'email.required' => 'The email address is required.',
            'email.email'    => 'Please provide a valid email address.',

            'password.required' => 'The password is required.',
            'password.min'      => 'The password must be at least 8 characters long.',
            'password.max'      => 'The password may not be greater than 20 characters.',
        ]);

        if($validatedData->fails()){
            return response()->json([
                'status'  => false,
                'message' => 'Validation error.',
                'errors'  => $validatedData->errors()
            ], 422);
        }

        if(!Auth::attempt($request->only('email', 'password'))){
            return response()->json([
                'status'  => false,
                'message' => 'Invalid credentials.'
            ], 401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $token = $user->createToken('access_token')->accessToken;

        return response()->json([
            'status'  => true,
            'message' => 'Login successful.',
            'data'    => [
                'user'  => $user,
                'token' => $token,
            ]
        ], 200);
    }
}
