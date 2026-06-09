@extends('frontend.layout.master')
@section('title','All Posters')

@section('content')

@includeIf('frontend.layout.navigation')

<style>
    .user_dashboard .left_bar ul{
        list-style: none;
        padding-left: 0;
    }

    .user_dashboard .left_bar ul li{
        border-bottom: 1px solid #fff;
    }

    .user_dashboard .left_bar ul li:first-child{
        background-color: #F26421;
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 20px;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        border-bottom: none;
    }

    .user_dashboard .left_bar ul li a{
        text-decoration: none;
        font-size: 1rem;
        color: #fff; 
        font-weight: 500;
        transition: all 0.2s ease-in-out;
    }

    .user_dashboard .left_bar ul li a:hover{
        padding-left: 20px;
        color: #F26421; 
        transition: all 0.4s ease-in-out;
    }

    .user_dashboard .dashboard_card{
        width: 100%;
        text-align: center;
        background-color: #FFFFCC;
        padding: 30px 10px;
        border-radius: 10px;
    }

    .user_dashboard .dashboard_card a{
        text-decoration: none;
        color: #333;
        font-size: 2rem;
        transition: all 0.2s ease-in-out;
    }

    .user_dashboard .dashboard_card a:hover{
        color: #F26421;
        transition: all 0.4s ease-in-out;
    }

    .user_dashboard table {
        color: #fff;
    }

    

</style>

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>All Posters</h2>
</nav>


<div class="container my-5">
    <div class="user_dashboard">
        <div class="row">
            <div class="col-md-4 col-8">
                @includeIf('frontend.pages.components.user.leftbar')
            </div>

            <div class="col-md-8 col-12">
                @if(session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session()->get('success') }}
                        </div>
                    @endif 
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#createPoster">Create Poster</button>
                    
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>#SL</th>
                            <th>Cover Image</th>
                            <th>Title</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($posters as $cont)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><img width="100px" src="{{ $cont->featured_image }}" alt="{{ $cont->content_name }}"></td>
                                <td>{{ $cont->poster_title }}</td>
                                <td>
                                    <a href="{{ route('poster.add_image',[$cont->poster_slug]) }}" class="btn btn-sm btn-primary"><i class="fa fa-file-image"></i></a>
                                    <a href="{{ route('poster.edit',[$cont->poster_slug]) }}" class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                    <a href="{{ route('poster.remove',[$cont->poster_slug]) }}" id="delete" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center">No Data Found</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
    
            </div>
        </div>
    </div>
</div>



<!-- Modal -->
<div class="modal fade" id="createPoster" tabindex="-1" role="dialog" aria-labelledby="createPosterLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createPosterLabelTitle">Create Poster</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('poster.added') }}" method="post" enctype="multipart/form-data">
          @csrf
        <div class="modal-body">
            <div class="form-group">
                <label for="">Poster Title</label>
                <input type="text" name="poster_title" class="form-control">
            </div>

            <div class="form-group">
                <label for="">Featured Image</label>
                <input type="file" name="featured_image" class="form-control">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Add New</button>
        </div>

      </form>

      
    </div>
  </div>
</div>

@endsection