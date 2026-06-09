@extends('backend.layout.master')

@section('title', 'Add Video - Fact - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Video</h3>
                        </div>
                        <a href="{{ route('video.facts') }}" style="float: right" class="btn btn-sm btn-danger">All Videos</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('video.added') }}" method="post">
                            @csrf

                            <div class="form-group">
                                <label for="videoTitle">Video Title</label>
                                <input type="text" name="video_title" class="form-control @error('video_title') is-invalid @enderror" value="{{ old('video_title') }}">
                                @error('video_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="videoLink">Video Embed ID</label>
                                <input type="text" name="video_link" class="form-control @error('video_link') is-invalid @enderror" value="{{ old('video_link') }}">
                                @error('video_link')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="tags">Tags</label>
                                <input type="text" data-role="tagsinput" name="tags" class="form-control @error('tags') is-invalid @enderror" value="{{ old('tags') }}">
                                @error('tags')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Video Insert</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
