<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegistationOtp;
use App\Models\EmailOtp;
use App\Models\User;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller {

    use ApiResponse;




    public function userRegister(Request $request) {

        $validator = Validator::make($request->all(), [
            'first_name'           => 'required|string|max:255',
            'last_name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'phone'=>'required|numeric',
            'password'       => [
                'required',
                'string',
                'min:8',
                Password::min(8)->mixedCase(),
            ],
            'role'=>'required|string',
            'company_name'=>'nullable|string'
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), "Validation Error", 422);
        }

        try {
            // Find the user by ID
            $user                 = new User();
            $user->first_name           = $request->input('first_name');
            $user->last_name           = $request->input('last_name');
            $user->email          = $request->input('email');
            $user->company_name          = $request->input('company_name');
            $user->password       = Hash::make($request->input('password'));
            $user->role = $request->input('role');
            $user->phone = $request->input('phone');
            $user->save();

            $token = JWTAuth::fromUser($user);
            $user->setAttribute('token', $token);

            return $this->success($user, 'Registered successfully.', 201);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }




}
