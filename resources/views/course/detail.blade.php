@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <span class="eyebrow">Course overview</span>
    <h1>{{ $course->name }}</h1>

    <div class="detail-list">
        <p><strong>Description</strong><span>{{ $course->description ?: 'Not provided' }}</span></p>
        <p><strong>Duration</strong><span>{{ $course->duration }} weeks</span></p>
        <p><strong>Fee</strong><span>{{ number_format($course->fee, 2) }}</span></p>
        <p><strong>Difficulty</strong><span>{{ $course->difficulty }}</span></p>
        <p><strong>Status</strong><span>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></p>
    </div>

    <div class="actions">
        @can('manage-course', $course)
            <a class="button-link" href="{{ route('courses.edit', $course) }}">Edit Course</a>
        @endcan
        <a class="text-link" href="{{ route('courses.index') }}">Back to Courses</a>
    </div>
@endsection
