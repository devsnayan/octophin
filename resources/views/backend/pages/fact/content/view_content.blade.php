@extends('backend.layout.master')

@section('title', 'Event - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $view->content_name }}' Details</h3>
                        </div>

                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">

                            <tr>
                                <th width="20%">Content Name</th>
                                <td>{{ $view->content_name }}</td>
                            </tr>

                            <tr>
                                <th>Content Description</th>
                                <td><p>{{ $view->contents }}</p></td>
                            </tr>

                            <tr>
                                <th>Content Tags</th>
                                <td><p>{{ $view->tags }}</p></td>
                            </tr>

                            <tr>
                                <th>Cover Image</th>
                                <td><img src="{{ $view->cover_image }}" alt="" class="img-preview"></td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>@if($view->status == 'active') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                            </tr>
                        </table>

                        <a href="{{ route('content.facts') }}" class="btn btn-instagram">Back</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
