@extends('layouts.auth')

@section('content')


    <div class="mx-auto" style="max-width:380px;width:100%;padding:24px">
        <h2 class="fw-bold mb-2" style="color:var(--purple-900)">Forgot Password</h2>
        <p class="text-muted mb-4" style="font-size:.9rem">Forgot your password? don’t worry just reset your password to get access to your profile.</p>



        @foreach ($errors->all() as $error)
            <p class="alert alert-danger py-1">
                {{ $error }}
            </p>
        @endforeach
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="row mb-3">
                <label for="email" class="col-md-12">{{ __('Email Address') }}</label>

                <div class="col-md-12">
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                        value="{{ old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            
                    <button type="submit" class="btn btn-mu-primary w-100 py-2">Send Password Reset Link</button>
                    {{-- <button type="submit" class="btn btn-primary">
                        {{ __('Send Password Reset Link') }}
                    </button> --}}
                
        </form>
    </div>








@endsection