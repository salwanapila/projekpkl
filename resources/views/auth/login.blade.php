@extends('layouts.guest')

@section('title', 'Login Admin')

@section('content')
<div class="login-card">
    <div class="login-header">
        <img src="{{ asset('images/logo-pdam.png') }}" alt="PDAM Tirta Pakuan" class="navbar-logo d-block mx-auto mb-2">
        <h1 class="h5 mb-0">PDAM Tirta Pakuan</h1>
        <p class="small opacity-90 mb-0 mt-1">Login Admin</p>
    </div>
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                @foreach ($errors->all() as $err)
                    {{ $err }}
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukkan username">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password" placeholder="Masukkan password">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-pdam w-100">Masuk</button>
        </form>
    </div>
</div>
@endsection
