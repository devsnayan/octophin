<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(Auth::user()->role == 'admin'){
            return view('backend.pages.dashboard');
        }else{
            return view('frontend.pages.users.dashboard');
        }

        // if(Auth::user()->role == 'user' && Auth::user()->user_type == 'student'){
        //     return view('frontend.student.index');
        // }
        
    }
}
