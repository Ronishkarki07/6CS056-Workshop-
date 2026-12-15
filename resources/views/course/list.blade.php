@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <p class="muted">Manage course records.</p>

    <div class="actions page-actions">
        <a class="button-link" href="{{ route('courses.create') }}">Add Course</a>
    </div>

    @if ($courses->isEmpty())
        <div class="empty-state">
            <p>No courses found yet. Create your first course to get started.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Duration (weeks)</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td><a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></td>
                            <td>{{ $course->duration }}</td>
                            <td>{{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="actions">
                                @can('manage-course', $course)
                                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
