<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function all(){
        if(Auth::user()->role == 'admin'){
            $users = User::select('id','name','email','role','user_type')->where('role','!=','admin')->where('status',1)->get();
            return view('backend.pages.users.all',compact('users'));
        }
        return back();
    }


    public function requested(){
        if(Auth::user()->role == 'admin'){
            $pendings = User::select('id','name','email','role','user_type')->where('role','!=','admin')->where('status',0)->get();
            return view('backend.pages.users.requested',compact('pendings'));
        }
        
    }

    public function details($id){
        $user = User::with('user')->where('id',$id)->first();
        return view('backend.pages.users.details',compact('user'));
    }

    public function changeRole($id){
        $user = User::select('id','name','role','user_type')->where('id',$id)->first();
        return view('backend.pages.users.user_role_edit',compact('user'));
    }

    public function updateRole(Request $request, $id){
        $role = User::findOrFail($id);
        $role->role = $request->role;
        $role->user_type = $request->user_type;

        if($request->role == 'student' && $request->user_type != 'student'){
            session()->flash('danger','Invalid Input. User type should be student for the student role');
            return back();
        }

        $role->save();

        session()->flash('success','Role Updated');
        return redirect()->route('all.users');
    }

    public function userApproved($id){
        User::where('id',$id)->update(['status' => 1]);
        return back();
    }

    public function userRemoved($id){
        User::where('id',$id)->delete();
        return back();
    }
}
