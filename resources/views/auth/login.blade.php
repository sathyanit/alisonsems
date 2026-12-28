@extends('layouts.app')

@section('title', 'Administrator login')

@section('content')
    <section class="auth-card">
        <p class="eyebrow">Your team, in one place</p>
        <h1>Administrator login</h1>
        <p class="auth-intro">Sign in to manage your employee directory and departments.</p>
        @if ($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email') <div class="errors">{{ $message }}</div> @enderror
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password') <div class="errors">{{ $message }}</div> @enderror
            <label style="display: flex; align-items: center; gap: 8px; margin-top: 15px; font-weight: 500"><input type="checkbox" name="remember" value="1"> Remember me</label>
            <button type="submit" style="width: 100%; margin-top: 22px">Sign in</button>
        </form>
    </section>
@endsection
