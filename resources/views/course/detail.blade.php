@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1>{{ $course->name }}</h1>

    <p><strong>Description:</strong> {{ $course->description ?: 'Not provided' }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    <div class="actions">
        <a href="{{ route('courses.edit', $course) }}">Edit</a>
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </div>
@endsection
