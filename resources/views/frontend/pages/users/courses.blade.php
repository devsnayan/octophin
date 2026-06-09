@extends('frontend.layout.master')
@section('title','Student Courses')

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

    .user_dashboard form .form-group, .user_dashboard form .form-group label, .user_dashboard form .form-group input{
        color: #fff;
    }

    .user_dashboard form button{
        background-color: #F26421;
        color: #fff;
        font-weight: 600;
        transition: 0.3s all ease-in-out;
    }

    .user_dashboard form button:hover{
        background-color: #fff;
        color: #F26421;
        transition: 0.3s all ease-in-out;
    }

</style>

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>Student Courses</h2>
</nav>


<div class="container my-5">
    <div class="user_dashboard">
        <div class="row">
            <div class="col-md-4 col-8">
                @includeIf('frontend.pages.components.user.leftbar')
            </div>


            <div class="col-md-7 offset-md-1 col-12">
                <h4 class="my-3 text-light">Courses</h4>                
                
                @if(session()->has('success'))
                    <div class="alert alert-success my-3" role="alert">
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if(session()->has('warning'))
                    <div class="alert alert-warning my-3" role="alert">
                        {{ session()->get('warning') }}
                    </div>
                @endif

               
                    <div class="row">
                          @foreach ($courses as $course)
                          <div class="col-md-6 col-12">
                              <div class="dashboard_card">
                                    <h4><a href="{{ route('student.course.classes',[$course->course->course_slug]) }}">{{ $course->course->course_title }}</a></h4>
                              </div>
                        </div>
                          @endforeach
                    </div>
                
            </div>
        </div>
    </div>
</div>


@endsection