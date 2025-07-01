<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    use ApiResponse;

    public function index(){
        $user=auth()->user();

        $companyProfile=User::select('id','first_name','last_name','phone','email','role','company_name')->with('companyProfile','userDetails')->where('id',$user->id)->first();

        if(!$companyProfile){
            return $this->error([],'Company Profile not find',422);
        }




        return $this->success($companyProfile,'Company Profile Details.',200);
    }
}
