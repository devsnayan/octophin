@extends('backend.layout.master')

@section('title', 'Article - Megazine - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $view->article_title }}' Details</h3>
                        </div>

                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Megazine Cover</th>
                                <td><img src="{{ $view->magazine->cover_image }}" height="100px"></td>
                            </tr>

                            <tr>
                                <th>Megazine Name</th>
                                <td>{{ $view->magazine->magazine_title }}</td>
                            </tr>

                            <tr>
                                <th>Article Title</th>
                                <td>{{ $view->article_title }}</td>
                            </tr>

                            <tr>
                                <th>Summery</th>
                                <td><p>{{ $view->article_summery }}</p></td>
                            </tr>

                            <tr>
                                <th>Author Name</th>
                                <td>{{ $view->publisher->name }}</td>
                            </tr>

                            <tr>
                                <th>Publisher Type</th>
                                <td>{{ $view->publisher->role }}</td>
                            </tr>

                            <tr>
                                <th>Article File</th>
                                <td><a href="{{ $view->article_file }}" class="btn btn-primary btn-sm">Click To Open</td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>@if($view->status == 'publshied') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                            </tr>
                        </table>

                        <a href="{{ route('magazine.article') }}" class="btn btn-instagram">Back</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
