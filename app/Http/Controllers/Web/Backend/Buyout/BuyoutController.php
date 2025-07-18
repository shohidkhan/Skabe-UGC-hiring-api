<?php

namespace App\Http\Controllers\Web\Backend\Buyout;

use App\Http\Controllers\Controller;
use App\Models\Buyout;
use Illuminate\Http\Request;

class BuyoutController extends Controller
{
    public function index()
    {
        $data = Buyout::first();

        return view('backend.layouts.buyout.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'percentage' => 'required|numeric'
        ]);
        $data = Buyout::first();
        if(!$data){
            Buyout::create([
                'percentage' => $request->percentage,
            ]);
        }else{
            $data->percentage = $request->percentage;
            $data->save();
        }



        if ($data) {
            return redirect()->back()->with('t-success', 'Buyout updated successfully.');
        } else {
            return redirect()->back()->with('t-success', 'Buyout created successfully.');
        }
    }
}
