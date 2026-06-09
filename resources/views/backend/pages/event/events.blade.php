@extends('backend.layout.master')

@section('title', 'Events - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Events</h3>
                        </div>
                        <a href="{{ route('add.event') }}" style="float: right" class="btn btn-sm btn-danger">Add New Event</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Title</th>
                                <th>Cover Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($events as $mag)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $mag->event_name }}</td>
                                    <td><img class="img-preview" src="{{ $mag->cover_image }}" alt="{{ $mag->news_headline }}"></td>
                                    <td><span class="badge badge-info">{{ $mag->status }}</span></td>
                                    <td>
                                        <a href="{{ url('event/view/'.$mag->event_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('event/edit/'.$mag->event_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('event/remove/'.$mag->event_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                        <a href="{{ route('event.registers',[$mag->event_slug]) }}" class="btn btn-sm btn-info"><i class="fa fa-users"></i></a>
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
