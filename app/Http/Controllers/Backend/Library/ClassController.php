<?php

namespace App\Http\Controllers\Backend\Library;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClassController extends Controller
{
    public function allClasses(){
        $classes = Classes::with('course')->select('id','course_id','class_title','class_slug','status')->orderBy('id','desc')->get();
        return view('backend.pages.library.course.class.classes',compact('classes'));
    }

//    public function viewClass($slug){
//        $class = Classes::with('course')->select('id','course_id','class_title','class_slug','status')->where('class_slug',$slug)->first();
//        return view('backend.pages.library.course.class.classes',compact('classes'));
//    }


    public function editClass($slug){
        $courses = Course::select('id','course_title')->where('status','active')->get();
        $edit = Classes::with('course')->select('id','course_id','class_title','class_slug','class_file','status')->where('class_slug',$slug)->first();
        return view('backend.pages.library.course.class.edit_class',compact('edit','courses'));
    }

    public function updateClass(Request $request, $slug){
        $request->validate([
            'class_title' => 'required',
            'course_id' => 'required',
            'class_file' => 'mimes:pdf,doc,docx,xlsx,xls,ppt,pptx,txt,png,jpg,mp4',
        ]);

        if($request->hasFile('class_file')){
            $oldDocument = $request->oldFile;
            $getNameArray = explode('/',$oldDocument);
            $lastElement = 'public/library/course/class/'.end($getNameArray);
            Storage::delete($lastElement);

            $documentPath = $request->file('class_file')->store('public/library/course/class/');
            $docNameOne = explode('/',$documentPath)[1];
            $docNameTwo = explode('/',$documentPath)[2];
            $docNameThree = explode('/',$documentPath)[3];
            $docNameFour = explode('/',$documentPath)[4];

            $host = $_SERVER['HTTP_HOST'];
            $documentLocation = "http://".$host."/storage/".$docNameOne."/".$docNameTwo."/".$docNameThree."/".$docNameFour;

            Classes::where('class_slug',$slug)->update([
                'class_title' => $request->class_title,
                'course_id' => $request->course_id,
                'class_file' => $documentLocation,
            ]);
        }else{
            Classes::where('class_slug',$slug)->update([
                'class_title' => $request->class_title,
                'course_id' => $request->course_id,
            ]);
        }

        $notification = array(
            'messege' => 'Class Details Update',
            'alert-type' => 'success'
        );
        return redirect()->route('course.classes')->with($notification);

    }

    public function removeClass($slug){
        Classes::where('class_slug',$slug)->delete();
        $notification = array(
            'messege' => 'Class Removed From Course',
            'alert-type' => 'error'
        );
        return redirect()->route('course.classes')->with($notification);
    }

    public function addClass(){
        $courses = Course::select('id','course_title')->where('status','active')->get();
        return view('backend.pages.library.course.class.add_new_class',compact('courses'));
    }

    public function storeClass(Request $request){
        $request->validate([
            'class_title' => 'required|unique:classes',
            'course_id' => 'required',
            'class_file' => 'required|mimes:pdf,doc,docx,xlsx,xls,ppt,pptx,txt,png,jpg,mp4',
        ]);

        $documentPath = $request->file('class_file')->store('public/library/course/class');
        $docNameOne = explode('/',$documentPath)[1];
        $docNameTwo = explode('/',$documentPath)[2];
        $docNameThree = explode('/',$documentPath)[3];
        $docNameFour = explode('/',$documentPath)[4];

        $host = $_SERVER['HTTP_HOST'];
        $docLocation = "http://".$host."/storage/".$docNameOne."/".$docNameTwo."/".$docNameThree."/".$docNameFour;

        $insertCourse =  Classes::create([
            'course_id' => $request->course_id,
            'class_title' => trim($request->class_title),
            'class_file' => trim($docLocation),
        ]);

        if($insertCourse == true){
            $notification = array(
                'messege' => 'Class Inserted Successful',
                'alert-type' => 'success'
            );
            return redirect()->route('course.classes')->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->back()->with($notification);
        }
    }
}
