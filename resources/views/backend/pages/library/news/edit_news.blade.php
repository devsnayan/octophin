@extends('backend.layout.master')

@section('title', 'Edit News - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->news_headline }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('library/news/update/'.$edit->news_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="newsHeadline">News Headline</label>
                                <input type="text" name="news_headline" class="form-control @error('news_headline') is-invalid @enderror" value="{{ $edit->news_headline }}">
                                @error('news_headline')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="newsDescription">News Description</label>
                                <textarea name="news_description" class="form-control @error('news_description') is-invalid @enderror">{{ $edit->news_description }}</textarea>
                                @error('news_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="refLink">News Reference Link</label>
                                <input type="text" name="ref_link" class="form-control @error('ref_link') is-invalid @enderror" value="{{ $edit->ref_link }}">
                                @error('ref_link')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="currentCoverImage">Current Paper Cover</label><br>
                                <input type="hidden" name="oldCover" value="{{ $edit->cover_image }}">
                                <img src="{{ $edit->cover_image }}" width="100px"><br>
                                <label for="uploadCover">Upload New Paper Cover</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Update News</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
