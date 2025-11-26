@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container mt-5" style="max-width: 400px;">
    <h3 class="text-center mb-4">Login</h3>

    <!-- Toast Container -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
        <div id="toastContainer"></div>
    </div>

    <form id="loginForm" method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" id="remember" class="form-check-input">
            <label class="form-check-label" for="remember">Remember Me</label>
        </div>
        <button class="btn btn-success w-100 mb-2" type="submit" id="loginBtn">Login</button>
        <br>
        <div class="row justify-content-center mb-3">
    <div class="col-md-5">
        <a href="{{ route('redirect.social', ['provider' => 'google']) }}" class="text-decoration-none">
            <button type="button" class="btn btn-danger w-100">
                <i class="bi bi-google me-2"></i>
            </button>
        </a>
    </div>
    <div class="col-md-5">
        <a href="{{ route('redirect.social', ['provider' => 'facebook']) }}" class="text-decoration-none">
            <button type="button" class="btn btn-primary w-100">
                <i class="bi bi-facebook me-2"></i>
               
            </button>
        </a>
    </div>
</div>
        <p class="mt-3 text-center">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
      
    </form>

</div>

@endsection
