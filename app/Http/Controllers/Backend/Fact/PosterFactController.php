<?php

namespace App\Http\Controllers\Backend\Fact;

use App\Http\Controllers\Controller;
use App\Models\FactPoster;
use App\Models\PosterImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class PosterFactController extends Controller
{
    public function allPosters(){
        if(Auth::user()->role == 'admin'){
            $posters = FactPoster::select('id','user_id','poster_slug','poster_title','featured_image')->get();
            return view('backend.pages.fact.poster.all',compact('posters'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $posters = FactPoster::select('id','user_id','poster_slug','poster_title','featured_image')->where('user_id',Auth::id())->get();
            return view('frontend.pages.users.facts.poster.all',compact('posters'));
        }
    }


    public function storePoster(Request $request){
        $request->validate([
            'poster_title' => 'required|unique:fact_posters',
            'featured_image' => 'required|mimes:jpeg,jpg,png,webp',
        ]);
        $host = $_SERVER['HTTP_HOST'];
        $coverPath = $request->file('featured_image')->store('public/fact/posters/featured');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];
        $imgNameFour = explode('/',$coverPath)[4];
        $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

        FactPoster::create([
            'user_id' => Auth::id(),
            'poster_title' => $request->poster_title,
            'featured_image' => $coverLocation,
        ]);


        session()->flash('success','Poster Created');
        return back();
    }

    public function editPoster($slug){
        if(Auth::user()->role == 'admin'){
            $edit = FactPoster::select('id','user_id','poster_slug','poster_title','featured_image')->where('poster_slug',$slug)->first();
            return view('backend.pages.fact.poster.edit',compact('edit'));
        }elseif(Auth::user()->role == 'user' && Auth::user()->status == 1){
            $poster = FactPoster::select('id','user_id','poster_slug','poster_title','featured_image')->where('poster_slug',$slug)->where('user_id',Auth::id())->first();
            return view('frontend.pages.users.facts.poster.edit',compact('poster'));
        }
    }

    public function updatePoster(Request $request, $slug){
        if($request->hasFile('featured_image')){
            $oldCover = $request->old_image;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/fact/posters/featured/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $host = $_SERVER['HTTP_HOST'];
            $coverPath = $request->file('featured_image')->store('public/fact/posters/featured');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];
            $imgNameFour = explode('/',$coverPath)[4];
            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;
        
            FactPoster::where('poster_slug',$slug)->update([
                'featured_image' => $coverLocation,
            ]);

        }

        FactPoster::where('poster_slug',$slug)->update([
            'poster_title' => $request->poster_title,
        ]);
        
        if(Auth::user()->role == 'admin'){
            FactPoster::where('poster_slug',$slug)->update([
                'status' => $request->status
            ]);
            
        }else{
             FactPoster::where('poster_slug',$slug)->update([
                'status' => 0
            ]);
        }
        

        session()->flash('success','Poster Updated Successfully');

        return redirect()->route('fact.poster');
    }


    public function addImage($slug){
        if(Auth::user()->role == 'admin'){
            $poster = FactPoster::where('poster_slug',$slug)->select('id')->first();
            $id = $poster->id;
            $images = PosterImage::where('fact_poster_id',$id)->get();
            return view('backend.pages.fact.poster.images',compact('images','id'));
        }else{
            $poster = FactPoster::where('poster_slug',$slug)->where('user_id',Auth::id())->select('id')->first();
            $id = $poster->id;
            $images = PosterImage::where('fact_poster_id',$id)->get();
            return view('frontend.pages.users.facts.poster.add_image',compact('images','id'));
        }
    }

    public function storeImage(Request $request){
        $request->validate([
            'fact_poster_id' => 'required',
            'poster_image' => 'required|mimes:jpg,jpeg,png,webp',
        ]);

        $host = $_SERVER['HTTP_HOST'];
        $imagePath = $request->file('poster_image')->store('public/fact/posters/images');
        $imgNameOne = explode('/',$imagePath)[1];
        $imgNameTwo = explode('/',$imagePath)[2];
        $imgNameThree = explode('/',$imagePath)[3];
        $imgNameFour = explode('/',$imagePath)[4];
        $imageLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

        PosterImage::create([
            'fact_poster_id' => $request->fact_poster_id,
            'poster_image' => $imageLocation,
        ]);

        session()->flash('success','Image Added Successfully');

        return back();
    }

    public function removePoster($slug){
        if(Auth::user()->role=='admin'){
            FactPoster::where('poster_slug',$slug)->delete();
            return back();
        }else{
            FactPoster::where('poster_slug',$slug)->where('user_id',Auth::id())->delete();
            return back();
        }
    }

    public function removeImage($id){
        $id = Crypt::decrypt($id);
        PosterImage::where('id',$id)->delete();
        return back();
    }
}
