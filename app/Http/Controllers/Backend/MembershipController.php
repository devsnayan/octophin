<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPricing;

class MembershipController extends Controller
{
    public function pricings(){
        $pricings = MembershipPricing::select('id','price_table','price','duration','fecilities','status')->get();
        return view('backend.pages.membership.pricing',compact('pricings'));
    }

    public function storePricing(Request $request){
        $request->validate([
            'price_table' => 'required',
            'price' => 'required',
            'duration' => 'required',
            'fecilities' => 'required|max:250',
        ]);

        if($request->duration != '15' || $request->duration != '30' || $request->duration != '91' || $request->duration != '182' || $request->duration != '365' || $request->duration != '730'){
            session()->flash('danger','Trying To Force Insertion');
            return back();
        }

        MembershipPricing::create([
            'price_table' => $request->price_table,
            'price' => $request->price,
            'duration' => $request->duration,
            'fecilities' => $request->fecilities,
        ]);


        session()->flash('success','Pricing Table Added');
        return back();

    }

    public function getPlanData($id){
        return MembershipPricing::where('id',$id)->select('price_table','price','duration','fecilities')->first();
    }

    public function updatePlan(Request $request){
        $request->validate([
            'price_table' => 'required',
            'price' => 'required',
            'duration' => 'required',
            'fecilities' => 'required|max:250',
        ]);

        MembershipPricing::where('id',$request->id)->update([
            'price_table' => $request->price_table,
            'price' => $request->price,
            'duration' => $request->duration,
            'fecilities' => $request->fecilities,
        ]);

        session()->flash('success','Plan Updated');
        return back();
    }

    public function deletePlan($id){
        MembershipPricing::where('id',$id)->delete();
        
        session()->flash('success','Plan Removed');
        return back();
    }
}
