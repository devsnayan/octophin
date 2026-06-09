<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRegisterRequest;
use Illuminate\Http\Request;
use App\Models\Magazine;
use App\Models\Article;
use App\Models\Body;
use App\Models\BodyMember;
use App\Models\Chapter;
use App\Models\ChapterMember;
use App\Models\News;
use App\Models\Course;
use App\Models\Event;
use App\Models\EventUser;
use App\Models\Gallery;
use App\Models\FactContent;
use App\Models\FactPoster;
use App\Models\PosterImage;
use App\Models\FactVideo;
use App\Models\FactBlog;
use App\Models\MembershipPricing;
use App\Models\User;
use App\Models\UserInfo;
use App\Models\WhatWeDo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function index(){
        $volunteers = User::where('role','user')->count();
        $educators = User::where('user_type','professional')->count();
        $students = User::where('user_type','student')->count();
        $contents = FactContent::select('content_name','user_id','content_slug','cover_image','id')->where('status','active')->orderBy('id','asc')->take(10)->get();
        $countVideo = FactVideo::select('video_title','video_slug','video_link')->where('status','active')->count();
        $videos = FactVideo::select('video_title','video_slug','video_link')->where('status','active')->orderBy('id','desc')->take(10)->get();
        $events = Event::select('event_name','event_slug','event_start_date','event_end_date','cover_image','event_link')->where('status','active')->take(3)->get();
        $weDos = WhatWeDo::select('id','we_do_title','we_do_description','cover_image')->take(6)->orderBy('id','desc')->get();
        $socials= Gallery::select('social_image','media_description','social_link','created_at')->take(9)->orderBy('id','desc')->get();
        return view('frontend.pages.index',compact('events','contents','countVideo','weDos','videos','socials','volunteers','educators','students'));
    }

    public function showAllEvents(){
        $events = Event::select('event_name','event_slug','event_start_date','event_end_date','cover_image','event_link')->get();
        return view('frontend.pages.events',compact('events'));
    }

    public function showSingleEvents($slug){
        $event = Event::select('event_name','event_slug','event_start_date','event_end_date','cover_image','event_link','event_description')->where('event_slug',$slug)->first();
        
        return view('frontend.pages.view_event',compact('event'));
    }

    public function registerEventForm($slug){
        return view('frontend.pages.register_event',compact('slug'));
    }

    public function registerEvent(EventRegisterRequest $request, $slug){
        $photo = $request->file('photo')->store('public/users/photo');
        $photoOne = explode('/',$photo)[1];
        $photoTwo = explode('/',$photo)[2];
        $photoThree = explode('/',$photo)[3];
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'];
        $photoLocation = $protocol.$host."/storage/".$photoOne."/".$photoTwo."/".$photoThree;
        $event = Event::where('event_slug',$slug)->first();

        EventUser::create([
            'event_id' => $event->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'gender' => $request->gender,
            'country' => $request->country,
            'designation' => $request->designation,
            'institute' => $request->institute,
            'field_of_expertise' => $request->field_of_expertise,
            'photo' => $photoLocation,
        ]);


        session()->flash('success','Thanks For Register The Event.');
        return back();
    }

    public function magazines(){
        $magazines = Magazine::select('magazine_title','magazine_slug','short_description','cover_image')->where('status','active')->get();
        return view('frontend.pages.magazines',compact('magazines'));
    }

    public function magazine($slug){
        $magazine = Magazine::with('articles')->select('id','magazine_title','magazine_slug','short_description','cover_image')->where('magazine_slug',$slug)->first();

        return view('frontend.pages.single_magazine',compact('magazine'));
    }

    public function article($slug){
        $article = Article::with('magazine')->select('article_title','article_slug','article_summery','issue_number','magazine_id')->where('article_slug',$slug)->first();
        
        return view('frontend.pages.single_article',compact('article'));
    }

    public function articleDownload($slug){
        $article = Article::select('article_file')->where('article_slug',$slug)->first();
        return redirect()->to($article->article_file);
    }


    public function news(){
        $news = News::select('news_headline','news_slug','cover_image','created_at')->where('status','active')->orderBy('id','desc')->get();
        return view('frontend.pages.news',compact('news'));
    }

    public function newsDetails($slug){
        $news = News::select('news_headline','news_slug','cover_image','news_description','ref_link','created_at')->where('news_slug',$slug)->first();
        return view('frontend.pages.news_details',compact('news'));
    }


    public function courses(){
        $courses = Course::select('course_title','course_slug','cover_image')->where('status','active')->orderBy('id','desc')->get();

        return view('frontend.pages.courses',compact('courses'));
    }

    public function courseDetails($slug){
        $course = Course::select('course_title','cover_image','tutor_name','short_description','status','course_slug')->where('course_slug',$slug)->first();

        return view('frontend.pages.course_details',compact('course'));
    }

    public function courseRegistration($slug){
        $course = Course::where('course_slug',$slug)->select('course_title')->first();
        $title = $course->course_title;
        return view('frontend.pages.course_register',compact('slug','title'));
    }


    public function membership(){
        $plans = MembershipPricing::where('status',1)->get();
        return view('frontend.pages.membership',compact('plans'));
    }

    public function octophinBody($slug){
        $body = Body::where('body_slug',$slug)->select('id')->first();
        $members = BodyMember::with('body')->where('body_id',$body->id)->get();
        return view('frontend.pages.gov',compact('members'));
    }


    public function contents(){
        $contents = FactContent::select('content_name','content_slug','user_id','cover_image')->where('status','active')->orderBy('id','desc')->get();

        return view('frontend.pages.contents',compact('contents'));
    }


    public function viewContent($slug){
        $content = FactContent::select('content_name','content_slug','user_id','cover_image','contents','tags')->where('content_slug',$slug)->first();
        return view('frontend.pages.single_content',compact('content'));
    }


    public function videos(){
        $videos = FactVideo::select('video_title','video_slug','video_link')->where('status','active')->orderBy('id','desc')->get();
        return view('frontend.pages.videos',compact('videos'));
    }

    public function posters(){
        $posters = FactPoster::select('poster_title','poster_slug','featured_image')->get();
        return view('frontend.pages.posters',compact('posters'));
    }

    public function posterGallery($slug){
        $poster = FactPoster::where('poster_slug',$slug)->select('id')->first();
        $gallery = PosterImage::where('fact_poster_id',$poster->id)->get();

        return view('frontend.pages.poster_gallery',compact('gallery'));
    }


    public function blogs(){
        $blogs = FactBlog::where('status','published')->orderBy('id','desc')->get();
        return view('frontend.pages.blogs',compact('blogs'));
    }

    public function singleBlog($slug){
        $blog = FactBlog::where('blog_slug',$slug)->first();
        return view('frontend.pages.single_blog',compact('blog'));
    }


    public function profile(){
        $hasInformation = UserInfo::where('user_id',Auth::id())->count();
        if($hasInformation > 0){
            $data = UserInfo::where('user_id',Auth::id())->first();
            return view('frontend.pages.users.profile',compact('data'));
        }else{
            return view('frontend.pages.users.data_insert');
        }
    }


    public function userDataInsert(Request $request){
        $request->validate([
            'father_name' => 'required',
            'mother_name' => 'required',
            'gender' => 'required',
            'date_of_birth' => 'required',
            'present_address' => 'required',
            'permanent_address' => 'required',
            'country' => 'required',
            'nationality' => 'required',
            'language' => 'required',
            'religion' => 'required',
            'blood_group' => 'required',
            'designation' => 'required',
            'institute' => 'required',
            'field_of_expertise' => 'required',
            'whats_app_number' => 'required|unique:user_infos',
            'objective_in_octophin' => 'required',
            'aggreement_approved' => 'required',
            'photo' => 'required|mimes:jpg,jpeg,png,webp',
            // 'signature' => 'mimes:jpg,jpeg,png,webp',
        ]);

        $host = $_SERVER['HTTP_HOST'];
        // $signature = $request->file('signature')->store('public/users/signature');
        // $signatureOne = explode('/',$signature)[1];
        // $signatureTwo = explode('/',$signature)[2];
        // $signatureThree = explode('/',$signature)[3];
        // $signatureLocation = "http://".$host."/storage/".$signatureOne."/".$signatureTwo."/".$signatureThree;

        $photo = $request->file('photo')->store('public/users/photo');
        $photoOne = explode('/',$photo)[1];
        $photoTwo = explode('/',$photo)[2];
        $photoThree = explode('/',$photo)[3];
        $photoLocation = "http://".$host."/storage/".$photoOne."/".$photoTwo."/".$photoThree;


        UserInfo::create([
            'user_id' => Auth::id(),
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'present_address' => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'country' => $request->country,
            'nid_number' => $request->nid_number,
            'pid_number' => $request->pid_number,
            'nationality' => $request->nationality,
            'language' => $request->language,
            'religion' => $request->religion,
            'blood_group' => $request->blood_group,
            'designation' => $request->designation,
            'institute' => $request->institute,
            'field_of_expertise' => $request->field_of_expertise,
            'whats_app_number' => $request->whats_app_number,
            'objective_in_octophin' => $request->objective_in_octophin,
            'aggreement_approved' => $request->aggreement_approved,
            'photo' => $photoLocation,
            //'signature' => $signatureLocation,
            'fb_link' => $request->fb_link,
            'insta_link' => $request->insta_link,
            'twt_link' => $request->twt_link,
            'in_link' => $request->in_link,
            'skype_id' => $request->skype_id,

        ]);

        session()->flash('success','Information Inserted Successfully');
        return back();

    }


    public function userDataUpdate(Request $request){
        $request->validate([
            'father_name' => 'required',
            'mother_name' => 'required',
            'gender' => 'required',
            'date_of_birth' => 'required',
            'present_address' => 'required',
            'permanent_address' => 'required',
            'country' => 'required',
            'nationality' => 'required',
            'language' => 'required',
            'religion' => 'required',
            'blood_group' => 'required',
            'designation' => 'required',
            'institute' => 'required',
            'field_of_expertise' => 'required',
            'whats_app_number' => 'required',
            'objective_in_octophin' => 'required',
            'aggreement_approved' => 'required',
            'photo' => 'mimes:jpg,jpeg,png,webp',
            //'signature' => 'mimes:jpg,jpeg,png,webp',
        ]);

        $host = $_SERVER['HTTP_HOST'];

        // if($request->hasFile('signature')){
        //     $oldCover = $request->old_signature;
        //     $getCoverArray = explode('/',$oldCover);
        //     $lastCoverElement = 'public/users/signature/'.end($getCoverArray);
        //     Storage::delete($lastCoverElement);
            
        //     $signature = $request->file('signature')->store('public/users/signature');
        //     $signatureOne = explode('/',$signature)[1];
        //     $signatureTwo = explode('/',$signature)[2];
        //     $signatureThree = explode('/',$signature)[3];
        //     $signatureLocationUpdate = "http://".$host."/storage/".$signatureOne."/".$signatureTwo."/".$signatureThree;

        //     UserInfo::where('user_id',Auth::id())->update([
        //         'signature' => $signatureLocationUpdate,
        //     ]);
        // }

        if($request->hasFile('photo')){
            $oldCover = $request->old_photo;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/users/photo/'.end($getCoverArray);
            Storage::delete($lastCoverElement);
            
            $photo = $request->file('photo')->store('public/users/photo');
            $photoOne = explode('/',$photo)[1];
            $photoTwo = explode('/',$photo)[2];
            $photoThree = explode('/',$photo)[3];
            $photoLocationUpdate = "http://".$host."/storage/".$photoOne."/".$photoTwo."/".$photoThree;
            
            UserInfo::where('user_id',Auth::id())->update([
                'photo' => $photoLocationUpdate,
            ]);
        }
        
        UserInfo::where('user_id',Auth::id())->update([
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'present_address' => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'country' => $request->country,
            'nid_number' => $request->nid_number,
            'pid_number' => $request->pid_number,
            'nationality' => $request->nationality,
            'language' => $request->language,
            'religion' => $request->religion,
            'blood_group' => $request->blood_group,
            'designation' => $request->designation,
            'institute' => $request->institute,
            'field_of_expertise' => $request->field_of_expertise,
            'whats_app_number' => $request->whats_app_number,
            'objective_in_octophin' => $request->objective_in_octophin,
            'aggreement_approved' => $request->aggreement_approved,
            'fb_link' => $request->fb_link,
            'insta_link' => $request->insta_link,
            'twt_link' => $request->twt_link,
            'in_link' => $request->in_link,
            'skype_id' => $request->skype_id,
        ]);

        session()->flash('success','Information Updated Successfully');
        return back();
    }


    public function chapterDetails($slug){
        $chapter = Chapter::where('chapter_slug',$slug)->first();
        $members = ChapterMember::where('chapter_id',$chapter->id)->get();

        if(count($members)>0){
            return view('frontend.pages.chapter_page',compact('chapter','members'));
        }else{
            return back();
        }
    }
}