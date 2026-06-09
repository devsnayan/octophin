<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    @php
        $studentMark = \Illuminate\Support\Facades\DB::table('answer_scripts')
        ->join('exams','answer_scripts.exam_id','exams.id')
        ->join('questions','answer_scripts.question_id','questions.id')
        ->join('users','answer_scripts.student_id','users.id')
        ->join('options','answer_scripts.answer_option','options.option_num')
        ->select('answer_scripts.*','exams.exam_title','questions.question_line','questions.mark_on_question','users.name','options.option_line')
        ->where('answer_scripts.student_id',1)->where('answer_scripts.exam_id',1)
        ->get();

        $total_marks = \App\Models\Question::where('exam_id',1)->sum('mark_on_question');
        $passmark = \App\Models\Exam::where('id',1)->select('pass_mark')->first();
        $studentmark = \App\Models\AnswerScript::where('exam_id',1)->where('student_id',1)->sum('mark');
        $pass = ($total_marks * $passmark->pass_mark)/100;
    @endphp

    <div class="text-center jumbotron">
        <h4>Exam: {{ $studentMark[0]->exam_title }}</h4>
        <h4>Student Name: {{ $studentMark[0]->name }}</h4>

        Total marks: {{ $total_marks }} <br>
        Pass marks: {{ $pass }} ({{ $passmark->pass_mark }}%) <br>
        Your Score: {{ $studentmark }}<br>
        @if($studentmark >= $pass)
            Status: <span class="badge badge-success">PASS</span>
        @else
            Status: <span class="badge badge-danger">FAIL</span>
        @endif

    </div>
    <br>
{{--    <table class="table table-bordered">--}}
{{--        <tr>--}}
{{--            <td>#SL</td>--}}
{{--            <td>Question</td>--}}
{{--            <td>Your Answer</td>--}}
{{--            <td>Points</td>--}}

{{--        </tr>--}}
{{--    @foreach($studentMark as $mark)--}}
{{--            <tr>--}}
{{--                <td>{{ $loop->iteration }}</td>--}}
{{--                <td>{{ $mark->question_line }}</td>--}}
{{--                @if($mark->correction == 1)--}}
{{--                    <td><span class="badge badge-success">{{ $mark->option_line }}</span></td>--}}
{{--                    <td>{{ $mark->mark_on_question }}</td>--}}
{{--                @else--}}
{{--                    <td><span class="badge badge-danger">{{ $mark->option_line }}</span></td>--}}
{{--                    <td>0</td>--}}
{{--                @endif--}}
{{--            </tr>--}}
{{--    @endforeach--}}
{{--    </table>--}}

</body>
</html>
