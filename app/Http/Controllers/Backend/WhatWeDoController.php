<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\WhatWeDo;
use Illuminate\Http\Request;
use Storage;

class WhatWeDoController extends Controller
{
    public function index(){
        $dos = WhatWeDo::select('id','we_do_title','we_do_description','cover_image')->get();
        return view('backend.pages.wedo.wedos',compact('dos'));
    }


    public function store(Request $request){
        $request->validate([
            'we_do_title' => 'required|max:30',
            'we_do_description' => 'required',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
        ]);

        $coverPath = $request->file('cover_image')->store('public/we-do/covers');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];

        $host = $_SERVER['HTTP_HOST'];

        $fieLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree;


        WhatWeDo::create([
            'we_do_title' => $request->we_do_title,
            'we_do_description' => $request->we_do_description,
            'cover_image' => $fieLocation,
        ]);

        session()->flash('success','Item Added');
        return back();
    }


    public function edit($id){
        $do = WhatWeDo::select('id','we_do_title','we_do_description','cover_image')->where('id',$id)->first();
        return view('backend.pages.wedo.edit',compact('do'));
    }


    public function update(Request $request, $id){
        if($request->hasFile('cover_image')){
            $oldCover = $request->old_cover_image;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/we-do/covers/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $coverPath = $request->file('cover_image')->store('public/we-do/covers');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];

            $host = $_SERVER['HTTP_HOST'];
            
            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree;

            WhatWeDo::where('id', $id)->update([
                'cover_image' => $coverLocation,
            ]);
        }

        WhatWeDo::where('id', $id)->update([
            'we_do_title' => $request->we_do_title,
            'we_do_description' => $request->we_do_description,
        ]);

        session()->flash('success','Item Updated');
        return redirect()->route('we.dos');
    }


    public function remove($id){
        WhatWeDo::where('id', $id)->delete();
        session()->flash('warning','Item Removed');
        return back();
    }
}
