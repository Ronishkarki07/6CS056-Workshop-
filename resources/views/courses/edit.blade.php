@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    @if ($errors->any())
        <div class="error-list">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $course->name) }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <div>
            <label for="duration">Duration (weeks)</label>
            <input id="duration" type="number" name="duration" min="1" value="{{ old('duration', $course->duration) }}" required>
        </div>

        <div>
            <label for="fee">Fee</label>
            <input id="fee" type="number" name="fee" min="0" max="99999999.99" step="0.01" value="{{ old('fee', $course->fee) }}" required>
        </div>

        <div>
            <label for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty" required>
                @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                    <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty) === $difficulty)>{{ $difficulty }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))>
                Active
            </label>
        </div>

        <button type="submit">Update Course</button>
    </form>
@endsection
