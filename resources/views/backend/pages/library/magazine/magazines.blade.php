@extends('backend.layout.master')

@section('title', 'Magazines - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Magazines</h3>
                        </div>
                        <a href="{{ route('add.magazine') }}" style="float: right" class="btn btn-sm btn-danger">Add New Magazine</a>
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
                                @forelse($magazines as $mag)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $mag->magazine_title }}</td>
                                    <td><img class="img-preview" src="{{ $mag->cover_image }}" alt="{{ $mag->magazine_title }}"></td>
                                    <td><span class="badge badge-info">{{ $mag->status }}</span></td>
                                    <td>
                                        <a href="{{ url('library/magazine/view/'.$mag->magazine_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('library/magazine/edit/'.$mag->magazine_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('library/magazine/remove/'.$mag->magazine_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                        <a href="{{ url('library/magazine/translate/'.$mag->magazine_slug) }}" class="btn btn-sm btn-info"><i class="fa fa-language"></i></a>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">No Data Found</td>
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
