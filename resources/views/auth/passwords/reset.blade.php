@extends('frontend.layout.master')
@section('title','Reset Password')

@section('content')

<style>
    form .form-group label{
        color: #fff;
        font-weight: 600;
    }

    form .forgot{
        color: #f5f5f5;
        font-weight: 400;
    }

    form .forgot:hover{
        color: #F26522;
        text-decoration: none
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

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label for="email">{{ __('E-Mail Address') }}</label>

                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">{{ __('Password') }}</label>

                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">{{ __('Confirm Password') }}</label>

                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                </div>



                <div class="form-group text-center">
                    <button type="submit" class="btn btn-custom">
                        {{ __('Reset Password') }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection