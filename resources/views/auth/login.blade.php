@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Login</h1>

        @include('partials.errors')

        <form class="grid gap-5" method="POST" action="{{ route('login.store') }}">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700" for="email">Email</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700" for="password">Password</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="password" name="password" type="password" required autocomplete="current-password">
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" type="submit">Login</button>
            <p class="text-center text-sm text-gray-600">Need an account? <a class="font-medium text-blue-600 hover:text-blue-700" href="{{ route('register') }}">Register</a></p>
        </form>
    </div>
@endsection
