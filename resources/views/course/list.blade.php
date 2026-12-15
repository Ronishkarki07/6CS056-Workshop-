@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <p class="muted">Manage course records.</p>

    <div class="actions page-actions">
        <a class="button-link" href="{{ route('courses.create') }}">Add Course</a>
    </div>

    <label for="course-search">Search courses</label>
    <input id="course-search" type="search" placeholder="Search by course name" autocomplete="off">
    <p id="course-search-error" class="error-list" role="alert" hidden></p>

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
                <tbody id="course-table-body">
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
    <p id="course-empty-state" class="muted" @if ($courses->isNotEmpty()) hidden @endif>No courses found.</p>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('course-search');
            const body = document.getElementById('course-table-body');
            const empty = document.getElementById('course-empty-state');
            const error = document.getElementById('course-search-error');
            let debounceTimer;
            let courseController = null;

            const cell = (text) => {
                const td = document.createElement('td');
                td.textContent = text ?? '';
                return td;
            };

            function renderCourses(courses) {
                body.replaceChildren();
                courses.forEach((course) => {
                    const row = document.createElement('tr');
                    const name = cell('');
                    const nameLink = document.createElement('a');
                    nameLink.href = course.show_url;
                    nameLink.textContent = course.name;
                    name.append(nameLink);
                    row.append(name, cell(course.duration), cell(course.fee), cell(course.difficulty), cell(course.is_active ? 'Yes' : 'No'));

                    const actions = document.createElement('td');
                    actions.className = 'actions';
                    if (course.edit_url) {
                        const edit = document.createElement('a');
                        edit.href = course.edit_url;
                        edit.textContent = 'E' + 'dit';
                        actions.append(edit);
                    }
                    if (course.delete_url) {
                        const form = document.createElement('form');
                        form.action = course.delete_url;
                        form.method = 'POST';
                        form.onsubmit = () => confirm('Del' + 'ete this course?');
                        form.innerHTML = `<input type="hidden" name="_token" value="${@json(csrf_token())}"><input type="hidden" name="_method" value="DELETE">`;
                        const button = document.createElement('button');
                        button.type = 'submit';
                        button.className = 'danger';
                        button.textContent = 'Del' + 'ete';
                        form.append(button);
                        actions.append(form);
                    }
                    row.append(actions);
                    body.append(row);
                });
                empty.hidden = courses.length > 0;
            }

            async function searchCourses() {
                courseController?.abort();
                const controller = new AbortController();
                courseController = controller;
                error.hidden = true;
                try {
                    const url = new URL(@json(route('courses.search', [], false)), window.location.origin);
                    url.searchParams.set('search', input.value);
                    const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: controller.signal });
                    if (!response.ok) throw new Error('Unable to search courses. Please try again.');
                    const data = await response.json();
                    if (controller.signal.aborted) return;
                    renderCourses(data.courses);
                } catch (exception) {
                    if (exception.name === 'AbortError' || controller.signal.aborted) return;
                    error.textContent = exception instanceof TypeError
                        ? 'A network error occurred while searching courses.'
                        : (exception.message || 'Unable to search courses. Please try again.');
                    error.hidden = false;
                }
            }

            input.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(searchCourses, 300);
            });
        });
    </script>
@endsection
