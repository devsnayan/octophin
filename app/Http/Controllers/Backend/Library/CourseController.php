<?php

namespace App\Http\Controllers\Backend\Library;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\Course;
use App\Models\StudentCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function allCourses(){
        $courses = Course::select('id','course_title','course_slug','tutor_name','cover_image','status')->orderBy('id','desc')->get();

        return view('backend.pages.library.course.courses',compact('courses'));
    }

    public function viewCourse($slug){
        $view = Course::select('id','course_title','course_slug','tutor_name','short_description','cover_image','status')->where('course_slug',$slug)->first();
        $classes = Classes::select('course_id','class_title','class_file')->where('course_id',$view->id)->get();
        return view('backend.pages.library.course.view_course',compact('view','classes'));
    }

    public function editCourse($slug){
        $edit = Course::select('course_title','course_slug','tutor_name','short_description','cover_image','status')->where('course_slug',$slug)->first();
        return view('backend.pages.library.course.edit_course',compact('edit'));
    }

    public function updateCourse(Request $request, $slug){
        $request->validate([
            'course_title' => 'required',
            'tutor_name' => 'required',
            'short_description' => 'required',
            'cover_image' => 'mimes:jpg,jpeg,png,webp',
        ]);

        $host = $_SERVER['HTTP_HOST'];

        if($request->hasFile('cover_image')){
            $oldCover = $request->oldCover;
            $getCoverArray = explode('/',$oldCover);
            $lastCoverElement = 'public/library/course/covers/'.end($getCoverArray);
            Storage::delete($lastCoverElement);

            $coverPath = $request->file('cover_image')->store('public/library/course/covers');
            $imgNameOne = explode('/',$coverPath)[1];
            $imgNameTwo = explode('/',$coverPath)[2];
            $imgNameThree = explode('/',$coverPath)[3];
            $imgNameFour = explode('/',$coverPath)[4];

            $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

            Course::where('course_slug',$slug)->update([
                'cover_image' => $coverLocation,
            ]);
        }

        Course::where('course_slug',$slug)->update([
            'course_title' => $request->course_title,
            'tutor_name' => $request->tutor_name,
            'short_description' => $request->short_description,
            'status' => $request->status,
        ]);


        $notification = array(
            'messege' => 'Course Details Update',
            'alert-type' => 'success'
        );

        return redirect()->route('library.courses')->with($notification);
    }

    public function removeCourse($slug){
        $course = Course::select('id','course_slug')->where('course_slug',$slug)->first();
        Classes::where('course_id',$course->id)->delete();

        Course::where('course_slug',$slug)->delete();
        $notification = array(
            'messege' => 'Course Removed',
            'alert-type' => 'error'
        );

        return redirect()->back()->with($notification);
    }


    public function addCourse(){
        return view('backend.pages.library.course.add_new_course');
    }

    public function storeCourse(Request $request){
        $request->validate([
            'course_title' => 'required|unique:courses',
            'tutor_name' => 'required',
            'short_description' => 'required',
            'cover_image' => 'required|mimes:jpg,jpeg,png,webp',
        ]);

        $coverPath = $request->file('cover_image')->store('public/library/course/covers');
        $imgNameOne = explode('/',$coverPath)[1];
        $imgNameTwo = explode('/',$coverPath)[2];
        $imgNameThree = explode('/',$coverPath)[3];
        $imgNameFour = explode('/',$coverPath)[4];

        $host = $_SERVER['HTTP_HOST'];
        $coverLocation = "http://".$host."/storage/".$imgNameOne."/".$imgNameTwo."/".$imgNameThree."/".$imgNameFour;

        $insertCourse =  Course::create([
            'course_title' => trim($request->course_title),
            'tutor_name' => trim($request->tutor_name),
            'short_description' => trim($request->short_description),
            'cover_image' => trim($coverLocation),
        ]);

        if($insertCourse == true){
            $notification = array(
                'messege' => 'Course Inserted Successful',
                'alert-type' => 'success'
            );
            return redirect()->route('library.courses')->with($notification);
        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'warning'
            );

            return redirect()->back()->with($notification);
        }
    }

    public function courseEnrolled($slug){
        $course = Course::where('course_slug',$slug)->select('id')->first();
        
        if(StudentCourse::where('course_id',$course->id)->where('user_id',Auth::id())->count() > 0){
            session()->flash('warning','You Already Enrolled This Course');
            return redirect()->route('student.courses');
        }
        StudentCourse::create([
            'course_id' => $course->id,
            'user_id' => Auth::id(),
        ]);
        session()->flash('success','You Enrolled The Course');
        return redirect()->route('student.courses');
    }

    public function studentCourses(){
        $courses = StudentCourse::where('user_id',Auth::id())->get();
        return view('frontend.pages.users.courses',compact('courses'));
    }

    public function courseContent($slug){
        $course = Course::where('course_slug',$slug)->select('id')->first();
        if(StudentCourse::where('user_id',Auth::id())->count() > 0):
        $classes = Classes::where('course_id',$course->id)->get();
        return view('frontend.pages.users.course_classes',compact('classes'));
        endif;
        return back();
    }
}
