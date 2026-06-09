@extends('backend.layout.master')

@section('title', 'Edit Blog - Fact - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Blog</h3>
                        </div>
                        <a href="{{ route('fact.blog') }}" style="float: right" class="btn btn-sm btn-danger">Back</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('blog.update',[$blog->blog_slug]) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="">Blog Title</label>
                                <input type="text" name="blog_title" class="form-control @error('blog_title') is-invalid @enderror" value="{{ $blog->blog_title }}">
                                @error('blog_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="contents">Blog Content</label>
                                <textarea name="blog_content" class="form-control @error('blog_content') is-invalid @enderror">{{ $blog->blog_content }}</textarea>
                                @error('blog_content')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tags">Tags</label>
                                <input type="text" data-role="tagsinput" name="tags" class="form-control @error('tags') is-invalid @enderror" value="{{ $blog->tags }}">
                                @error('tags')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="">Current Image</label><br>
                                <img src="{{ $blog->cover_image }}" height="80">
                                <input type="hidden" name="old_image" value="{{ $blog->cover_image }}">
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


                            <div class="form-group">
                                <label for="">Update Status</label>
                                <input type="radio" name="status" value="pending" @if($blog->status == 'pending') checked @endif> Pending
                                <input type="radio" name="status" value="published" @if($blog->status == 'published') checked @endif> Published
                            </div>


                            <button type="submit" class="btn btn-info">Update Blog</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
