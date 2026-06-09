@extends('backend.layout.master')

@section('title', 'News - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $view->news_headline }}' Details</h3>
                        </div>

                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">

                            <tr>
                                <th width="20%">News Headline</th>
                                <td>{{ $view->news_headline }}</td>
                            </tr>


                            <tr>
                                <th>Description</th>
                                <td><p>{{ $view->news_description }}</p></td>
                            </tr>

                            <tr>
                                <th>Cover Image</th>
                                <td><img src="{{ $view->cover_image }}" width="200px"></td>
                            </tr>

                            <tr>
                                <th>Reference Link</th>
                                <td><a href="{{ $view->ref_link }}" target="_blank">Link</a></td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>@if($view->status == 'active') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                            </tr>
                        </table>

                        <a href="{{ route('library.news') }}" class="btn btn-instagram">Back</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
