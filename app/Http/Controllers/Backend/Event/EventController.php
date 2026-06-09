<?php

namespace App\Http\Controllers\Backend\Event;

use App\Models\EventMail;
use App\Http\Controllers\Controller;
use App\Http\Requests\EventMailRequest;
use App\Mail\EventUserAdminMail;
use App\Models\Event;
use App\Models\EventUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function allEvents(){
        $events = Event::select('id','event_name','event_slug','cover_image','status')->orderBy('id','desc')->get();
        return view('backend.pages.event.events',compact('events'));
    }

    public function viewEvent($slug){
        $view = Event::select('event_name','event_slug','event_description','event_start_date','event_end_date','cover_image','event_link','status')->where('event_slug',$slug)->first();
        return view('backend.pages.event.view_event',compact('view'));
    }

    public function editEvent($slug){
        $edit = Event::select('event_name','event_slug','event_description','event_start_date','event_end_date','cover_image','event_link','status')->where('event_slug',$slug)->first();
        return view('backend.pages.event.edit_event',compact('edit'));
    }

    public function updateEvent(Request $request, $slug){
        $request->validate([
            'event_name' => 'required',
            'event_description' => 'required',
            'event_start_date' => 'required|date',
            'event_end_date' => 'date',
            'cover_image' => 'mimes:jpg,jpeg,png,webp',
        ]);

        if((Carbon::make($request->event_end_date)->timestamp - Carbon::make($request->event_start_date)->timestamp) < 0){
            $notification = array(
                'messege' => 'Event End Date Must Be Greater Than Event Start Date',
                'alert-type' => 'warning'
            );

            return back()->with($notification);
        }

        $name = $request->event_name;
        $description = $request->event_description;
        $startDate = $request->event_start_date;
        $endDate = $request->event_end_date;
        $link = $request->event_link;
        $status = $request->status;
        $host = $_SERVER['HTTP_HOST'];

        if($request->hasFile('cover_image')){
            $oldCover = $request->oldCover;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/events/covers/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $coverPath = $request->file('cover_image')->store('public/events/covers/');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];

            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree;

            Event::where('event_slug',$slug)->update([
                'cover_image' => $coverLocation,
            ]);
        }

        Event::where('event_slug',$slug)->update([
            'event_name' => $name,
            'event_description' => $description,
            'event_start_date' => $startDate,
            'event_end_date' => $endDate,
            'event_link' => $link,
            'status' => $status,
        ]);


        $notification = array(
            'messege' => 'Event Details Update',
            'alert-type' => 'success'
        );

        return redirect()->route('events')->with($notification);
    }

    public function removeEvent($slug){
        Event::where('event_slug',$slug)->delete();
        $notification = array(
            'messege' => 'News Removed',
            'alert-type' => 'warning'
        );

        return redirect()->route('events')->with($notification);
    }

    public function addEvent(){
        return view('backend.pages.event.add_new_event');
    }

    public function storeEvent(Request $request){
        $request->validate([
            'event_name' => 'required|unique:events',
            'event_description' => 'required',
            'event_start_date' => 'required|date',
            'event_end_date' => 'date',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
        ]);

        

        if((Carbon::make($request->event_end_date)->timestamp - Carbon::make($request->event_start_date)->timestamp) < 0){
            $notification = array(
                'messege' => 'Event End Date Must Be Greater Than Event Start Date',
                'alert-type' => 'warning'
            );

            return redirect()->route('events')->with($notification);
        }

        $coverPath = $request->file('cover_image')->store('public/events/covers');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];

        $host = $_SERVER['HTTP_HOST'];

        $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree;

        $insertEvent =  Event::create([
            'user_id' => Auth::id(),
            'event_name' => trim($request->event_name),
            'event_description' => trim($request->event_description),
            'event_start_date' => $request->event_start_date,
            'event_end_date' => $request->event_end_date,
            'event_link' => trim($request->event_link),
            'cover_image' => trim($coverLocation),
        ]);

        if($insertEvent == true){
            $notification = array(
                'messege' => 'Event Created',
                'alert-type' => 'success'
            );
            return redirect()->back()->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->route('events')->with($notification);
        }
    }

    public function registers($slug){
        $event = Event::where('event_slug', $slug)->select('id')->first();
        $registers = EventUser::where('event_id',$event->id)->paginate(10);
        return view('backend.pages.event.registers',compact('registers','slug'));
    }

    public function removeMember($id){
        EventUser::where('id',$id)->delete();
        return back();
    }

    public function bulkMail(EventMailRequest $request){
        $event = Event::where('event_slug', $request->_event)->first();
        $users = EventUser::where('event_id',$event->id)->select('email','name')->get();

        foreach($users as $user){
            $mail = EventMail::create([
                'name' => $user->name,
                'email' => $user->email,
                'mail_subject' => $request->event_mail_subject,
                'mail_body' => $request->event_mail_body,
            ]);

            Mail::to($user->email)->send(new EventUserAdminMail($mail));
        }

        session()->flash('message','Mail Sent Successful');
        return back();
    }
}
