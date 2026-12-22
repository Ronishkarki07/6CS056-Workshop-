@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <span class="mb-3 inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase text-blue-700">Course overview</span>
        <h1 class="mb-5 text-2xl font-bold text-gray-900 sm:text-3xl">{{ $course->name }}</h1>

        <div class="grid grid-cols-1 gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:grid-cols-2">
            <p class="md:col-span-2"><strong class="mb-1 block text-sm text-gray-500">Description</strong><span class="font-medium text-gray-900">{{ $course->description ?: 'Not provided' }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Duration</strong><span class="font-semibold text-gray-900">{{ $course->duration }} weeks</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Fee</strong><span class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Difficulty</strong><span class="font-semibold text-gray-900">{{ $course->difficulty }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Status</strong><span class="font-semibold text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></p>
        </div>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            @can('manage-course', $course)
                <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('courses.edit', $course) }}">Edit Course</a>
            @endcan
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Back to Courses</a>
        </div>
    </div>
@endsection
