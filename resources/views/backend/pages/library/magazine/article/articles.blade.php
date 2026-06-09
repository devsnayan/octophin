@extends('backend.layout.master')

@section('title', 'Articles - Megazine - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Articles</h3>
                        </div>
                        <a href="{{ route('add.article') }}" style="float: right" class="btn btn-sm btn-danger">Add New Article</a>
                    </div>


                    <div class="panel-body" style="margin-top: 25px">
                        @if(session()->has('success'))
                            
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
                            </div>

                        @elseif(session()->has('warning'))
                            <div class="alert alert-warning">
                                {{ session()->get('warning') }}
                            </div>
                        @endif
                    
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Title</th>
                                    <th>Megazine</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($articles as $art)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $art->article_title }}</td>
                                    <td>{{ $art->magazine->magazine_title }}</td>
                                    <td>{{ $art->publisher->name }}</td>
                                    <td><span class="badge badge-info">{{ $art->status }}</span></td>
                                    <td>
                                        <a href="{{ url('library/magazine/article/view/'.$art->article_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('library/magazine/article/edit/'.$art->article_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('library/magazine/article/remove/'.$art->article_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                        <a href="{{ url('library/magazine/article/translate/'.$art->article_slug) }}" class="btn btn-sm btn-info"><i class="fa fa-language"></i></a>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No Data Found</td>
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
