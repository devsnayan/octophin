<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Exam Page</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="{{ asset('frontend/timer/TimeCircles.css') }}" rel="stylesheet">

    <style>
        #examTimer{
            height: 120px;
            float: right;
            overflow: hidden;
        }

        span, li{
            color: #222;
        }
        
    </style>
</head>

<body>
    <div class="container" >
        <div class="row mt-5">
            <div class="col-md-1 col-lg-1"></div>
            <div class="col-md-10 col-lg-10 col-12 mb-5">

                <div class="jumbotron overflow-hidden">
                    <h2 class="text-center py-2 text-uppercase">{{ $examData->exam_title }}</h2>
                    <div id="#showTimeOver" style="padding: 10px; color: red; text-align: center; font-weight: bold"></div>
                    <hr>
                    <div id="examTimer" style="overflow: hidden" data-timer="{{ $examData->time_limits*60 }}"></div>

                </div>
                <div class="row">
                    <div class="col-md-1 col-lg-1"></div>
                    <div class="col-md-9 col-lg-9">
                        <form action="{{ url('student/answer/script') }}" method="post">
                            @csrf

                            <input type="hidden" id="stdId" name="student_id" value="{{ Auth::id() }}">
                            <input type="hidden" id="exmId" name="exam_id" value="{{ $examData->id }}">

                            @foreach($examData->questions as $key => $que)
                            <div class="questionSection text-white" style="overflow: hidden">
                                <h4 class="mb-3">
                                    <input type="hidden" id="queId" name="question_id_{{ $key + 1 }}" value="{{ $que->id }}">
                                    <span class="float-left">{{ $loop->iteration }}. {{ $que->question_line }}</span>
                                    <span class="float-right">{{ $que->mark_on_question }}</span>
                                </h4>
                                <br>

                                <ul style="list-style: none">
                                    @foreach($que->options as $opt)
                                        <li><input type="radio" id="optId" name="{{ $key + 1 }}_answer" value="{{ $opt->option_num }}"> {{ $opt->option_line }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endforeach

                            <button type="submit" id="submitScript" class="btn btn-success">Submit</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script type="text/javascript" src="{{ asset('frontend/timer/TimeCircles.js') }}"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js"></script>

    <script>
        document.addEventListener('contextmenu', event => event.preventDefault());
        function disableF5(e){
           if ((e.which || e.keyCode) == 116 || (e.which || e.keyCode) == 82) e.preventDefault();
        }
        $(document).ready(function(){
           $(document).on("keydown", disableF5);
        });

        $("#examTimer").TimeCircles({
            time:{
                Days: {
                    show: false
                },
                Hours: {
                    show: false
                }
            },

        });

        setInterval(function (){
           var remainSec = $('#examTimer').TimeCircles().getTime();

           axios.post()
           .then(function(response){

           })
           .catch(function(error){

           })

            if(remainSec < 1){
                clearInterval();
                $('#examTimer').TimeCircles().destroy();
                $('#submitScript').click();
            }
        },1000);

    </script>
</body>
</html>