@extends('backend.layout.master')

@section('title', 'Contents - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Events</h3>
                        </div>
                        <a href="{{ route('add.content') }}" style="float: right" class="btn btn-sm btn-danger">Add New Content</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Cover Image</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($contents as $cont)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img class="img-preview" src="{{ $cont->cover_image }}" alt="{{ $cont->content_name }}"></td>
                                    <td>{{ $cont->content_name }}</td>
                                    <td>{{ $cont->user->name }}</td>
                                    <td><span class="badge badge-info">{{ $cont->status }}</span></td>
                                    <td>
                                        <a href="{{ url('fact/content/view/'.$cont->content_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('fact/content/edit/'.$cont->content_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('fact/content/remove/'.$cont->content_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
