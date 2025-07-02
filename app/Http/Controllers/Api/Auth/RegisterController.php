<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegistationOtp;
use App\Mail\VerifyEmail;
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
use Illuminate\Support\Str;

class RegisterController extends Controller {

    use ApiResponse;

    public function userRegister(Request $request) {

        $rules = [
            'email'          => 'required|email|unique:users,email',
            'phone'=>'required|numeric',
            'password'       => [
                'required',
                'string',
                'min:8',
                Password::min(8)->mixedCase(),
            ],
            'agree_to_terms'=> 'required|boolean',
        ];

        if($request->role == 'company'){
            $rules['company_name'] = 'required|string';
        }

        if($request->role == 'ugc'){
            $rules['first_name'] = 'required|string|max:255';
            $rules['last_name'] = 'required|string|max:255';
        }

        $validator=Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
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
            $user->agree_to_terms = $request->input('agree_to_terms');
            $user->verification_token = Str::random(10);
            $user->token_expires_at = Carbon::now()->addMinutes(1);
            $user->save();

            // $token = JWTAuth::fromUser($user);
            // $user->setAttribute('token', $token);

            $verificationUrl = url('/api/verify-email/' . $user->verification_token);

            Mail::to($user->email)->send(new VerifyEmail($verificationUrl,$user));

            return $this->success($user, 'We have sent you an email to verify your email.', 201);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function verifyEmail($token){
        try{

            $user=User::where('verification_token', $token)->first();

            if($user->email_verified_at) {
                return $this->error([], 'Email already verified.', 422);
            }
            if (!$user) {
                return $this->error([], 'Invalid verification token.', 422);
            }


            // Check if the token has expired
            if ($user->token_expires_at < Carbon::now()) {
                return $this->error([], 'Token has been expired', 422);
            }

            $user->email_verified_at = Carbon::now();
            $user->token_expires_at = null;
            $user->save();

            $token = JWTAuth::fromUser($user);
            $user->setAttribute('token', $token);

            return redirect()->away('https://yourfrontend.com/email-verified-successfully');

        }catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }




}
