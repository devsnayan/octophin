@extends('backend.layout.master')

@section('title', 'Gallery - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Gallery</h3>
                        </div>
                        <a href="{{ route('add.image') }}" style="float: right" class="btn btn-sm btn-danger">Add Media</a>

                        @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
                            </div>
                        @endif
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Image</th>
                                <th width="40%">Description</th>
                                <th width="20%">URL</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($gallery as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img src="{{ $item->social_image }}" alt="" width="150"></td>
                                    <td>{{ $item->media_description }}</td>
                                    <td>{{ $item->social_link }}</td>
                                    <td>
                                        <a href="{{ route('remove.social.media',[$item->id]) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
