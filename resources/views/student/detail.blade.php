@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>{{ $student->name }}</h1>

    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address ?: 'Not provided' }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</p>
    <p><strong>Age:</strong> {{ $student->age ?? 'Not available' }}</p>

    <div class="actions">
        <a href="{{ route('students.edit', $student) }}">Edit</a>
        <a href="{{ route('students.index') }}">Back to Students</a>
    </div>
@endsection
