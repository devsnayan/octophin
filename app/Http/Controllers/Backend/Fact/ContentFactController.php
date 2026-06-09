<?php

namespace App\Http\Controllers\Backend\Fact;

use App\Http\Controllers\Controller;
use App\Models\FactContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContentFactController extends Controller
{
    public function allContents(){
        if(Auth::user()->role == 'admin'){
            $contents = FactContent::select('id','user_id','content_name','content_slug','cover_image','status')->orderBy('id','desc')->get();
            return view('backend.pages.fact.content.contents',compact('contents'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $contents = FactContent::select('id','user_id','content_name','content_slug','cover_image','status')->where('user_id',Auth::id())->orderBy('id','desc')->get();
            return view('frontend.pages.users.facts.content.all',compact('contents'));
        }
        
        
    }

    public function viewContent($slug){
        if(Auth::user()->role == 'admin'){
            $view = FactContent::select('content_name','content_slug','user_id','contents','cover_image','tags','status')->where('content_slug',$slug)->first();
            return view('backend.pages.fact.content.view_content',compact('view'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $view = FactContent::select('content_name','content_slug','contents','cover_image','tags','status')->where('content_slug',$slug)->where('user_id',Auth::id())->first();
            return view('frontend.pages.users.facts.content.view',compact('view'));
        }
        
    }

    public function editContent($slug){
        if(Auth::user()->role == 'admin'){
            $edit = FactContent::select('content_name','content_slug','contents','cover_image','tags','status')->where('content_slug',$slug)->first();
            return view('backend.pages.fact.content.edit_content',compact('edit'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $edit = FactContent::select('content_name','content_slug','contents','cover_image','tags','status')->where('content_slug',$slug)->first();
            return view('frontend.pages.users.facts.content.edit',compact('edit'));
        }
    }

    public function updateContent(Request $request, $slug){
        $request->validate([
            'content_name' => 'required',
            'contents' => 'required',
            'cover_image' => 'mimes:jpg,jpeg,png,webp',
        ]);

        $name = $request->content_name;
        $content = $request->contents;
        $tags = $request->tags;
        $status = $request->status;
        $host = $_SERVER['HTTP_HOST'];

        if($request->hasFile('cover_image')){
            $oldCover = $request->oldCover;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/fact/content/covers/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $coverPath = $request->file('cover_image')->store('public/fact/content/covers/');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];
            $imgNameFour = explode('/',$coverPath)[4];
            $imgNameFive = explode('/',$coverPath)[5];

            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour."/".$imgNameFive;

            FactContent::where('content_slug',$slug)->update([
                'cover_image' => $coverLocation,
            ]);
        }

        FactContent::where('content_slug',$slug)->update([
            'content_name' => $name,
            'contents' => $content,
            'tags' => $tags,
            'status' => $status,
        ]);


        $notification = array(
            'messege' => 'Content Details Updated',
            'alert-type' => 'success'
        );

        return redirect()->route('content.facts')->with($notification);
    }

    public function removeContent($slug){
        FactContent::where('content_slug',$slug)->delete();
        $notification = array(
            'messege' => 'News Removed',
            'alert-type' => 'warning'
        );

        return redirect()->route('content.facts')->with($notification);
    }

    public function addContent(){
        if(Auth::user()->role == 'admin'){
            return view('backend.pages.fact.content.add_new_content');
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            return view('frontend.pages.users.facts.content.add');
        }
        
    }

    public function storeContent(Request $request){
        $request->validate([
            'content_name' => 'required|unique:fact_contents',
            'contents' => 'required',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
        ]);

        $coverPath = $request->file('cover_image')->store('public/fact/content/covers');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];
        $imgNameFour = explode('/',$coverPath)[4];

        $host = $_SERVER['HTTP_HOST'];

        $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

        $insertContent =  FactContent::create([
            'user_id' => Auth::id(),
            'content_name' => trim($request->content_name),
            'contents' => trim($request->contents),
            'tags' => $request->tags,
            'cover_image' => $coverLocation,
        ]);

        if($insertContent == true){
            $notification = array(
                'messege' => 'Content Inserted',
                'alert-type' => 'success'
            );
            return redirect()->route('content.facts')->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->back()->with($notification);
        }
    }
}
