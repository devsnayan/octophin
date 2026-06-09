<?php

namespace App\Http\Controllers\Backend\Fact;

use App\Http\Controllers\Controller;
use App\Models\FactBlog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogFactController extends Controller
{
    public function allBlogs(){
        if(Auth::user()->role == 'admin'){
            $blogs = FactBlog::select('blog_title','user_id','blog_slug','cover_image','status')->get();
            return view('backend.pages.fact.blog.blogs',compact('blogs'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $blogs = FactBlog::select('blog_title','user_id','blog_slug','cover_image','status')->where('user_id',Auth::id())->get();
            return view('frontend.pages.users.facts.blog.all',compact('blogs'));
        }
        
    }

    public function create(){
        if(Auth::user()->role == 'admin'){
            return view('backend.pages.fact.blog.create');
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            return view('frontend.pages.users.facts.blog.add');
        }
    }

    public function store(Request $request){
        $request->validate([
            'blog_title' => 'required|unique:fact_blogs',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
            'blog_content' => 'required',
        ]);

        $host = $_SERVER['HTTP_HOST'];
        $imagePath = $request->file('cover_image')->store('public/fact/blog/cover');
        $imgNameOne = explode('/',$imagePath)[1];
        $imgNameTwo = explode('/',$imagePath)[2];
        $imgNameThree = explode('/',$imagePath)[3];
        $imgNameFour = explode('/',$imagePath)[4];
        $imageLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

        FactBlog::create([
            'user_id' => Auth::id(),
            'blog_title' => $request->blog_title,
            'blog_content' => $request->blog_content,
            'tags' => $request->tags,
            'cover_image' => $imageLocation,
        ]);

        session()->flash('success','Blog Added');

        return redirect()->route('fact.blog');

    }

    public function edit($slug){
        if(Auth::user()->role == 'admin'){
            $blog = FactBlog::where('blog_slug',$slug)->first();
        return view('backend.pages.fact.blog.edit',compact('blog'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $blog = FactBlog::where('blog_slug',$slug)->first();
            return view('frontend.pages.users.facts.blog.edit',compact('blog'));
        }
        
    }

    public function update(Request $request, $slug){
        if($request->hasFile('cover_image')){
            $oldCover = $request->old_image;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/fact/blog/cover/'.end($getCoverArray);
            Storage::delete($lastCoverElement);
            
            $host = $_SERVER['HTTP_HOST'];
            $coverPath = $request->file('cover_image')->store('public/fact/blog/cover');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];
            $imgNameFour = explode('/',$coverPath)[4];

            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

            FactBlog::where('blog_slug',$slug)->update([
                'cover_image' => $coverLocation,
            ]);
        }


        
        FactBlog::where('blog_slug',$slug)->update([
            'blog_title' => $request->blog_title,
            'blog_content' => $request->blog_content,
            'tags' => $request->tags,
        ]);
        
        if(Auth::user()->role == 'admin'){
            FactBlog::where('blog_slug',$slug)->update([
                'status' => $request->status,
            ]);
        }else{
            FactBlog::where('blog_slug',$slug)->update([
                'status' => 0,
            ]);
        }


        session()->flash('success','Blog Updated');
        return redirect()->route('fact.blog');
    }

    public function delete($slug){
        FactBlog::where('blog_slug',$slug)->delete();
        return back();
    }
}
