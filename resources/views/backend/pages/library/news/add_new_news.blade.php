@extends('backend.layout.master')

@section('title', 'Add New News - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New News</h3>
                        </div>
                        <a href="{{ route('library.news') }}" style="float: right" class="btn btn-sm btn-danger">All News</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('news.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="newsHeadline">News Headline</label>
                                <input type="text" name="news_headline" class="form-control @error('news_headline') is-invalid @enderror" value="{{ old('news_headline') }}">
                                @error('news_headline')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="newsDescription">News Description</label>
                                <textarea name="news_description" class="form-control @error('news_description') is-invalid @enderror">{{ old('news_description') }}</textarea>
                                @error('news_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="newsHeadline">News Reference Link (optional)</label>
                                <input type="text" name="ref_link" placeholder="https://example.com" class="form-control @error('ref_link') is-invalid @enderror" value="{{ old('ref_link') }}">
                                @error('ref_link')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadCover">Upload News Cover</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Submit Paper</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
