@extends('frontend.layout.master')
@section('title','Edit Content')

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

    .user_dashboard form, .user_dashboard form textarea{
        color: #fff;
    }

    

</style>

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>User Dashboard</h2>
</nav>


<div class="container my-5">
    <div class="user_dashboard">
        <div class="row">
            <div class="col-md-4 col-8">
                @includeIf('frontend.pages.components.user.leftbar')
            </div>

            <div class="col-md-8 col-12">
                <form action="{{ url('fact/content/update/'.$edit->content_slug) }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="contentName">Content Name</label>
                        <input type="text" name="content_name" class="form-control @error('content_name') is-invalid @enderror" value="{{ $edit->content_name }}">
                        @error('content_name')
                        <span class="invalid-feedback" role="alert">
                                <strong style="color: red">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="eventDescription">Content Description</label>
                        <textarea name="contents" class="form-control @error('contents') is-invalid @enderror">{{ $edit->contents }}</textarea>
                        @error('contents')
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
                        <label for="currentCoverImage">Current Cover Image</label><br>
                        <input type="hidden" name="oldCover" value="{{ $edit->cover_image }}">
                        <img src="{{ $edit->cover_image }}" alt="" class="img-fluid w-25"><br>
                        <label for="uploadCover">Upload New Cover</label>
                        <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                        @error('cover_image')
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


                    <button type="submit" class="btn btn-info">Update Content Info</button>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection