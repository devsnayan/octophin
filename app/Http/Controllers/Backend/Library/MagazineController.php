<?php

namespace App\Http\Controllers\Backend\Library;

use App\Http\Controllers\Controller;
use App\Models\Magazine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MagazineController extends Controller
{
    public function allMagazines(){
        $magazines = Magazine::select('id','magazine_title','magazine_slug','cover_image','status')->orderBy('id','asc')->get();
        return view('backend.pages.library.magazine.magazines',compact('magazines'));
    }

    public function magazinesJSON(){
        return Magazine::select('id','magazine_title','magazine_slug')->get();
    }

    public function viewMagazine($slug){
        $view = Magazine::select('magazine_title','magazine_slug','short_description','cover_image','status')->where('magazine_slug',$slug)->first();
        return view('backend.pages.library.magazine.view_magazine',compact('view'));
    }

    public function editMagazine($slug){
        $edit = Magazine::select('magazine_title','magazine_slug','short_description','cover_image','status')->where('magazine_slug',$slug)->first();
        return view('backend.pages.library.magazine.edit_magazine',compact('edit'));
    }

    public function updateMagazine(Request $request, $slug){
        $request->validate([
            'magazine_title' => 'required',
            'short_description' => 'required',
            'cover_image' => 'mimes:jpg,jpeg,png,webp',
        ]);

        $title = $request->magazine_title;
        $description = $request->short_description;
        $host = $_SERVER['HTTP_HOST'];

        if($request->hasFile('cover_image')){
            $oldCover = $request->oldCover;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/library/magazine/covers/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $coverPath = $request->file('cover_image')->store('public/library/magazine/covers');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];
            $imgNameFour = explode('/',$coverPath)[4];

            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

            Magazine::where('magazine_slug',$slug)->update([
                'cover_image' => $coverLocation,
            ]);
        }

        Magazine::where('magazine_slug',$slug)->update([
                'magazine_title' => $title,
                'short_description' => $description,
            ]);


        $notification = array(
            'messege' => 'Magazine Details Update',
            'alert-type' => 'success'
        );

        return redirect()->route('library.magazine')->with($notification);
    }

    public function removeMagazine($slug){
        Magazine::where('magazine_slug',$slug)->delete();
        $notification = array(
            'messege' => 'Magazine Removed',
            'alert-type' => 'warning'
        );

        return redirect()->route('library.magazine')->with($notification);
    }

    public function addMagazine(){
        return view('backend.pages.library.magazine.add_new_magazine');
    }

    public function storeMagazine(Request $request){
        $request->validate([
            'magazine_title' => 'required|unique:magazines',
            'short_description' => 'required',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
        ]);

        $coverPath = $request->file('cover_image')->store('public/library/magazine/covers');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];
        $imgNameFour = explode('/',$coverPath)[4];

        $host = $_SERVER['HTTP_HOST'];

        $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

        $insertMagazine =  Magazine::create([
            'magazine_title' => trim($request->magazine_title),
            'short_description' => trim($request->short_description),
            'cover_image' => trim($coverLocation),
        ]);

        if($insertMagazine == true){
            $notification = array(
                'messege' => 'Magazine Inserted Successful',
                'alert-type' => 'success'
            );
            return redirect()->route('library.magazine')->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->back()->with($notification);
        }
    }

    public function translate($slug){
        if(Auth::user()->role == 'admin'){
            $mag = Magazine::where('magazine_slug',$slug)->select('magazine_slug','magazine_title','title_bn','short_description','description_bn')->first();
            return view('backend.pages.library.magazine.translate',compact('mag'));
        }

        return back();
    }

    public function translated(Request $request, $slug){
        if(Auth::user()->role == 'admin'){
            Magazine::where('magazine_slug',$slug)->update([
                'title_bn' => $request->title_bn,
                'description_bn' => $request->description_bn,
            ]);

            return back();
        }

        return back();
    }
}
