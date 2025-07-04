<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;

class UGCCreatorController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $users = User::select('id', 'first_name', 'last_name', 'email', 'phone', 'avatar')->with(['ugcProfile:id,user_id,pets,gender,age,diet', 'userDetails', 'ugcProfile.ugcInterests:id,interest_id,ugc_profile_id', 'ugcProfile.ugcInterests.interest:id,name'])
            ->where('role', 'ugc')
            ->get()
            ->map(function ($user) {
                if ($user->ugcProfile && $user->ugcProfile->pets) {
                    // Decode pets JSON string
                    $user->ugcProfile->pets = json_decode($user->ugcProfile->pets, true);
                }

                return $user;
            });

        if ($users->isEmpty()) {
            return $this->error([], 'Not found any ugc creators.', 404);
        }

        return $this->success($users, 'Fetched all ugc creators.', 200);
    }
}
