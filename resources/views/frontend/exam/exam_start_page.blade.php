<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Start Exam</title>
</head>
<body>

<div style="width: 100px; margin: auto; margin-top: 50px!important;">
    <button onclick="startExamNow()" target="_blank" style="background: #023548; color: #fff; padding: 10px">Start Exam</button>
</div>
<br>

<a href="{{ route('home') }}"> <-- Go to Profile Page</a>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.0/axios.min.js"></script>
<script>
    function startExamNow(){

        axios.post('exam-history-insert')
        .then(function(response){
            if(response.status == 200){
                if(response.data == 1){
                    var basepath = window.location.origin;
                    var examURL = basepath+'/octophin/examination';
                    window.open(basepath+'/octophin/examination',"OCTOPHIN EXAM","titlebar=no,toolbar=no,fullscreen=yes,resizable=no");
                }
            }
        })
        .catch(function(error){
            //
        })

        
    }
</script>
</body>
</html>
