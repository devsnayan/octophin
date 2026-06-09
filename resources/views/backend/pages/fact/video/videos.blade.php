@extends('backend.layout.master')

@section('title', 'Videos - Fact - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Events</h3>
                        </div>
                        <a href="{{ route('add.video') }}" style="float: right" class="btn btn-sm btn-danger">Add New Video</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($videos as $vid)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $vid->video_title }}</td>
                                    <td>{{ $vid->user->name }}</td>
                                    <td><span class="badge badge-info">{{ $vid->status }}</span></td>
                                    <td>
                                        <a href="{{ url('fact/video/view/'.$vid->video_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('fact/video/edit/'.$vid->video_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('fact/video/remove/'.$vid->video_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
