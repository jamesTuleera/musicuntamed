@extends('layouts.auth')

@section('content')



<div class="mx-auto" style="max-width:380px;width:100%;padding:24px">
    <h2 class="fw-bold mb-2" style="color:var(--purple-900)">Login Your Artist Account</h2>
    <p class="text-muted mb-4" style="font-size:.9rem">Login to get access to distribution, promotion,
        and AI-powered tools built for artists.</p>



    @foreach ($errors->all() as $error)
    <p class="alert alert-danger py-1">
        {{ $error }}
    </p>
    @endforeach
    <form data-mu-form action="{{ route('register') }}" method="POST">
        @csrf
        <label class="mu-form-label">Email Address</label>
        <input type="email" name="email" class="form-control mb-3" placeholder="jane@email.com" required>
        @error('email')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
        <label class="mu-form-label">Password</label>
        <input type="password" name="password" class="form-control mb-1" placeholder="••••••••" required>
        @error('password')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror





        <div class="text-end mb-3" style="display: flex; justify-content: space-between;">
            <div>
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember')
                    ? 'checked' : '' }}>

                <label class="form-check-label" for="remember" style="font-size:.82rem">
                    {{ __('Remember Me') }}
                </label>
            </div>
            @if (Route::has('password.request'))
            <a class="mu-link-orange" style="font-size:.82rem" href="{{ route('password.request') }}">
                {{ __('Forgot Your Password?') }}
            </a>
            @endif
        </div>


        <button type="submit" class="btn btn-mu-primary w-100 py-2">Login</button>
        <p class="text-center text-muted mt-3" style="font-size:.87rem">Don't have an account? <a href="{{ route('register') }}"
                class="mu-link-orange">Sign Up</a></p>
    </form>
</div>






@endsection