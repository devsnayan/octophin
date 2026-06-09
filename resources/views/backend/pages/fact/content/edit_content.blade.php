@extends('backend.layout.master')

@section('title', 'Edit Content - Fact - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->content_name }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('fact/content/update/'.$edit->content_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="contentName">Content Name</label>
                                <input type="text" name="content_name" class="form-control @error('content_name') is-invalid @enderror" value="{{ $edit->content_name }}">
                                @error('content_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="eventDescription">Content Description</label>
                                <textarea name="contents" class="form-control @error('contents') is-invalid @enderror">{{ $edit->contents }}</textarea>
                                @error('contents')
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
                                <label for="currentCoverImage">Current Cover Image</label><br>
                                <input type="hidden" name="oldCover" value="{{ $edit->cover_image }}">
                                <img src="{{ $edit->cover_image }}" alt="" class="img-preview"><br>
                                <label for="uploadCover">Upload New Cover</label>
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


                            <button type="submit" class="btn btn-info">Update Content Info</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
