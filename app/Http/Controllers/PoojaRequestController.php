<?php

namespace App\Http\Controllers;

use App\Models\PoojaRequest;
use Illuminate\Http\Request;

class PoojaRequestController extends Controller
{
    public function index(){
        $poojas = PoojaRequest::all();
        return view('poojarequest.index',compact('poojas'));
    }
    public function pooja_create(){
        return view('poojarequest.create');
    }
    public function pooja_store(Request $request){
        $poojas=$request->validate([
            'name'=>'required'
        ]);
        PoojaRequest::create($poojas);
        return redirect()->route('poojarequest_index');
    }
    public function pooja_approve($id){
        $poojaRequest = PoojaRequest::find($id);
        if ($poojaRequest) {
            $poojaRequest->status = 'Approve';
            $poojaRequest->save();
            return redirect()->back()->with('success', 'Pooja request approved successfully.');
        }
        return redirect()->back()->with('error', 'Pooja request not found.');
    }
    public function pooja_decline($id){
        $decline=PoojaRequest::find($id);
        if($decline){
            $decline->status='Decline';
            $decline->save();
            return redirect()->back()->with('success','Pooja request pending successfully.');
        }
        return redirect()->back()->with('error', 'Pooja request not found.');
    }
    public function pooja_destory($id){
        $delete=PoojaRequest::find($id);
        $delete->delete();
        return redirect()->back();
    }
}
