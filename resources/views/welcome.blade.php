@extends('layouts.app')

@section('title', 'Training Institute Manager')

@section('content')
    <section class="welcome-hero">
        <span class="eyebrow">Training Institute Portal</span>
        <h1>Learning starts with the right course.</h1>
        <p>Manage your courses and keep your institute's student information organized in one simple workspace.</p>

        <div class="actions">
            @auth
                <a class="button-link" href="{{ route('courses.index') }}">Explore courses</a>
                @can('manage-students')
                    <a class="text-link" href="{{ route('students.index') }}">Manage students</a>
                @endcan
            @endauth

            @guest
                <a class="button-link" href="{{ route('register') }}">Create your account</a>
                <a class="text-link" href="{{ route('login') }}">Sign in</a>
            @endguest
        </div>
    </section>
@endsection
