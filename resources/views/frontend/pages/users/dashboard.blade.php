@extends('frontend.layout.master')
@section('title','User Dashboard')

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

            <div class="col-md-1"></div>

            <div class="col-md-7 col-12">
                
                @if(Auth::user()->status == 0 && Auth::user()->user_type != 'student')
                    <div class="alert alert-danger mb-3" role="alert">
                        <strong>Account Not Approved</strong>
                    </div>
                @endif
                
                <div class="row">
                    <div class="col-md-4 col-6">
                        <div class="dashboard_card">
                            <a href="{{ route('user.profile') }}">
                                <div class="icon">
                                    <i class="fa fa-user"></i>
                                </div>
                                <h4>Profile</h4>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-4 col-6">
                        @if(Auth::user()->user_type == 'student')
                        <div class="dashboard_card">
                            <a href="{{ route('student.courses') }}">
                                <div class="icon">
                                    <i class="fa fa-book"></i>
                                </div>
                                <h4>Courses</h4>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection