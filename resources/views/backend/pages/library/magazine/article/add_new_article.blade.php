@extends('backend.layout.master')

@section('title', 'Add New Artcle - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Article</h3>
                        </div>
                        <a href="{{ route('magazine.article') }}" style="float: right" class="btn btn-sm btn-danger">All Articles</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('article.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="articleTitle">Article Title</label>
                                <input type="text" name="article_title" class="form-control @error('article_title') is-invalid @enderror" value="{{ old('article_title') }}">
                                @error('article_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="articleSummery">Article Summery</label>
                                <textarea name="article_summery" class="form-control @error('article_summery') is-invalid @enderror">{{ old('article_summery') }}</textarea>
                                @error('article_summery')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="selectMegazine">Select A Megazine</label>
                                <select name="magazine_id" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                                    <option selected disabled>Select One</option>
                                    @foreach($magazines as $megazine)
                                        <option value="{{ $megazine->id }}">{{ $megazine->magazine_title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="uploadFile">Upload Article File</label>
                                <input type="file" name="article_file" class="form-control @error('article_file') is-invalid @enderror">
                                @error('article_file')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Add Article</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
