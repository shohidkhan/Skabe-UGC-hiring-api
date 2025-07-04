<?php

namespace App\Http\Controllers\Api\State;

use App\Http\Controllers\Controller;
use App\Models\State;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class StateController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $states = State::query();

        if ($request->country_id) {
            $states = $states->where('country_id', $request->country_id);
        }
        $states = $states->select('id', 'name', 'country_id')->get();

        if ($states->isEmpty()) {
            return $this->error([], 'states Not Found.', 422);
        }

        return $this->success($states, 'All countries .', 200);
    }
}
