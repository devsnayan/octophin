@extends('backend.layout.master')

@section('title', 'Edit Event - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->event_name }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('event/update/'.$edit->event_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="eventName">Event Name</label>
                                <input type="text" name="event_name" class="form-control @error('event_name') is-invalid @enderror" value="{{ $edit->event_name }}">
                                @error('event_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="eventDescription">Event Description</label>
                                <textarea name="event_description" class="form-control @error('event_description') is-invalid @enderror">{{ $edit->event_description }}</textarea>
                                @error('event_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="eventDate">Event Start Date</label>
                                <input type="date" name="event_start_date" class="@error('event_start_date') is-invalid @enderror" value="{{ $edit->event_start_date }}" style="padding: 7px; width: 100%; border: 1px solid #E2E2E2; border-radius: 2px">
                                @error('event_start_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="eventDate">Event End Date</label>
                                <input type="date" name="event_end_date" class="@error('event_end_date') is-invalid @enderror" value="{{ $edit->event_end_date }}" style="padding: 7px; width: 100%; border: 1px solid #E2E2E2; border-radius: 2px">
                                @error('event_end_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="refLink">Event Link</label>
                                <input type="text" name="event_link" class="form-control @error('event_link') is-invalid @enderror" value="{{ $edit->event_link }}">
                                @error('event_link')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="currentCoverImage">Current Event Banner</label><br>
                                <input type="hidden" name="oldCover" value="{{ $edit->cover_image }}">
                                <img src="{{ $edit->cover_image }}" alt="" class="img-preview"><br>
                                <label for="uploadCover">Upload New Banner</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Update Status</label><br>
                                @if($edit->status == 'active')
                                    <input type="radio" name="status" value="active" checked> Active &nbsp;
                                    <input type="radio" name="status" value="inactive"> Inactive
                                @else
                                    <input type="radio" name="status" value="active"> Active &nbsp;
                                    <input type="radio" name="status" value="inactive" checked> Inactive
                                @endif
                            </div>


                            <button type="submit" class="btn btn-info">Update Event Info</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
