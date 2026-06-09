<?php

namespace App\Http\Controllers\Backend\Library;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Magazine;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function allArticles(){
        if(Auth::user()->role != 'admin'){
            $articles = Article::select('id','article_title','publisher_id','article_slug','magazine_id','issue_number','status')->orderBy('id','asc')->where('publisher_id',Auth::id())->get();
        }else{
            $articles = Article::select('id','article_title','publisher_id','article_slug','magazine_id','issue_number','status')->orderBy('id','asc')->where('publisher_id',Auth::id())->get();
        }
        return view('backend.pages.library.magazine.article.articles',compact('articles'));
    }


    public function viewArticle($slug){
        $view = Article::with('magazine','publisher')->select('article_title','publisher_id','article_slug','article_summery','issue_number','magazine_id','publisher_id','article_file','status')->where('article_slug',$slug)->first();
        return view('backend.pages.library.magazine.article.view_article',compact('view'));
    }


    public function editArticle($slug){
        $edit = Article::with('magazine','publisher')->select('article_title','article_slug','publisher_id','article_summery','issue_number','magazine_id','publisher_id','article_file','status')->where('article_slug',$slug)->first();
        $magazines = Magazine::select('magazine_title','id','status')->where('status','active')->get();
        return view('backend.pages.library.magazine.article.edit_article',compact('edit','magazines'));
    }


    public function updateArticle(Request $request, $slug){
        if($request->hasFile('article_file')){
            $oldFile = $request->old_file;
            $getFileArray = explode('/',$oldFile);
            $lastFileElement = 'public/library/magazine/articles'.end($getFileArray);
            Storage::delete($lastFileElement);

            $coverPath = $request->file('article_file')->store('public/library/magazine/articles');
            $FileNameOne = explode('/',$coverPath)[1];
            $FileNameTwo = explode('/',$coverPath)[2];
            $FileNameThree = explode('/',$coverPath)[3];
            $FileNameFour = explode('/',$coverPath)[4];
            $host = $_SERVER['HTTP_HOST'];
            $fileLocation = "http://".$host."/storage/".$FileNameOne."/".$FileNameTwo."/".$FileNameThree."/".$FileNameFour;

            if(Auth::user()->role == 'admin'){
                Article::where('article_slug',$slug)->update([
                    'article_file' => $fileLocation,
                    'status' => 'published',
                ]);
            }else{
                Article::where('article_slug',$slug)->update([
                    'article_file' => $fileLocation,
                    'status' => 'pending',
                ]);
            }
        }else{
            if(Auth::user()->role == 'admin'){
                Article::where('article_slug',$slug)->update([
                    'article_title' => trim($request->article_title),
                    'article_summery' => trim($request->article_summery),
                    'status' => 'published',
                ]);
            }else{
                Article::where('article_slug',$slug)->update([
                    'article_title' => trim($request->article_title),
                    'article_summery' => trim($request->article_summery),
                    'status' => 'pending',
                ]);
            }
        }


        session()->flash('success','Article Updated');
        return redirect()->route('magazine.article');

    }



    public function addArticle(){
        $magazines = Magazine::select('magazine_title','id','status')->where('status','active')->get();
        return view('backend.pages.library.magazine.article.add_new_article',compact('magazines'));
    }


    public function storePaper(Request $request){
        $request->validate([
            'article_title' => 'required|unique:articles',
            'article_summery' => 'required',
            'magazine_id' => 'required',
            'article_file' => 'required|mimes:pdf',
        ]);


        $file = $request->file('article_file')->store('public/library/magazine/articles');
        $fileNameOne = explode('/',$file)[1];
        $fileNameTwo = explode('/',$file)[2];
        $fileNameThree = explode('/',$file)[3];
        $fileNameFour = explode('/',$file)[4];
        $host = $_SERVER['HTTP_HOST'];
        $fileLocation = "http://".$host."/storage/".$fileNameOne."/".$fileNameTwo."/".$fileNameThree."/".$fileNameFour;
        
        if(Auth::user()->role == 'admin'){
            $insertArticle =  Article::create([
                'article_title' => trim($request->article_title),
                'article_summery' => trim($request->article_summery),
                'magazine_id' => trim($request->magazine_id),
                'article_file' => $fileLocation,
                'status' => 'published',
                'publisher_id' => Auth::id(),
            ]);
        }else{
            $insertArticle =  Article::create([
                'article_title' => trim($request->article_title),
                'article_summery' => trim($request->article_summery),
                'magazine_id' => trim($request->magazine_id),
                'article_file' => $fileLocation,
                'publisher_id' => Auth::id(),
            ]);
        }

        session()->flash('success','Article Added');
        return redirect()->route('magazine.article');
    }

    public function removeArticle($slug){
        if(Auth::user()->role == 'admin'){
            Article::where('article_slug',$slug)->delete();
            return back();
        }

        return back();
    }

    public function translateArtlce($slug){
        if(Auth::user()->role == 'admin'){
            $article = Article::where('article_slug',$slug)->select('article_slug','article_title','title_bn','article_summery','summery_bn')->first();
            return view('backend.pages.library.magazine.article.translate',compact('article'));
        }

        return back();
    }

    public function translateArtlceUpdate(Request $request, $slug){
        if(Auth::user()->role == 'admin'){
            Article::where('article_slug',$slug)->update([
                'title_bn' => $request->title_bn,
                'summery_bn' => $request->summery_bn,
            ]);

            return back();
        }

        return back();
    }
}

