<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\User;
use App\Models\UserDetails;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CompanyProfileController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $user = auth()->user();

        $companyProfile = User::with('companyProfile', 'companyProfile.category','userDetails','userDetails.descriptionLanguage','userDetails.nativeLanguage','userDetails.currency', 'userDetails.country')->where('id', $user->id)->first();

        if (! $companyProfile) {
            return $this->error([], 'Company Profile not find', 422);
        }

        return $this->success($companyProfile, 'Company Profile Details.', 200);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'currency_id' => 'required|exists:currencies,id',
            'country_id' => 'required|exists:countries,id',
            'address' => 'nullable|string',
            'postal_code' => 'nullable|numeric',
            'state' => 'nullable|string',
            'description_language' => 'nullable|string',
            'native_language' => 'nullable|string',
            'tag_line' => 'nullable|string',
            'website' => 'nullable|url',
            'category_id' => 'nullable|exists:categories,id',
            'avatar' => 'nullable|mimes:jpg,png,gif'
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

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

            $registrationDate = Carbon::parse($user->created_at)->format('Y-m-d');
            UserDetails::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'currency_id' => $request->currency_id,
                    'country_id' => $request->country_id,
                    'address' => $request->address,
                    'postal_code' => $request->postal_code,
                    'state' => $request->state,
                    'description_language_id' => $request->description_language_id,
                    'native_language_id' => $request->native_language_id,
                    'registration_date' => $registrationDate,

                ]
            );

            CompanyProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'tag_line' => $request->tag_line,
                    'website' => $request->website,
                    'category_id' => $request->category_id,
                ]
            );

            $user->load('UserDetails','companyProfile');

            return $this->success($user, 'Company profile updated.', 200);
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }

    }
}
