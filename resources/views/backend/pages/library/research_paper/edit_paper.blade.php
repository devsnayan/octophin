@extends('backend.layout.master')

@section('title', 'Edit Magazine - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->paper_title }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('library/paper/update/'.$edit->paper_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="paperTitle">Paper Title</label>
                                <input type="text" name="paper_title" class="form-control @error('paper_title') is-invalid @enderror" value="{{ $edit->paper_title }}">
                                @error('paper_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shortDescription">Short Description</label>
                                <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror">{{ $edit->short_description }}</textarea>
                                @error('short_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="currentCoverImage">Current Paper Cover</label><br>
                                <input type="hidden" name="oldCover" value="{{ $edit->cover_image }}">
                                <img src="{{ $edit->cover_image }}" alt=""><br>
                                <label for="uploadCover">Upload New Paper Cover</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadFile">Upload Paper File</label>
                                <input type="hidden" name="oldDocument" value="{{ $edit->paper_document }}">
                                <input type="file" name="paper_document" class="form-control @error('paper_document') is-invalid @enderror">
                                @error('paper_document')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Update Magazine</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
