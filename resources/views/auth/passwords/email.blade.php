@extends('frontend.layout.master')
@section('title','Reset Password')

@section('content')

<style>
    form .form-group label{
        color: #fff;
        font-weight: 600;
    }
</style>
@includeIf('frontend.layout.navigation')
<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>{{ __('Reset Password') }}</h2>
</nav>


<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-12">

            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="form-group">
                    <label for="email">{{ __('E-Mail Address') }}</label>

                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn btn-custom">
                        {{ __('Send Password Reset Link') }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection



