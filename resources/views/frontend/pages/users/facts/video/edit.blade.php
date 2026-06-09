@extends('frontend.layout.master')
@section('title','Edit Video')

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

    .user_dashboard form label{
        color: #fff;
    }

    .user_dashboard form{
        color: #fff;
    }

    

</style>

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>Edit Video</h2>
</nav>


<div class="container my-5">
    <div class="user_dashboard">
        <div class="row">
            <div class="col-md-4 col-8">
                @includeIf('frontend.pages.components.user.leftbar')
            </div>

            <div class="col-md-8 col-12">
                <form action="{{ url('fact/video/update/'.$edit->video_slug) }}" method="post">
                    @csrf

                    <div class="form-group">
                        <label for="videoTitle">Video Title</label>
                        <input type="text" name="video_title" class="form-control @error('video_title') is-invalid @enderror" value="{{ $edit->video_title }}">
                        @error('video_title')
                        <span class="invalid-feedback" role="alert">
                                <strong style="color: red">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="videoLink">Video Embed ID</label>
                        <input type="text" name="video_link" class="form-control @error('video_link') is-invalid @enderror" value="{{ $edit->video_link }}">
                        @error('video_link')
                        <span class="invalid-feedback" role="alert">
                                <strong style="color: red">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tags">Tags</label>
                        <input type="text" name="tags" data-role="tagsinput" class="@error('tags') is-invalid @enderror" value="{{ $edit->tags }}">
                        @error('tags')
                        <span class="invalid-feedback" role="alert">
                                <strong style="color: red">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Update Status</label><br>
                        @if($edit->status == 'active')
                            <input type="radio" name="status" value="active" checked> Active &nbsp;
                            <input type="radio" name="status" value="inactive"> Inactive
                        @else
                            <input type="radio" name="status" value="active"> Active &nbsp;
                            <input type="radio" name="status" value="inactive" checked> Inactive
                        @endif
                    </div>


                    <button type="submit" class="btn btn-info">Update Video Info</button>
                </form>
    
            </div>
        </div>
    </div>
</div>


@endsection