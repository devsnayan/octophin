<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chapter;
use App\Models\ChapterMember;
use App\Models\User;

class ChapterController extends Controller
{
    public function index(){
        $chapters = Chapter::select('id','chapter_name','status')->get();
        return view('backend.pages.chapter.chapters',compact('chapters'));
    }


    public function store(Request $request){
        $request->validate([
            'chapter_name' => 'required|unique:chapters'
        ]);

        Chapter::create([
            'chapter_name' => $request->chapter_name,
            ]);

        session()->flash('success','Chapter Added');    
        return back();
    }


    public function show($id){
        return Chapter::where('id',$id)->select('chapter_name')->first();
    }

    public function update(Request $request){
        $id = $request->id;
        $name = $request->chapter_name;

        Chapter::where('id',$id)->update(['chapter_name'=>$name]);
        session()->flash('success','Chapter Name Updated');    
        return back();
    }

    public function delete($id){
        Chapter::where('id',$id)->delete();

        session()->flash('danger','Chapter Removed');
        return back();
    }

    public function members(){
        $chapters = Chapter::all();
        $users = User::where('status',1)->get();
        $members = ChapterMember::with('chapter','member')->get();
        return view('backend.pages.chapter.members',compact('chapters','users','members'));
    }

    public function addMember(Request $request){
        $request->validate([
            'chapter_id' => 'required',
            'user_id' => 'required',
            'designation' => 'required',
        ]);
        ChapterMember::Create([
            'chapter_id' => $request->chapter_id,
            'user_id' => $request->user_id,
            'designation' => $request->designation,
        ]);

        session()->flash('success','Member Added');
        return back();
    }

    public function removeMember($id){
        ChapterMember::where('id',$id)->delete();
        session()->flash('danger','Member Removed');
        return back();
    }

    public function showChapterMember($id){
        return ChapterMember::where('id',$id)->first();
    }

    public function updateMember(Request $request){
        ChapterMember::where('id',$request->id)->update(['designation'=>$request->designation]);
        session()->flash('success','Member Designation Update');
        return back();
    }
}
