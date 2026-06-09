@extends('backend.layout.master')

@section('title', 'Edit Magazine - Library - Octophin')

@section('main')

<style>
    label{font-weight:bold; color: darkgreen}
</style>
    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->article_slug }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('library/magazine/article/update/'.$edit->article_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="articleTitle">Article Title</label>
                                <input type="text" name="article_title" class="form-control @error('article_title') is-invalid @enderror" value="{{ $edit->article_title }}">
                                @error('article_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="articleSummery">Article Summery</label>
                                <textarea name="article_summery" class="form-control @error('article_summery') is-invalid @enderror">{{ $edit->article_summery }}</textarea>
                                @error('article_summery')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadFile">Update Article File</label>
                                <input type="file" name="article_file" class="form-control @error('article_file') is-invalid @enderror">
                                @error('article_file')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror

                                <input type="hidden" name="old_file" value="{{ $edit->article_file }}">
                            </div>

                            <br>
                            <div class="form-group">
                                <label for="updateStatus">Update Article Status</label><br>
                                
                                <input type="radio" name="status" value="pending" @if($edit->status == 'pending') checked @endif> Pending &nbsp;

                                <input type="radio" name="status" value="published" @if($edit->status == 'published') checked @endif> Published

                                <input type="radio" name="status" value="revision" @if($edit->status == 'revision') checked @endif> Revision
                            </div>


                            <button type="submit" class="btn btn-info">Update Article</button>
                        </form>
                        <br>
                        <a href="{{ route('library.magazine') }}" class="btn btn-primary">Back</a>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
