<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class StudentController extends Controller
{
    public function studentInfoStore(Request $request){
        $request->validate([
            'student_name' => 'required',
            'email' => 'required|unique:users|email',
            'password' => 'required|confirmed',
            'phone_number' => 'required|unique:users',
            'student_whatsapp_num' => 'unique:student_infos',
            'course' => 'required',
        ]);


        $course = Course::where('course_slug',$request->course)->select('id')->first();
        $student = User::create([
            'name' => $request->student_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            // 'role' => "user",
            'role' => "student",
            'user_type' => "student",
        ]);

        if($student){
            StudentCourse::create([
                'user_id' => $student->id,
                'course_id' => $course->id,
            ]);

            UserInfo::create([
                'user_id' => $student->id,
                'whats_app_number' => $request->whatsapp_number,
                'gender' => $request->gender,
                'country' => $request->country,
                'nationality' => $request->nationality,
                'language' => $request->language,
                'designation' => $request->designation,
                'institute' => $request->institute,
                'field_of_expertise' => $request->field_of_expertise,
            ]);

//            Mail::to($student->email)->send(new RegistrationConfirm($student));

            Auth::login($student);

            return redirect()->to('\home');
        }else{
            return back();
        }
    }
}
