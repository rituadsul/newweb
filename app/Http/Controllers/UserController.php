<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;

class UserController extends Controller
{
    public function index(Request $request){
        // return $request;


        $request = $request->validate([
            'name'=> 'required',
            'email'=> 'required|email|unique:users,email',
            'phone'=> 'required|digits:10',
            'password'=> 'required|min:8'
        ],
        [
            'email.unique'=> 'Account already Exist try logging in'
        ]
    );

        // dd($request);

        User::create($request);

        return redirect()->back()->with('success','Successfully Submitted');
        
    }

    public function login(Request $request){

       // $data = User::where('email',$request->email)->first();

       // if($data && HASH::check($request->password,$data->password)){

        $cred = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required'
        ]);

        if(Auth::attempt($cred))
        {
            $request->session()->regenerate();
            $user = Auth::user();

            $found = Application::where('user_id',$user->id)->first();

            return view('index',compact('user','found'))->with('success','Logged in Successfully');

        }

        return redirect()->back()->with('error','Soemthing went wrong');

    }


}
