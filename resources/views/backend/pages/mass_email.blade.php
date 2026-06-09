<!doctype html>
<html lang="en">
  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="backend/editor/css/froala_editor.css">
    <link rel="stylesheet" href="backend/editor//css/froala_style.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/code_view.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/draggable.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/colors.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/emoticons.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/image_manager.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/image.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/line_breaker.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/table.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/char_counter.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/video.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/fullscreen.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/file.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/quick_insert.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/help.css">
    <link rel="stylesheet" href="backend/editor/css/third_party/spell_checker.css">
    <link rel="stylesheet" href="backend/editor/css/plugins/special_characters.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.3.0/codemirror.min.css">


    <style>
        #fr-logo{
            display: none;
        }
    </style>

    <title>Mass Notification</title>
  </head>
  <body>

 
  
<div class="container">

    
    <div class="row">

        <div class="col-12">
            <div class="panel panel-white">
                <div class="panel-heading clearfix">
                    <div class="panel-title">
                        <h3 class="text-center py-3">Send Mass Message To Your Users</h3>
                    </div>
                </div>
    
                <div class="panel-body" style="margin-top: 25px">
    
                    <form action="{{ route('sent.message') }}" method="post" enctype="multipart/form-data">
                        @csrf
            
                        <div class="row">
							<div class="col-md-5">
								<div class="form-group">
									<label for="">Users List</label><br>
									<input type="checkbox" id="parent" onclick="checkedAll()"> Select All <br>

										@foreach($users as $user)
											<input type="checkbox" id="child" name="receiver_email[]" value="{{ $user->email }}"> {{ $user->name }} ({{ $user->user_type }})
										@endforeach
								</div>

							</div>

							<div class="col-md-7">
								<div class="form-group">
									<input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Message Subject">
								
									@error('subject')
										<span class="invalid-feedback" role="alert">
											<strong style="color: red">{{ $message }}</strong>
										</span>
									@enderror
                                </div>
                                

								<div class="form-group">
                                    <textarea name="message_body" class="form-control @error('message_body') is-invalid @enderror"></textarea>
									@error('message_body')
										<span class="invalid-feedback" role="alert">
											<strong style="color: red">{{ $message }}</strong>
										</span>
									@enderror
                                </div>


                                <div class="form-group">
                                    <label for="attachFile">Attach File:</label>
                                    <input type="file" name="file_attached" class="form-control @error('file_attached') is-invalid @enderror">
									@error('file_attached')
										<span class="invalid-feedback" role="alert">
											<strong style="color: red">{{ $message }}</strong>
										</span>
									@enderror
                                </div>
                                


								<button type="submit" class="btn btn-info">Send</button>
							</div>
						</div>
						
                    </form>
					
					<a class="btn btn-warning" href="{{ route('home') }}">Back</a>
    
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
<script>
    function checkedAll() {
            var parent = document.getElementById('parent');
            var input = document.getElementsByTagName('input');

            if(parent.checked == true){
                for(var i = 0; i< input.length; i++){
                    if(input[i].type == "checkbox" && input[i].id == "child" && input[i].checked == false){
                        input[i].checked = true;
                    }
                }
            }

            if(parent.checked == false){
                for(var i = 0; i< input.length; i++){
                    if(input[i].type == "checkbox" && input[i].id == "child" && input[i].checked == true){
                        input[i].checked = false;
                    }
                }
            }
        }
</script>


<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.3.0/codemirror.min.js"></script>
  <script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.3.0/mode/xml/xml.min.js"></script>

  <script type="text/javascript" src="backend/editor/js/froala_editor.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/align.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/char_counter.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/code_beautifier.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/code_view.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/colors.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/draggable.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/emoticons.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/entities.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/file.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/font_size.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/font_family.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/fullscreen.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/image.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/image_manager.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/line_breaker.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/inline_style.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/link.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/lists.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/paragraph_format.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/paragraph_style.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/quick_insert.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/quote.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/table.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/save.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/url.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/video.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/help.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/print.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/third_party/spell_checker.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/special_characters.min.js"></script>
  <script type="text/javascript" src="backend/editor/js/plugins/word_paste.min.js"></script>


  <script>
    (function () {
      new FroalaEditor("#edit")
    })()
  </script>
  </body>
</html>