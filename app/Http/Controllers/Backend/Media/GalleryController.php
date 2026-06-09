<?php

namespace App\Http\Controllers\Backend\Media;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{

    public function gallery(){
        $gallery = Gallery::select('social_image','media_description','social_link','id')->get();
        return view('backend.pages.socials.gallery',compact('gallery'));
    }

    public function addMedia(){
        return view('backend.pages.socials.add');
    }

    public function storeMedia(Request $request){
        $request->validate([
            'social_image' => 'required|mimes:jpg,jpeg,png,webp'
        ]);

        $host = $_SERVER['HTTP_HOST'];

        $mediaPath = $request->file('social_image')->store('public/gallery/image');
        $mediaPathOne = explode('/',$mediaPath)[1];
        $mediaPathTwo = explode('/',$mediaPath)[2];
        $mediaPathThree = explode('/',$mediaPath)[3];
        $mediaLocation = "http://".$host."/storage/".$mediaPathOne."/".$mediaPathTwo."/".$mediaPathThree;

        Gallery::create([
            'social_image' => $mediaLocation,
            'media_description' => $request->media_description,
            'social_link' => $request->social_link,
        ]);

        session()->flash('success','Added Image To Gallery');
        return redirect()->route('gallery');
    }

    public function removeGallery($id){
        Gallery::where('id',$id)->delete();
        session()->flash('success','Gallery Removed');
        return back();
    }
}
