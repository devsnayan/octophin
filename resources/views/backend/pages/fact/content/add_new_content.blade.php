@extends('backend.layout.master')

@section('title', 'Add New Content - Fact - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Content</h3>
                        </div>
                        <a href="{{ route('content.facts') }}" style="float: right" class="btn btn-sm btn-danger">All Contents</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('content.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="contentName">Content Name</label>
                                <input type="text" name="content_name" class="form-control @error('content_name') is-invalid @enderror" value="{{ old('content_name') }}">
                                @error('content_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="contents">Contents</label>
                                <textarea name="contents" class="form-control @error('contents') is-invalid @enderror">{{ old('contents') }}</textarea>
                                @error('contents')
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

                            <div class="form-group">
                                <label for="uploadCover">Upload Cover Image</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Content Insert</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
