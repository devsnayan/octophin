@extends('backend.layout.master')

@section('title', 'Edit Video - Fact - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->video_title }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('fact/video/update/'.$edit->video_slug) }}" method="post">
                            @csrf

                            <div class="form-group">
                                <label for="videoTitle">Video Title</label>
                                <input type="text" name="video_title" class="form-control @error('video_title') is-invalid @enderror" value="{{ $edit->video_title }}">
                                @error('video_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="videoLink">Video Embed ID</label>
                                <input type="text" name="video_link" class="form-control @error('video_link') is-invalid @enderror" value="{{ $edit->video_link }}">
                                @error('video_link')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tags">Tags</label>
                                <input type="text" name="tags" data-role="tagsinput" class="@error('tags') is-invalid @enderror" value="{{ $edit->tags }}">
                                @error('tags')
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


                            <button type="submit" class="btn btn-info">Update Video Info</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
