@extends('backend.layout.master')

@section('title', 'News - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All News</h3>
                        </div>
                        <a href="{{ route('add.news') }}" style="float: right" class="btn btn-sm btn-danger">Add New News</a>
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
                                @forelse($news as $mag)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $mag->news_headline }}</td>
                                    <td><img src="{{ $mag->cover_image }}" width="100px"></td>
                                    <td><span class="badge badge-info">{{ $mag->status }}</span></td>
                                    <td>
                                        <a href="{{ url('library/news/view/'.$mag->news_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('library/news/edit/'.$mag->news_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('library/news/remove/'.$mag->news_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
