<?php

namespace App\Http\Controllers\Backend\Exam;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use App\Models\Result;
use App\Models\Course;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function allExams(){
        $exams = Exam::select('id','exam_title','course_id','exam_slug','total_questions','time_limits','exam_date','status')->orderBy('id','desc')->get();
        return view('backend.pages.exam.exams',compact('exams'));
    }

    public function editExam($slug){
        $edit = Exam::select('id','exam_title','exam_slug','total_questions','time_limits','pass_mark','exam_date','status')->where('exam_slug',$slug)->first();
        return view('backend.pages.exam.edit_exam',compact('edit'));
    }


    public function viewExam($slug){
        return back();
    }

    public function updateExam(Request $request, $slug)
    {
        $request->validate([
            'exam_title' => 'required',
            'total_questions' => 'required|numeric',
            'time_limits' => 'required',
            'pass_mark' => 'required',
        ]);

        $update = Exam::where('exam_slug',$slug)->update([
            'exam_title' => $request->exam_title,
            'total_questions' => $request->total_questions,
            'time_limits' => $request->time_limits,
            'exam_date' => $request->exam_date,
            'pass_mark' => $request->pass_mark,
            'status' => $request->status,
        ]);

        if($update == true){
            $notification = array(
                'messege' => 'Update Exam Schedule',
                'alert-type' => 'success'
            );

        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'error'
            );
        }
        return redirect()->route('exams')->with($notification);
    }

    public function removeExam($slug){
        Exam::where('exam_slug',$slug)->delete();

        $notification = array(
            'messege' => 'Exam Removed From List',
            'alert-type' => 'success'
        );

        return redirect()->route('exams')->with($notification);
    }

    public function addExam(){
        $courses = Course::select('id','course_title')->where('status','active')->get();
        return view('backend.pages.exam.add_new_exam',compact('courses'));
    }

    public function storeExam(Request $request){
        $request->validate([
            'exam_title' => 'required|unique:exams',
            'total_questions' => 'required|numeric',
            'time_limits' => 'required',
            'pass_mark' => 'required',
            'course_id' => 'required',
        ]);

        $insert = Exam::create([
            'course_id' => $request->course_id,
            'exam_title' => $request->exam_title,
            'total_questions' => $request->total_questions,
            'time_limits' => $request->time_limits,
            'exam_date' => $request->exam_date,
            'pass_mark' => $request->pass_mark,
        ]);

        if($insert == true){
            $notification = array(
                'messege' => 'New Exam Schedule Created',
                'alert-type' => 'success'
            );

        }else{
            $notification = array(
                'messege' => 'Something Went Wrong! Try Again',
                'alert-type' => 'error'
            );
        }
        return redirect()->route('exams')->with($notification);
    }

    public function viewQuestions($slug){
        $exam = Exam::select('id','exam_slug','total_questions')->where('exam_slug',$slug)->first();
        $questions = Question::with('options')->where('exam_id',$exam->id)->get();
        return view('backend.pages.exam.view_questions',compact('questions','exam'));

    }

    public function editQuestion($id){
        $que = Question::with('options')->where('id',$id)->first();
        return view('backend.pages.exam.edit_question',compact('que'));
    }

    public function updateQuestion(Request $request, $id){
//        Question::where('id',$id)->update([
//            'question_line' => $request->question_line,
//            'answer_option' => $request->answer_option,
//            'mark_on_question' => $request->mark_on_question,
//        ]);

        $option = array();
        $option['1'] = $request->option_line_1;
        $option['2'] = $request->option_line_2;
        $option['3'] = $request->option_line_3;
        $option['4'] = $request->option_line_4;

//        return $option;

        Option::where('question_id',$id)->where('option_num',1)->update(['option_line' => $option['1']]);
        Option::where('question_id',$id)->where('option_num',2)->update(['option_line' => $option['2']]);
        Option::where('question_id',$id)->where('option_num',3)->update(['option_line' => $option['3']]);
        Option::where('question_id',$id)->where('option_num',4)->update(['option_line' => $option['4']]);

        $notification = array(
            'messege' => 'Question Updated Successful',
            'alert-type' => 'success'
        );

        return redirect()->route('exams')->with($notification);
    }

    public function addQuestions($slug){
        $exam = Exam::select('id', 'exam_slug', 'total_questions')->where('exam_slug', $slug)->first();
        return view('backend.pages.exam.add_questions', compact('exam'));
    }

    public function storeQuestions(Request $request){
        $exam = Exam::select('id','total_questions')->where('id',$request->exam_id)->first();
        $queCount = Question::where('exam_id',$request->exam_id)->count();


        if($queCount<$exam->total_questions){
            $que = Question::create([
                'exam_id' => $request->exam_id,
                'question_line' => $request->question_line,
                'answer_option' => $request->right_ans,
                'mark_on_question' => $request->mark_on_question,
            ]);


            $option = array();
            $option['1'] = $request->option_line_1;
            $option['2'] = $request->option_line_2;
            $option['3'] = $request->option_line_3;
            $option['4'] = $request->option_line_4;

            foreach ($option as $key => $item) {
                Option::create([
                    'exam_id' => $request->exam_id,
                    'question_id' => $que->id,
                    'option_num' => $key,
                    'option_line' => $item,
                ]);
            }


            $notification = array(
                'messege' => 'Question Added To The Exam',
                'alert-type' => 'success'
            );

            return redirect()->route('exams')->with($notification);
        }else{
            $notification = array(
                'messege' => 'Max Question Limit In The Exam Is '.$exam->total_questions,
                'alert-type' => 'warning'
            );

            return redirect()->route('exams')->with($notification);
        }
    }


    public function showResultPage(){
        $exams = Exam::select('exam_slug','exam_title')->get();
        return view('backend.pages.exam.exam_results',compact('exams'));
    }


    public function showStudentResultList($slug){
        $exam = Exam::select('id','exam_slug','pass_mark')->first();
        $results = Result::with('student_in_result')->where('exam_id',$exam->id)->select('exam_title','student_id','student_name','exam_mark','status','marks','unique_id')->get();

        $all = Result::count();
        $pass = Result::where('status','PASS')->count();
        $passRatio = ($pass*100)/$all;
        return view('backend.pages.exam.student_result',compact('results','passRatio','exam'));
    }

}
