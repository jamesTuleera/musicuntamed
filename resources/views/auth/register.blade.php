@extends('layouts.auth')

@section('content')



<div class="mx-auto" style="max-width:480px;width:100%;padding:24px">
    <h2 class="fw-bold mb-2" style="color:var(--purple-900)">Create Your Artist Account</h2>
    <p class="text-muted mb-4" style="font-size:.9rem">Get access to distribution, promotion, and AI-powered tools built for artists.</p>



    @foreach ($errors->all() as $error)
    <p class="alert alert-danger py-1">
        {{ $error }}
    </p>
    @endforeach
    <form data-mu-form action="{{ route('register') }}" method="POST">
        @csrf
        <label class="mu-form-label">Full Name </label>
        <input type="text" name="name" class="form-control mb-3" placeholder="jane Doe" required>
        @error('name')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $name }}</strong>
        </span>
        @enderror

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



           
        <label class="mu-form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control mb-1" placeholder="••••••••" required>
        @error('password')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror


        <div class="from-group">
              <p class="text-center text-muted mt-3" style="font-size:.87rem"> <input type="checkbox" name="tc" id=""> I agree to the Terms & Conditions and Privacy Policy</p> </input>
        </div>





        
        
        <button type="submit" class="btn btn-mu-primary w-100 py-2">Create Account</button>
        <p class="text-center text-muted mt-3" style="font-size:.77rem">Already have an account? <a href="{{ route('login') }}"
                class="mu-link-orange">Sign in</a></p>
    </form>
</div>






@endsection