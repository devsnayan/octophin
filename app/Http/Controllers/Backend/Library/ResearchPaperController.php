<?php

namespace App\Http\Controllers\Backend\Library;

use App\Http\Controllers\Controller;
use App\Models\ResearchPaper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ResearchPaperController extends Controller
{
    public function allPapers(){
        $papers = ResearchPaper::select('id','paper_title','paper_slug','user_id','cover_image','status')->orderBy('id','asc')->get();
        return view('backend.pages.library.research_paper.papers',compact('papers'));
    }

    public function viewPaper($slug){
        $view = ResearchPaper::select('paper_title','paper_slug','user_id','short_description','cover_image','paper_document','status')->where('paper_slug',$slug)->first();
        return view('backend.pages.library.research_paper.view_paper',compact('view'));
    }

    public function editPaper($slug){
        $edit = ResearchPaper::select('paper_title','paper_slug','user_id','short_description','cover_image','paper_document','status')->where('paper_slug',$slug)->first();
        return view('backend.pages.library.research_paper.edit_paper',compact('edit'));
    }

    public function updatePaper(Request $request, $slug){
        $request->validate([
            'paper_title' => 'required',
            'short_description' => 'required',
            'cover_image' => 'mimes:jpg,jpeg,png,webp',
            'paper_document' => 'mimes:pdf',
        ]);

        $title = $request->paper_title;
        $description = $request->short_description;
        $host = $_SERVER['HTTP_HOST'];

        if($request->hasFile('cover_image')){
            $oldCover = $request->oldCover;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/library/paper/covers/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $coverPath = $request->file('cover_image')->store('public/library/paper/covers');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];
            $imgNameFour = explode('/',$coverPath)[4];

            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

            ResearchPaper::where('paper_slug',$slug)->update([
                'cover_image' => $coverLocation,
            ]);
        }

        if($request->hasFile('paper_document')){
            $oldDocument = $request->oldDocument;
            $getNameArray = explode('/',$oldDocument);
            $lastElement = 'public/library/paper/documents/'.end($getNameArray);
            Storage::delete($lastElement);

            $documentPath = $request->file('paper_document')->store('public/library/paper/documents');
            $docNameOne = explode('/',$documentPath)[1];
            $docNameTwo = explode('/',$documentPath)[2];
            $docNameThree = explode('/',$documentPath)[3];
            $docNameFour = explode('/',$documentPath)[4];

            $documentLocation = "http://".$host."/storage/".$docNameOne."/".$docNameTwo."/".$docNameThree."/".$docNameFour;

            ResearchPaper::where('paper_slug',$slug)->update([
                'paper_document' => $documentLocation,
            ]);
        }

        ResearchPaper::where('paper_slug',$slug)->update([
                'paper_title' => trim($title),
                'user_id' => Auth::id(),
                'short_description' => trim($description),
            ]);


        $notification = array(
            'messege' => 'Paper Details Update',
            'alert-type' => 'success'
        );

        return redirect()->route('library.paper')->with($notification);
    }

    public function removePaper($slug){
        ResearchPaper::where('paper_slug',$slug)->delete();
        $notification = array(
            'messege' => 'Paper Removed',
            'alert-type' => 'warning'
        );

        return redirect()->route('library.paper')->with($notification);
    }

    public function addPaper(){
        return view('backend.pages.library.research_paper.add_new_paper');
    }

    public function storePaper(Request $request){
        $request->validate([
            'paper_title' => 'required|unique:research_papers',
            'short_description' => 'required',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
            'paper_document' => 'required|mimes:pdf',
        ]);

        $coverPath = $request->file('cover_image')->store('public/library/paper/covers');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];
        $imgNameFour = explode('/',$coverPath)[4];

        $documentPath = $request->file('paper_document')->store('public/library/paper/documents');
        $docNameOne = explode('/',$documentPath)[1];
        $docNameTwo = explode('/',$documentPath)[2];
        $docNameThree = explode('/',$documentPath)[3];
        $docNameFour = explode('/',$documentPath)[4];


        $host = $_SERVER['HTTP_HOST'];

        $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;
        $documentLocation = "http://".$host."/storage/".$docNameOne."/".$docNameTwo."/".$docNameThree."/".$docNameFour;

        $insertMagazine =  ResearchPaper::create([
            'paper_title' => trim($request->paper_title),
            'user_id' => Auth::id(),
            'short_description' => trim($request->short_description),
            'cover_image' => trim($coverLocation),
            'paper_document' => trim($documentLocation),
        ]);

        if($insertMagazine == true){
            $notification = array(
                'messege' => 'Paper Inserted Successful',
                'alert-type' => 'success'
            );
            return redirect()->back()->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->back()->with($notification);
        }
    }
}
