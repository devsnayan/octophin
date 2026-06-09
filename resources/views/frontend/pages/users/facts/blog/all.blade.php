@extends('frontend.layout.master')
@section('title','All Blogs')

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
    <h2>All Blog</h2>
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
            
                <a href="{{ route('create.blog') }}" style="float: right" class="mb-5 btn btn-sm btn-danger">Add Blog</a>
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>#SL</th>
                        <th width="20%">Cover Image</th>
                        <th>Title</th>
                        <th>Writer</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><img width="150" src="{{ $blog->cover_image }}" alt="{{ $blog->blog_title }}"></td>
                            <td>{{ $blog->blog_title }}</td>
                            <td>{{ $blog->user->name }}</td>
                            <td><span class="badge badge-info">{{ $blog->status }}</span></td>
                            <td>
                                {{-- <ahref="route('blog.view',[$blog->blog_slug])" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>  --}}
                                <a href="{{ route('blog.edit',[$blog->blog_slug]) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                <a href="{{ route('blog.remove',[$blog->blog_slug]) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a> 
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


@endsection