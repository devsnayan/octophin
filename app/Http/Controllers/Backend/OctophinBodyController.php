<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Body;
use App\Models\BodyMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OctophinBodyController extends Controller
{
    public function allBodyCategories(){
        $bodies = Body::select('id','octophin_body','bn_title')->get();
        return view('backend.pages.oct_body.bodies',compact('bodies'));
    }

    public function storeBodyCategory(Request $request){
        $request->validate([
            'octophin_body' => 'required|unique:bodies'
        ]);

        Body::create([
            'octophin_body' => $request->octophin_body
        ]);

        session()->flash('success','Body Category Added');
        return back();
    }

    public function updateBody(Request $request, $id){
        $request->validate([
            'octophin_body' => 'required'
        ]);

        Body::where('id', $id)->update([
            'octophin_body' => $request->octophin_body,
            'bn_title' => $request->bn_title,
        ]);

        session()->flash('success','Body Category Updated');
        return back();
    }


    public function bodyMembers(){
        $bodies = Body::select('id','octophin_body')->get();
        $users = User::where('role','=','user')->where('status',1)->select('id','name')->get();
        $members = BodyMember::with('body')->select('id','body_id','member_name','member_photo','short_description')->get();
        return view('backend.pages.oct_body.members.members',compact('members','bodies','users'));
    }


    public function bodyMemberStore(Request $request){
        $request->validate([
            'body_id' => 'required',
            'user_id' => 'required',
            'designation' => 'required',
            'short_description' => 'required|max:100',
        ]);
        $user = User::with('user')->where('id',$request->user_id)->first();
        
        $check = BodyMember::onlyTrashed()->where('email_address',$user->email)->count();
        if($check == 1){
            BodyMember::where('email_address',$user->email)->forceDelete();
        }
        
        BodyMember::create([
            'body_id' => $request->body_id,
            'member_name' => $user->name,
            'member_designation' => $request->designation,
            'phone_number' => $user->phone_number,
            'email_address' => $user->email,
            'short_description' => $request->short_description,
            'member_photo' => $user->user[0]->photo,
            'fb_link' => $user->user[0]->fb_link,
            'insta_link' => $user->user[0]->insta_link,
            'twt_link' => $user->user[0]->twt_link,
            'in_link' => $user->user[0]->in_link,
            'skype_id' => $user->user[0]->skype_id,
        ]);

        session()->flash('success','Member Added');
        return back();
    }

    public function bodyMemberEdit($id){
        $bodies = Body::select('id','octophin_body')->get();
        $member = BodyMember::where('id',$id)->first();
        return view('backend.pages.oct_body.members.edit',compact('member','bodies'));
    }

    public function bodyMemberUpdate(Request $request){
        $id = $request->id;

        BodyMember::where('id',$id)->update([
            'body_id' => $request->body_id,
            'member_name' => $request->member_name,
            'member_designation' => $request->member_designation,
            'phone_number' => $request->phone_number,
            'email_address' => $request->email_address,
            'short_description' => $request->short_description,
            'fb_link' => $request->fb_link,
            'insta_link' => $request->insta_link,
            'twt_link' => $request->twt_link,
            'in_link' => $request->in_link,
            'skype_id' => $request->skype_id,
        ]);

        if($request->hasFile('member_photo')){
            $oldCover = $request->old_member_photo;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/members/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $memberPhoto = $request->file('member_photo')->store('public/members');
            $memberPhotoOne = explode('/',$memberPhoto)[1];
            $memberPhotoTwo = explode('/',$memberPhoto)[2];
            $host = $_SERVER['HTTP_HOST'];
            $memberPhotoLocation = "https://".$host."/storage/".$memberPhotoOne."/".$memberPhotoTwo;
        
            BodyMember::where('id',$id)->update([
                'member_photo' => $memberPhotoLocation,
            ]);
        }

        session()->flash('success','Member Info Updated');
        return redirect()->route('body.members');
    }

    public function bodyMemberRemove($id){
        BodyMember::where('id',$id)->delete();
        session()->flash('warning','Member Removed');
        return back();
    }

    public function translate($id){
        $member = BodyMember::where('id',$id)->select('id','member_name','name_bn','short_description','description_bn')->first();
        return view('backend.pages.oct_body.members.translate',compact('member'));
    }

    public function translateUpdate(Request $request, $id){
        BodyMember::where('id',$id)->update([
            'name_bn' => $request->name_bn,
            'description_bn' => $request->description_bn,
        ]);

        session()->flash('success','Translated Sentence Updated');
        return back();
    }
}
