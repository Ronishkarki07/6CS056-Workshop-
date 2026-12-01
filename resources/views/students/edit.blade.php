@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h1>Edit Student</h1>

    @if ($errors->any())
        <div class="error-list">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required>
        </div>

        <div>
            <label for="phone">Phone</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $student->phone) }}" required>
        </div>

        <div>
            <label for="address">Address</label>
            <textarea id="address" name="address">{{ old('address', $student->address) }}</textarea>
        </div>

        <div>
            <label for="date_of_birth">Date of Birth</label>
            <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}">
        </div>

        <button type="submit">Update Student</button>
    </form>
@endsection
