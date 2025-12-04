@extends('layouts.app')

@section('title', 'Login')

@push('styles')
<style>
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }

    .container {
        max-width: 450px;
        margin: 0 auto;
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h1 {
        color: #667eea;
        font-size: 2.2em;
        margin-bottom: 10px;
    }

    .login-header p {
        color: #666;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-group input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
    }

    .remember-me input[type="checkbox"] {
        width: auto;
        cursor: pointer;
    }

    .btn-login {
        width: 100%;
        padding: 14px;
        font-size: 16px;
        font-weight: 600;
    }

    .login-info {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        font-size: 14px;
    }

    .login-info strong {
        color: #667eea;
    }
</style>
@endpush

@section('content')
<div class="login-header">
    <h1>🔐 Login</h1>
    <p>Masuk ke akun Anda untuk melanjutkan</p>
</div>

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@gmail.com" required autofocus>
        @error('email')
            <span style="color: #dc3545; font-size: 13px; margin-top: 5px; display: block;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        @error('password')
            <span style="color: #dc3545; font-size: 13px; margin-top: 5px; display: block;">{{ $message }}</span>
        @enderror
    </div>

    <div class="remember-me">
        <input type="checkbox" id="remember" name="remember">
        <label for="remember" style="margin: 0; font-weight: normal; cursor: pointer;">Ingat saya</label>
    </div>

    <button type="submit" class="btn btn-primary btn-login">Login</button>
</form>

@endsection