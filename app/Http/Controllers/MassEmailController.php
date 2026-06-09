<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MassEmail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\MassMail;

class MassEmailController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }


    public function mailBox(){
        $users = User::where('email','!=',Auth::user()->email)->where('user_type','!=','super')->get();
        return view ('backend.pages.mass_email',compact('users'));
    }

    public function sentEmail(Request $request){
        // dd($request->file('file_attached'));
        $receivers = $request->receiver_email;
        $count = count($receivers);

        for($i=0; $i<$count; $i++){  
        
            $attachedFile = $request->file('file_attached')->store('public/mass_emails/attached');
            $attachedFileOne = explode('/',$attachedFile)[1];
            $attachedFileTwo = explode('/',$attachedFile)[2];
            $attachedFileThree = explode('/',$attachedFile)[3];
            $host = $_SERVER['HTTP_HOST'];
            $attachedFileLocation = "http://".$host."/storage/".$attachedFileOne."/".$attachedFileTwo."/".$attachedFileThree;


            $data = MassEmail::create([
                'sender_id' => Auth::id(),
                'receiver_email' => $receivers[$i],
                'subject' => $request->subject,
                'message_body' => $request->message_body,
                'file_attached' => $attachedFileLocation,
                'message_date' => Carbon::now(),
            ]);

            Mail::to($receivers[$i])->send(new MassMail($data));
        }

        session()->flash('success','Sent Mass Mail To Users');
        return back();

    }
}
