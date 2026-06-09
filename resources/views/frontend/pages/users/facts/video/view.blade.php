@extends('frontend.layout.master')
@section('title','View Video')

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
    <h2>View Video</h2>
</nav>


<div class="container my-5">
    <div class="user_dashboard">
        <div class="row">
            <div class="col-md-4 col-8">
                @includeIf('frontend.pages.components.user.leftbar')
            </div>

            <div class="col-md-8 col-12">
                <table class="table table-bordered">

                    <tr>
                        <th width="20%">Video Title</th>
                        <td>{{ $view->video_title }}</td>
                    </tr>

                    <tr>
                        <th>Video Link</th>
                        <td><a href="https://www.youtube.com/watch?v={{ $view->video_link }}" target="_blank">Link</a></td>
                    </tr>

                    <tr>
                        <th>Tags</th>
                        <td><p>{{ $view->tags }}</p></td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>@if($view->status == 'active') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                    </tr>
                </table>
    
            </div>
        </div>
    </div>
</div>


@endsection