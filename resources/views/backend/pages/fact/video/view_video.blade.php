@extends('backend.layout.master')

@section('title', 'Video - Fact - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $view->video_title }}' Details</h3>
                        </div>

                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">

                            <tr>
                                <th width="20%">Video Title</th>
                                <td>{{ $view->video_title }}</td>
                            </tr>

                            <tr>
                                <th width="20%">Author Name</th>
                                <td>{{ $view->user->name }}</td>
                            </tr>

                            <tr>
                                <th>Video Link</th>
                                <td><a href="https://www.youtube.com/watch?v={{ $view->video_link }}{{ $view->video_link }}" target="_blank">Link</a></td>
                            </tr>

                            <tr>
                                <th>Tags</th>
                                <td><p>{{ $view->tags }}</p></td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>@if($view->status == 'active') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                            </tr>
                        </table>

                        <a href="{{ route('video.facts') }}" class="btn btn-instagram">Back</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
