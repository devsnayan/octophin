@extends('backend.layout.master')

@section('title', 'Add New Event - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Event</h3>
                        </div>
                        <a href="{{ route('events') }}" style="float: right" class="btn btn-sm btn-danger">All Events</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('event.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="eventName">Event Name</label>
                                <input type="text" name="event_name" class="form-control @error('event_name') is-invalid @enderror" value="{{ old('event_name') }}">
                                @error('event_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="eventDescription">Event Description</label>
                                <textarea name="event_description" class="form-control @error('event_description') is-invalid @enderror">{{ old('event_description') }}</textarea>
                                @error('event_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="eventDate">Event Start Date</label>
                                <input type="date" name="event_start_date" class="@error('event_start_date') is-invalid @enderror" value="{{ old('event_start_date') }}" style="padding: 7px; width: 100%; border: 1px solid #E2E2E2; border-radius: 2px">
                                @error('event_start_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="eventDate">Event End Date</label>
                                <input type="date" name="event_end_date" class="@error('event_end_date') is-invalid @enderror" value="{{ old('event_end_date') }}" style="padding: 7px; width: 100%; border: 1px solid #E2E2E2; border-radius: 2px">
                                @error('event_end_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="newsHeadline">Event Link</label>
                                <input type="url" name="event_link" placeholder="https://example.com" class="form-control @error('event_link') is-invalid @enderror" value="{{ old('event_link') }}">
                                @error('event_link')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadCover">Upload Event Banner</label>
                                <input type="file" name="cover_image" value="{{ old('cover_image') }}" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Create Event</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
