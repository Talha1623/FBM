@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="login-logo-container">
            <img src="{{ asset('images/WhatsApp Image 2026-01-05 at 2.18.52 PM.jpeg') }}" alt="FBM Logo" class="login-logo">
        </div>
        <p>Sign in to your account</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}" 
                placeholder="Enter your email"
                required 
                autofocus
            >
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Enter your password"
                required
            >
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me</label>
            </div>
        </div>

        <button type="submit" class="btn">Sign In</button>
    </form>

    <div class="link-text">
        Don't have an account? <a href="{{ route('register') }}">Sign up here</a>
    </div>
</div>
@endsection

