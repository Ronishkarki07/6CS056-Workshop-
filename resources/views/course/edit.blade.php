@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

        @include('partials.errors')

        <form class="grid gap-5" method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Name</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="name" type="text" name="name" value="{{ old('name', $course->name) }}" required>
                @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700" for="description">Description</label>
                <textarea class="block min-h-32 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="description" name="description">{{ old('description', $course->description) }}</textarea>
                @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="duration">Duration (weeks)</label>
                    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="duration" type="number" name="duration" min="1" value="{{ old('duration', $course->duration) }}" required>
                    @error('duration')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="fee">Fee</label>
                    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="fee" type="number" name="fee" min="0" max="99999999.99" step="0.01" value="{{ old('fee', $course->fee) }}" required>
                    @error('fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700" for="difficulty">Difficulty</label>
                <select class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="difficulty" name="difficulty" required>
                    @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                        <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? '') === $difficulty)>{{ $difficulty }}</option>
                    @endforeach
                </select>
                @error('difficulty')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                <input type="hidden" name="is_active" value="0">
                <input class="h-4 w-4 rounded border-gray-300 text-blue-600" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $course->is_active))>
                Active
            </label>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
                <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Cancel</a>
                <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" type="submit">Update Course</button>
            </div>
        </form>
    </div>
@endsection
