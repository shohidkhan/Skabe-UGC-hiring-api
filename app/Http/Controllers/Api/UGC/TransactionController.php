<?php

namespace App\Http\Controllers\Api\UGC;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\UGCProfile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

use function Pest\Laravel\get;

class TransactionController extends Controller
{
    use ApiResponse;

    public function index(){
        // return "ok";
        $user = auth()->user();
       $ugcProfile = UGCProfile::firstWhere('user_id', $user->id);

    if ($ugcProfile) {
        $transactionHistories = Transaction::with(['ugcCreator.user'])
            ->where('ugc_creator_id', $ugcProfile->id)
            ->get();

        $totalEarn = Transaction::where('ugc_creator_id', $ugcProfile->id)
            ->sum('ugc_fee'); // Use sum instead of count if you want total earnings
    } else {
        $transactionHistories = collect();
        $totalEarn = 0;
    }




    $data = [
        'total_fee' => $totalEarn,
        'transactions' => $transactionHistories,
    ];

        return $this->success($data,'Your All transactions',201);
    }
}
