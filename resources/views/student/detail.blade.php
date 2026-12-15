@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <span class="eyebrow">Student profile</span>
    <h1>{{ $student->name }}</h1>

    <div class="detail-list">
        <p><strong>Email</strong><span>{{ $student->email }}</span></p>
        <p><strong>Phone</strong><span>{{ $student->phone }}</span></p>
        <p><strong>Address</strong><span>{{ $student->address ?: 'Not provided' }}</span></p>
        <p><strong>Date of Birth</strong><span>{{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</span></p>
        <p><strong>Age:</strong><span>{{ $student->age ?? 'Not available' }}</span></p>
    </div>

    <div class="actions">
        <a class="button-link" href="{{ route('students.edit', $student) }}">Edit Student</a>
        <a class="text-link" href="{{ route('students.index') }}">Back to Students</a>
    </div>
@endsection
