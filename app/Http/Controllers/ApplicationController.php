<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(Request $request){
        // return $request;

        
        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'phone'=>'required|digits:10',
            'dob'=>'nullable|date',
            'gender'=>'required',
            'address'=>'required',
        ]);

        // return $data;

        $found = Application::where('user_id',$request->user_id)->first();

        if($found){
        
        Application::where('user_id',$request->user_id)->update($data);

        }else{

            $data['user_id'] = Auth::id();

            Application::create($data);
        }


        return redirect()->back()->with('success','Saved Successfully');
    }
}
