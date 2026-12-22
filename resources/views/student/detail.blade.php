@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <span class="mb-3 inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase text-blue-700">Student profile</span>
        <h1 class="mb-5 text-2xl font-bold text-gray-900 sm:text-3xl">{{ $student->name }}</h1>

        <div class="grid grid-cols-1 gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:grid-cols-2">
            <p><strong class="mb-1 block text-sm text-gray-500">Email</strong><span class="font-semibold text-gray-900">{{ $student->email }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Phone</strong><span class="font-semibold text-gray-900">{{ $student->phone }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Address</strong><span class="font-semibold text-gray-900">{{ $student->address ?: 'Not provided' }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Date of Birth</strong><span class="font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Age:</strong><span class="font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</span></p>
        </div>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('students.edit', $student) }}">Edit Student</a>
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Back to Students</a>
        </div>
    </div>
@endsection
