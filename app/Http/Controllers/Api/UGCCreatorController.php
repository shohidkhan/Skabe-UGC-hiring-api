<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Review;
use App\Models\UGCProfile;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class UGCCreatorController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        // return $request->all('gender');
        $query = User::query()
            ->select('id', 'first_name', 'last_name', 'avatar')
            // ->with( [
            //     'ugcProfile:id,user_id,gender,age,min_price,designation',
            //     'userDetails:id,user_id,country_id,description_language_id',
            //     'userDetails.country:id,name',
            //     'ugcProfile.ugcInterests:id,interest_id,ugc_profile_id',
            //     'ugcProfile.ugcInterests.interest:id,name',
            //     'ugcProfile.review'
            // ])
            ->where('id' ,'!==' , auth()->user()->id)
            ->with('ugcProfile.review')
            ->where('role', 'ugc')
            ->whereHas('ugcProfile', function ($query) {
                $query->whereNotNull('min_price');
            });
        // ->whereHas('ugcProfile.review',function($q){
        //     $q->sum('rating');
        // });




        // Filter: Gender
        if ($request->filled('gender')) {
            $query->whereHas('ugcProfile', function ($q) use ($request) {
                $q->whereIn('gender', $request->gender);
            });
        }
        // Filter: Country
        if ($request->filled('country_id')) {
            $query->whereHas('userDetails', function ($q) use ($request) {
                $q->where('country_id', $request->country_id);
            });
        }

        //language interest
        if ($request->filled('language_id')) {
            $query->whereHas('userDetails', function ($q) use ($request) {
                $q->where('description_language_id', $request->language_id);
            });
        }

        // Filter: Interest
        if ($request->filled('interest_id')) {
            $query->whereHas('ugcProfile.ugcInterests', function ($q) use ($request) {
                $q->where('interest_id', $request->interest_id);
            });
        }

        // Filter: Age Range
        if ($request->filled(['from_age', 'to_age'])) {
            $query->whereHas('ugcProfile', function ($q) use ($request) {
                $q->whereBetween('age', [$request->from_age, $request->to_age]);
            });
        }

        // Filter: Product Price Range
        if ($request->filled(['from_price', 'to_price'])) {
            $query->whereHas('ugcProfile', function ($q) use ($request) {
                $q->whereBetween('min_price', [$request->from_price, $request->to_price]);
            });
        }

        // Filter: Product Language


        $users = $query->paginate(10);

        // $reviewCount = $users->withCount('ugcProfile.review');

        // $reviews  = Review::with('company:id,user_id','company.user:id,company_name')->where('ugc_creator_id',$users->ugcProfile->id)->get();
        // $reviewsCount = Review::with('company:id,user_id','company.user:id,company_name')->where('ugc_creator_id',$user->ugcProfile->id)->count();

        // $sumOfReviews  =  Review::with('company:id,user_id','company.user:id,company_name')->where('ugc_creator_id',$ugcCreator->id)->sum('rating');
        // if($sumOfReviews > 0 ){
        //     $totalReview = round( $sumOfReviews / $reviewsCount);
        // }else{
        //     $totalReview = 0;
        // }


        foreach ($users as $profile) {
            $ugcData = $profile->ugcProfile;
            $ugcData->total_review = $ugcData->review->count();
            $avg_review_rating = $ugcData->review->avg('rating');
            $ugcData->avg_review_rating = round($avg_review_rating, 1);
        }

        if ($users->isEmpty()) {
            return $this->error([], 'Not found any UGC creators.', 200);
        }

        return $this->success($users, 'Fetched all UGC creators.', 200);
    }

    public function allCreators()
    {
        $ugcCreators = UGCProfile::select('id', 'user_id', 'views')->with([
            'user:id,first_name,last_name',
            'user.userDetails:id,user_id,country_id',
            'user.userDetails.country:id,name',
            'ugcInterests:id,ugc_profile_id,interest_id',
            'ugcInterests.interest:id,name'
        ])->simplePaginate(1);

        if ($ugcCreators->isEmpty()) {
            return $this->error([], 'Not found any UGC creators.', 200);
        }

        return $this->success($ugcCreators, 'Fetched all UGC creators.', 200);
    }

    public function creatorDetails($id)
    {
        $ugcCreator = UGCProfile::with([
            'user',
            'user.userDetails',
            'user.userDetails.descriptionLanguage',
            'user.userDetails.country',
            'user.userDetails.nativeLanguage',
        ])->where('id', $id)->first();

        if (!$ugcCreator) {
            return $this->error([], 'not found Creator details.', 422);
        }

        if(auth()->user()->id !== $ugcCreator->user_id) {
            $ugcCreator->update([
                'views' => $ugcCreator->views + 1,
            ]);
        }



        $products = Product::where('ugc_creator_id', $ugcCreator->id)->get();

        $ugcPortfolio =  Portfolio::where('user_id', $ugcCreator->user_id)->get();

        $reviews  = Review::with('company:id,user_id', 'company.user:id,company_name')->where('ugc_creator_id', $ugcCreator->id)->get();
        $reviewsCount = Review::where('ugc_creator_id', $ugcCreator->id)->count();

        $sumOfReviews  =  Review::where('ugc_creator_id', $ugcCreator->id)->sum('rating');
        if ($sumOfReviews > 0) {
            $totalReview = round($sumOfReviews / $reviewsCount);
        } else {
            $totalReview = 0;
        }

        // return $totalReview;
        $data = [
            'about' => [
                'data' => $ugcCreator,
                'type' => 'about',
            ],

            'portfolios' => [
                'type' => 'portfolio',
                'data' => $ugcPortfolio,
            ],
            'services' => [
                'type' => 'services',
                'data' => $products,
            ],
            'reviews' => $reviews,
            'reviewsCount' => $reviewsCount,
            'reviewPoint' => $totalReview,
        ];

        if (!$ugcCreator) {
            return $this->error([], 'Not found any UGC creators.', 200);
        }

        return $this->success($data, 'Fetched all UGC creators.', 200);
    }

    // public function index()
    // {
    //     $users = User::select('id', 'first_name', 'last_name', 'email', 'phone', 'avatar')->with(['ugcProfile:id,user_id,pets,gender,age,diet', 'userDetails', 'ugcProfile.ugcInterests:id,interest_id,ugc_profile_id', 'ugcProfile.ugcInterests.interest:id,name'])
    //         ->where('role', 'ugc')
    //         ->get()
    //         ->map(function ($user) {
    //             if ($user->ugcProfile && $user->ugcProfile->pets) {
    //                 // Decode pets JSON string
    //                 $user->ugcProfile->pets = json_decode($user->ugcProfile->pets, true);
    //             }

    //             return $user;
    //         });

    //     if ($users->isEmpty()) {
    //         return $this->error([], 'Not found any ugc creators.', 422);
    //     }

    //     return $this->success($users, 'Fetched all ugc creators.', 200);
    // }
}
