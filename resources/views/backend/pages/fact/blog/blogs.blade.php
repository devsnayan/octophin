@extends('backend.layout.master')

@section('title', 'Blogs - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>All Blogs</h3>
                            
                        </div>
                        <a href="{{ route('create.blog') }}" style="float: right" class="btn btn-sm btn-danger">Add New Blog</a>
                    </div>

                    @if(session()->has('success'))
                        <div class="alert alert-success my-5" role="alert">
                            {{ session()->get('success') }}
                        </div>
                    @endif 

                    <div class="panel-body" style="margin-top: 25px">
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
    </div>

@endsection
