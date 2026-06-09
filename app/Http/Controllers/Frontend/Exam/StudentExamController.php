<?php

namespace App\Http\Controllers\Frontend\Exam;

use App\Http\Controllers\Controller;
use App\Mail\ExamResultSend;
use App\Models\AnswerScript;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Result;
use App\Models\User;
use App\Models\ExamHistory;
use App\Models\StudentCourse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class StudentExamController extends Controller
{
    public function showExamPage(){
        $today = Carbon::now()->format('Y-m-d');
        $examData = Exam::where('status','enable')->first();
       
        if($examData->exam_date == $today) {
            $checkScript = AnswerScript::where('student_id',Auth::id())->where('exam_id',$examData->id)->count();
            $studentCourse = StudentCourse::where('course_id',$examData->course_id)->where('user_id',Auth::id())->count();
            if($checkScript <1 ){
                if($studentCourse > 0){
                    $checkTimestamp = ExamHistory::where('student_id',Auth::id())->where('exam_id',$examData->id)->first();
                    return view('frontend.exam.exam_page', compact('examData','checkTimestamp'));
                }else{
                    return "You are not registered for the exam";
                }
            }else{
                return "Already attend the exam";
            }
        }else{
            return "No Exam Today";
        }
    }

    public function answerScript(Request $request){
        $examId = $request->exam_id;
        $studentId = $request->student_id;
        $studentData = User::where('id',$studentId)->first();

        $questionsCount = Question::where('exam_id',$examId)->count();

        if($questionsCount < 1){
            return back();
        }

        for($q = 1; $q<=$questionsCount; $q++){
            $ans = $q.'_answer';
            $que = 'question_id_'.$q;
            $que = $request->$que;
            $correct = Question::where('id',$que)->first();
            

            if($request->$ans == $correct->answer_option){
         
                AnswerScript::create([
                    'exam_id' => $examId,
                    'question_id' => $que,
                    'student_id' => $studentId,
                    'answer_option' => $request->$ans,
                    'correct_answer' => $correct->answer_option,
                    'correction' => 1,
                    'mark' => $correct->mark_on_question,
                ]);
            }elseif($request->$ans == null){
                AnswerScript::create([
                    'exam_id' => $examId,
                    'question_id' => $que,
                    'student_id' => $studentId,
                    'answer_option' => 0,
                    'correct_answer' => $correct->answer_option,
                    'correction' => 0,
                    'mark' => 0.00,
                ]);
            }
            else{
                AnswerScript::create([
                    'exam_id' => $examId,
                    'question_id' => $que,
                    'student_id' => $studentId,
                    'answer_option' => $request->$ans,
                    'correct_answer' => $correct->answer_option,
                    'correction' => 0,
                    'mark' => 0.00,
                ]);
            }
        }

        $total_marks = AnswerScript::where('exam_id',$examId)->where('student_id',$studentId)->sum('mark');
        $passMarkOnPercent = Exam::where('id',$examId)->select('id','exam_title','pass_mark','exam_date')->first();
        $examMarks = Question::where('exam_id',$examId)->sum('mark_on_question');
        $passMark = (double) ($examMarks * $passMarkOnPercent->pass_mark)/100;

		if($total_marks >= $passMark){
			$result = Result::create([
				'exam_id' => $examId,
				'student_id' => $studentId,
				'unique_id' => mt_rand(100000,999999),
				'marks' => $total_marks,
				'exam_mark' => $examMarks,
				'status' => 'PASS',
				'student_name' => $studentData->name,
				'exam_title' => $passMarkOnPercent->exam_title,
                'exam_date' => $passMarkOnPercent->exam_date,
			]);
			Mail::to($studentData->email)->bcc('service@octophin.org')->send(new ExamResultSend($result));

		}else{
			$result = Result::create([
				'exam_id' => $examId,
				'student_id' => $studentId,
				'unique_id' => mt_rand(100000,999999),
				'marks' => $total_marks,
				'exam_mark' => $examMarks,
				'status' => 'FAIL',
				'student_name' => $studentData->name,
				'exam_title' => $passMarkOnPercent->exam_title,
                'exam_date' => $passMarkOnPercent->exam_date,
			]);
			Mail::to($studentData->email)->bcc('service@octophin.org')->send(new ExamResultSend($result));
		}
        return redirect()->to('/');
    }


    public function InsertStudentHistory(Request $req){
        $sId = Auth::id();
        $time = Carbon::now()->format('Y-m-d');
        $exam = Exam::where('status','enable')->where('exam_date',$time)->first();

        if(ExamHistory::where('student_id',$sId)->where('exam_id',$exam->id)->count() > 0){

            ExamHistory::where('student_id',$sId)
            ->where('exam_id',$exam->id)
            ->update(['student_timestamp' => time()]);

            return 1;

        }else{
            $insert = ExamHistory::create([
                        'student_id' => $sId,
                        'exam_id' => $exam->id,
                        'exam_duration' => $exam->time_limits*60,
                        'student_timestamp' => time(),
                    ]);

            if($insert){
                return 1;
            }else{
                return 0;
            }
        }
    }
}
