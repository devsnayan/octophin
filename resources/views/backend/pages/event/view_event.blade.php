@extends('backend.layout.master')

@section('title', 'Event - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $view->event_name }}' Details</h3>
                        </div>

                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">

                            <tr>
                                <th width="20%">Event Name</th>
                                <td>{{ $view->event_name }}</td>
                            </tr>

                            <tr>
                                <th>Event Date</th>
                                <td><b>From</b> {{ Carbon\Carbon::make($view->event_start_date)->format('d M, Y') }} <b>To</b> 
                                    @if($view->event_end_date)
                                        {{ Carbon\Carbon::make($view->event_end_date)->format('d M, Y') }}
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Event Description</th>
                                <td><p>{{ $view->event_description }}</p></td>
                            </tr>

                            <tr>
                                <th>Cover Image</th>
                                <td><img src="{{ $view->cover_image }}" alt="" class="img-preview"></td>
                            </tr>

                            <tr>
                                <th>Event Link</th>
                                <td><a href="{{ $view->event_link }}" target="_blank">Link</a></td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>@if($view->status == 'active') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                            </tr>
                        </table>

                        <a href="{{ route('events') }}" class="btn btn-instagram">Back</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
