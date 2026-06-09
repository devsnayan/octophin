@extends('backend.layout.master')

@section('title', 'Certificate Template - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Exam</h3>
                        </div>
                        <a href="{{ route('exams') }}" style="float: right" class="btn btn-sm btn-danger">All Exams</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('store.certificate-data') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            

                            <div class="form-group">
                                <label for="course">Certificate Title</label>
                                <input type="text" name="certification_title" value="{{ $cert->certification_title }}" class="form-control @error('certification_title') is-invalid @enderror">
                                @error('certification_title')
                                <span class="invalid-feedback" role="alert">
                                    <strong style="color: red">{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="examTitle">Certificate Description</label>
                                <textarea name="certification_description" class="form-control @error('certification_description') is-invalid @enderror">
                                {{ $cert->certification_description }}</textarea>
                                @error('certification_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->certification_title_left_icon ?? $cert->certification_title_left_icon }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Certificate Title Left Icon</label>
                                <input type="file" name="certification_title_left_icon" class="form-control @error('certification_title_left_icon') is-invalid @enderror">
                                @error('certification_title_left_icon')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->certification_title_right_icon ?? $cert->certification_title_right_icon }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Certificate Title Right Icon</label>
                                <input type="file" name="certification_title_right_icon" class="form-control @error('certification_title_right_icon') is-invalid @enderror">
                                @error('certification_title_right_icon')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->student_name_left_icon ?? $cert->student_name_left_icon }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Student Name Left Icon</label>
                                <input type="file" name="student_name_left_icon" class="form-control @error('student_name_left_icon') is-invalid @enderror">
                                @error('student_name_left_icon')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->student_name_right_icon ?? $cert->student_name_right_icon }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Student Name Right Icon</label>
                                <input type="file" name="student_name_right_icon" class="form-control @error('student_name_right_icon') is-invalid @enderror">
                                @error('student_name_right_icon')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->description_left_icon ?? $cert->description_left_icon }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Description Left Icon</label>
                                <input type="file" name="description_left_icon" class="form-control @error('description_left_icon') is-invalid @enderror">
                                @error('description_left_icon')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->description_right_icon ?? $cert->description_right_icon }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Description Right Icon</label>
                                <input type="file" name="description_right_icon" class="form-control @error('description_right_icon') is-invalid @enderror">
                                @error('description_right_icon')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->signature_one_img ?? $cert->signature_one_img }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Signature Image One</label>
                                <input type="file" name="signature_one_img" class="form-control @error('signature_one_img') is-invalid @enderror">
                                @error('signature_one_img')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->signature_two_img ?? $cert->signature_two_img }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Signature Image Two</label>
                                <input type="file" name="signature_two_img" class="form-control @error('signature_two_img') is-invalid @enderror">
                                @error('signature_two_img')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <img src="{{ $cert->brand_logo_one ?? $cert->brand_logo_one }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Brand Logo One</label>
                                <input type="file" name="brand_logo_one" class="form-control @error('brand_logo_one') is-invalid @enderror">
                                @error('brand_logo_one')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <img src="{{ $cert->brand_logo_two ?? $cert->brand_logo_two }}" height="80px" width="100px" alt="">
                                <br>
                                <label for="examTitle">Brand Logo Two</label>
                                <input type="file" name="brand_logo_two" class="form-control @error('brand_logo_two') is-invalid @enderror">
                                @error('brand_logo_two')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Update Certificate Template</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
