@extends('layouts.app')

@section('title', 'Training Institute Manager')

@section('content')
    <section class="rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 to-emerald-50 p-6 sm:p-10 lg:p-14">
        <span class="mb-4 inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold uppercase text-blue-700">Training Institute Portal</span>
        <h1 class="max-w-3xl text-3xl font-bold text-gray-900 sm:text-4xl lg:text-5xl">Learning starts with the right course.</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-gray-600 sm:text-lg">Manage your courses and keep your institute's student information organized in one simple workspace.</p>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            @auth
                <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('courses.index') }}">Explore courses</a>
                @can('manage-students')
                    <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Manage students</a>
                @endcan
            @endauth

            @guest
                <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('register') }}">Create your account</a>
                <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('login') }}">Sign in</a>
            @endguest
        </div>
    </section>
@endsection
