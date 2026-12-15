@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>

        <button type="submit">Login</button>
    </form>
@endsection
