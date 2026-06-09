@extends('backend.layout.master')

@section('title', 'Add New Paper - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Paper</h3>
                        </div>
                        <a href="{{ route('library.paper') }}" style="float: right" class="btn btn-sm btn-danger">All Papers</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('paper.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="paperTitle">Paper Title</label>
                                <input type="text" name="paper_title" class="form-control @error('paper_title') is-invalid @enderror" value="{{ old('paper_title') }}">
                                @error('paper_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shortDescription">Short Description</label>
                                <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description') }}</textarea>
                                @error('short_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadCover">Upload Paper Cover</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadFile">Upload Paper File</label>
                                <input type="file" name="paper_document" class="form-control @error('paper_document') is-invalid @enderror">
                                @error('paper_document')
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
