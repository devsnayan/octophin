@extends('backend.layout.master')

@section('title', 'Research Papers - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Papers</h3>
                        </div>
                        <a href="{{ route('add.paper') }}" style="float: right" class="btn btn-sm btn-danger">Add New Paper</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Title</th>
                                    <th>Cover Image</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($papers as $mag)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $mag->paper_title }}</td>
                                    <td><img class="img-preview" src="{{ $mag->cover_image }}" alt="{{ $mag->paper_title }}"></td>
                                    <td>{{ $mag->user->name }}</td>
                                    <td><span class="badge badge-info">{{ $mag->status }}</span></td>
                                    <td>
                                        <a href="{{ url('library/paper/view/'.$mag->paper_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('library/paper/edit/'.$mag->paper_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('library/paper/remove/'.$mag->paper_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
