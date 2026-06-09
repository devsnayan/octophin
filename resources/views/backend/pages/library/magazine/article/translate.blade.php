@extends('backend.layout.master')

@section('title', 'Translate Article Details')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-10">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Translate Article Details</h3>
                        </div>
                    </div>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="panel-body" style="margin-top: 25px">
                        
                        <form action="{{ route('update.bn.article',[$article->article_slug]) }}" method="post">
                            @csrf

      
    
                            <div class="form-group">
                                <label for="Name">Article Title</label>
                                <input type="text" value="{{ $article->article_title }}" class="form-control" readonly>
                            </div>

                            <div class="form-group">
                              <label for="Name">Article Title (Translate - BN)</label>
                              <input type="text" value="{{ $article->title_bn }}" name="title_bn" class="form-control">
                          </div>

                            <div class="form-group">
                              <label for="shortDescription">Summery</label>
                              <textarea class="form-control" readonly>{{ $article->article_summery }}</textarea>
                          </div>

                          <div class="form-group">
                              <label for="shortDescription">Summery (Translate - BN)</label>
                              <textarea class="form-control" name="summery_bn">{{ $article->summery_bn }}</textarea>
                          </div>
    
      
                          <button type="submit" class="btn btn-info">Translation</button>
                  
                        </form>

                    </div>

                </div>

            
  

            </div>

        </div>
    </div>

@endsection
