<?php

namespace App\Http\Controllers\Backend\Library;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function allNews(){
        $news = News::select('id','news_headline','news_slug','cover_image','status')->orderBy('id','asc')->get();
        return view('backend.pages.library.news.news',compact('news'));
    }

    public function viewNews($slug){
        $view = News::select('news_headline','news_slug','news_description','ref_link','cover_image','status')->where('news_slug',$slug)->first();
        return view('backend.pages.library.news.view_news',compact('view'));
    }

    public function editNews($slug){
        $edit = News::select('news_headline','news_slug','ref_link','news_description','cover_image','status')->where('news_slug',$slug)->first();
        return view('backend.pages.library.news.edit_news',compact('edit'));
    }

    public function updateNews(Request $request, $slug){
        $request->validate([
            'news_headline' => 'required',
            'news_description' => 'required',
            'cover_image' => 'mimes:jpg,jpeg,png,webp',
        ]);

        $title = $request->news_headline;
        $description = $request->news_description;
        $refLink = $request->ref_link;
        $host = $_SERVER['HTTP_HOST'];

        if($request->hasFile('cover_image')){
            $oldCover = $request->oldCover;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/library/news/covers/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $coverPath = $request->file('cover_image')->store('public/library/news/covers');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];
            $imgNameFour = explode('/',$coverPath)[4];

            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

            News::where('news_slug',$slug)->update([
                'cover_image' => $coverLocation,
            ]);
        }

        News::where('news_slug',$slug)->update([
                'news_headline' => $title,
                'news_description' => $description,
                'ref_link' => $refLink,
            ]);


        $notification = array(
            'messege' => 'News Details Update',
            'alert-type' => 'success'
        );

        return redirect()->route('library.news')->with($notification);
    }

    public function removeNews($slug){
        News::where('news_slug',$slug)->delete();
        $notification = array(
            'messege' => 'News Removed',
            'alert-type' => 'warning'
        );

        return redirect()->route('library.news')->with($notification);
    }

    public function addNews(){
        return view('backend.pages.library.news.add_new_news');
    }

    public function storeNews(Request $request){
        $request->validate([
            'news_headline' => 'required|unique:news',
            'news_description' => 'required',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
        ]);

        $coverPath = $request->file('cover_image')->store('public/library/news/covers');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];
        $imgNameFour = explode('/',$coverPath)[4];


        $host = $_SERVER['HTTP_HOST'];

        $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

        $insertNews =  News::create([
            'news_headline' => trim($request->news_headline),
            'news_description' => trim($request->news_description),
            'ref_link' => trim($request->ref_link),
            'cover_image' => trim($coverLocation),
        ]);

        if($insertNews == true){
            $notification = array(
                'messege' => 'News Inserted Successful',
                'alert-type' => 'success'
            );
            return redirect()->back()->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->route('library.news')->with($notification);
        }
    }
}
