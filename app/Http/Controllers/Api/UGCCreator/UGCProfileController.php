<?php

namespace App\Http\Controllers\Api\UGCCreator;

use App\Http\Controllers\Controller;
use App\Models\UGCInterest;
use App\Models\UGCProfile;
use App\Models\User;
use App\Models\UserDetails;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UGCProfileController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $user = auth()->user();

        $ugcProfile = User::select('id', 'phone', 'email', 'role', 'first_name', 'last_name','avatar')->with(
            'ugcProfile:id,user_id,pets,gender,diet,age,stripe_account_id,stripe_account_status,designation,min_price,bio,is_available', 'ugcProfile.ugcInterests:id,ugc_profile_id,interest_id',
            'ugcProfile.ugcInterests.interest:id,name',
            'userDetails:id,user_id,currency_id,country_id,address,postal_code,state,description_language_id,native_language_id,registration_date',
            'userDetails.descriptionLanguage:id,name',
            'userDetails.nativeLanguage:id,name',
            'userDetails.currency:id,name,code',
            'userDetails.country:id,name')
            ->where('id', $user->id)->first();

        if ($ugcProfile->ugcProfile && $ugcProfile->ugcProfile->pets) {
            $ugcProfile->ugcProfile->pets = json_decode($ugcProfile->ugcProfile->pets, true);
        }

        if (! $ugcProfile) {
            return $this->error([], 'Ugc Creator Profile not find', 200);
        }

        return $this->success($ugcProfile, 'UGC Creator Profile Details.', 200);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'currency_id' => 'required|exists:currencies,id',
            'country_id' => 'required|exists:countries,id',
            'address' => 'nullable|string',
            'postal_code' => 'nullable|numeric',
            'state' => 'nullable|string',
            'description_language_id' => 'nullable|exists:languages,id',
            'native_language_id' => 'nullable|exists:languages,id',
            'pets' => 'nullable|array',
            'gender' => 'nullable',
            'age' => 'nullable|numeric',
            'diet' => 'nullable|string',
            'interest_id' => 'nullable|array',
            'min_price' => 'required|numeric',
            'designation' =>'required|string',
            'avatar' => 'nullable|mimes:jpg,png,gif',
            'is_available' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        DB::beginTransaction();

        try {
            $user = auth()->user();

            if ($request->hasFile('avatar')) {

                if ($user->avatar) {
                    $previousImagePath = public_path($user->avatar);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }

                $image = $request->file('avatar');
                $imageName = uploadImage($image, 'User/Avatar');
            } else {
                $imageName = $user->avatar;
            }

            $user->avatar = $imageName;

            $user->save();

            $registrationDate = $user->created_at->format('Y-m-d');

            $data = $request->only([
                'currency_id',
                'country_id',
                'address',
                'postal_code',
                'state',
                'description_language_id',
                'native_language_id',
            ]);

            $data['registration_date'] = $registrationDate;
            // Update or create the user details
            UserDetails::updateOrCreate(
                ['user_id' => $user->id],
                $data
            );

            // Update or create the UGC profile
            $ugcProfile = UGCProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'pets' => json_encode($request->pets),
                    'gender' => $request->gender,
                    'age' => $request->age,
                    'diet' => $request->diet,
                    'min_price' => $request->min_price,
                    'designation' =>$request->designation,
                    'bio' =>$request->bio,
                    'is_available' => $request->is_available,
                ]
            );

            // Sync interests if provided
            if (! empty($request->interest_id)) {

               $isExistsInterests =  UGCInterest::where('ugc_profile_id',$ugcProfile->id)->exists();
               if($isExistsInterests){
                    UGCInterest::where('ugc_profile_id',$ugcProfile->id)->delete();
               }
                foreach ($request->interest_id as $interestId) {
                    UGCInterest::firstOrCreate([
                        'ugc_profile_id' => $ugcProfile->id,
                        'interest_id' => $interestId,
                    ]);
                }
            }

            DB::commit();
            return $this->success($ugcProfile, 'UGC profile updated.', 200);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }

    }

    public function updateAvailability(){

        // return "ok";
        $user = auth()->user();
        $ugcProfile = UGCProfile::where('user_id',$user->id)->first();
        if(!$ugcProfile){
            return $this->error([], 'Ugc Creator Profile not find', 200);
        }

        $ugcProfile->is_available = !$ugcProfile->is_available;
        $ugcProfile->save();

        return $this->success($ugcProfile, 'UGC profile updated.', 200);

    }
}
