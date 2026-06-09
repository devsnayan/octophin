<?php

namespace App\Http\Controllers\Backend\Fact;

use App\Http\Controllers\Controller;
use App\Models\FactVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VideoFactController extends Controller
{
    public function allVideos(){
        if(Auth::user()->role == 'admin'){
            $videos = FactVideo::select('id','user_id','video_title','video_slug','status')->orderBy('id','desc')->get();
            return view('backend.pages.fact.video.videos',compact('videos'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $videos = FactVideo::select('id','video_title','video_slug','status')->where('user_id',Auth::id())->orderBy('id','desc')->get();
            return view('frontend.pages.users.facts.video.all',compact('videos'));
        }
        
    }

    public function viewVideo($slug){
        if(Auth::user()->role == 'admin'){
            $view = FactVideo::select('user_id','video_title','video_slug','tags','video_link','status')->where('video_slug',$slug)->first();
            return view('backend.pages.fact.video.view_video',compact('view'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $view = FactVideo::select('video_title','video_slug','tags','video_link','status')->where('video_slug',$slug)->first();
            return view('frontend.pages.users.facts.video.view',compact('view'));
        }
    }

    public function editVideo($slug){
        if(Auth::user()->role == 'admin'){
            $edit = FactVideo::select('video_title','video_slug','video_link','tags','status')->where('video_slug',$slug)->first();
            return view('backend.pages.fact.video.edit_video',compact('edit'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $edit = FactVideo::select('video_title','video_slug','video_link','tags','status')->where('user_id',Auth::id())->where('video_slug',$slug)->first();
            return view('frontend.pages.users.facts.video.edit',compact('edit'));
        }

        
    }

    public function updateVideo(Request $request, $slug){
        $request->validate([
            'video_title' => 'required',
            'video_link' => 'required',
        ]);

        FactVideo::where('video_slug',$slug)->update([
            'video_title' => $request->video_title,
            'video_link' => $request->video_link,
            'tags' => $request->tags,
            'status' => $request->status,
        ]);


        $notification = array(
            'messege' => 'Video Details Updated',
            'alert-type' => 'success'
        );

        return redirect()->route('video.facts')->with($notification);
    }

    public function removeVideo($slug){
        FactVideo::where('video_slug',$slug)->delete();
        $notification = array(
            'messege' => 'Video Removed',
            'alert-type' => 'warning'
        );

        return redirect()->route('video.facts')->with($notification);
    }

    public function addVideo(){
        return view('backend.pages.fact.video.add_new_video');
    }

    public function storeVideo(Request $request){
        $request->validate([
            'video_title' => 'required|unique:fact_videos',
            'video_link' => 'required',
        ]);

        $insertVideo =  FactVideo::create([
            'user_id' => Auth::id(),
            'video_title' => trim($request->video_title),
            'video_link' => trim($request->video_link),
            'tags' => $request->tags,
        ]);

        if($insertVideo == true){
            $notification = array(
                'messege' => 'Video Fact Inserted',
                'alert-type' => 'success'
            );
            return redirect()->route('video.facts')->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->back()->with($notification);
        }
    }
}
