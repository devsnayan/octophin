@extends('backend.layout.master')

@section('title', 'Translate Magazine Details')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-10">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Translate Magazine Details</h3>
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
                        
                        <form action="{{ route('update.bn.magazine',[$mag->magazine_slug]) }}" method="post">
                            @csrf

                            <div class="form-group">
                                <label for="Name">Magazine Title</label>
                                <input type="text" value="{{ $mag->magazine_title }}" class="form-control" readonly>
                            </div>

                            <div class="form-group">
                              <label for="Name">Magazine Title (Translate - BN)</label>
                              <input type="text" value="{{ $mag->title_bn }}" name="title_bn" class="form-control">
                          </div>

                            <div class="form-group">
                              <label for="shortDescription">Short Description</label>
                              <textarea class="form-control" readonly>{{ $mag->short_description }}</textarea>
                          </div>

                          <div class="form-group">
                              <label for="shortDescription">Summery (Translate - BN)</label>
                              <textarea class="form-control" name="description_bn">{{ $mag->description_bn }}</textarea>
                          </div>
    
      
                          <button type="submit" class="btn btn-info">Translation</button>
                  
                        </form>

                    </div>

                </div>

            
  

            </div>

        </div>
    </div>

@endsection
