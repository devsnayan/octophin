@extends('backend.layout.master')

@section('title', 'Translate Member Details')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-10">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Translate Member Details</h3>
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
                        
                        <form action="{{ route('update.bn.body_member',[$member->id]) }}" method="post" enctype="multipart/form-data">
                            @csrf

      
    
                            <div class="form-group">
                                <label for="Name">Member Name</label>
                                <input type="text" value="{{ $member->member_name }}" class="form-control" readonly>
                            </div>

                            <div class="form-group">
                              <label for="Name">Member Name (Translate - BN)</label>
                              <input type="text" value="{{ $member->name_bn }}" name="name_bn" class="form-control">
                          </div>

                            <div class="form-group">
                              <label for="shortDescription">Short Description</label>
                              <textarea class="form-control" readonly>{{ $member->short_description }}</textarea>
                          </div>

                          <div class="form-group">
                              <label for="shortDescription">Short Description (Translate - BN)</label>
                              <textarea name="description_bn" class="form-control">{{ $member->description_bn }}</textarea>
                          </div>
    
      
                          <button type="submit" class="btn btn-info">Translation</button>
                  
                        </form>

                    </div>

                </div>

            
  

            </div>

        </div>
    </div>

@endsection
