@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1>Create Course</h1>

    @if ($errors->any())
        <div class="error-list">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        <div>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="duration">Duration (weeks)</label>
            <input id="duration" type="number" name="duration" min="1" value="{{ old('duration') }}" required>
        </div>

        <div>
            <label for="fee">Fee</label>
            <input id="fee" type="number" name="fee" min="0" max="99999999.99" step="0.01" value="{{ old('fee') }}" required>
        </div>

        <div>
            <label for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty" required>
                <option value="">Select difficulty</option>
                @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                    <option value="{{ $difficulty }}" @selected(old('difficulty') === $difficulty)>{{ $difficulty }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                Active
            </label>
        </div>

        <button type="submit">Create Course</button>
    </form>
@endsection
