@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage course records.</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Add Course</a>
    </div>

    <div class="mb-5">
        <label class="mb-2 block text-sm font-medium text-gray-700" for="course-search">Search courses</label>
        <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="course-search" name="search" type="search" placeholder="Search by course name" autocomplete="off">
    </div>
    <p class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" id="course-search-error" role="alert" hidden></p>

    <div class="md:overflow-x-auto md:rounded-xl md:border md:border-gray-200 md:bg-white [&_table]:block [&_table]:min-w-0 md:[&_table]:table md:[&_table]:min-w-[700px] [&_thead]:sr-only md:[&_thead]:not-sr-only [&_tbody]:block md:[&_tbody]:table-row-group [&_tr]:mb-4 [&_tr]:block [&_tr]:rounded-xl [&_tr]:border [&_tr]:border-gray-200 [&_tr]:bg-white [&_tr]:shadow-sm md:[&_tr]:mb-0 md:[&_tr]:table-row md:[&_tr]:border-0 md:[&_tr]:bg-transparent md:[&_tr]:shadow-none [&_td]:block [&_td]:whitespace-normal [&_td]:break-words md:[&_td]:table-cell md:[&_td]:whitespace-nowrap [&_td]:before:mb-1 [&_td]:before:block [&_td]:before:text-xs [&_td]:before:font-semibold [&_td]:before:text-gray-500 md:[&_td]:before:hidden [&_td:nth-child(1)]:before:content-['Name'] [&_td:nth-child(2)]:before:content-['Duration_(weeks)'] [&_td:nth-child(3)]:before:content-['Fee'] [&_td:nth-child(4)]:before:content-['Difficulty'] [&_td:nth-child(5)]:before:content-['Active'] [&_td:nth-child(6)]:before:content-['Actions']">
            <table class="w-full min-w-[700px] text-sm">
                <thead>
                    <tr>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Name</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Duration (weeks)</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Fee</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Difficulty</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Active</th>
                        <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-table-body">
                    @foreach ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="border-b border-gray-100 px-4 py-3"><a class="font-medium text-blue-600 hover:text-blue-700" href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></td>
                            <td class="border-b border-gray-100 px-4 py-3 whitespace-nowrap">{{ $course->duration }}</td>
                            <td class="border-b border-gray-100 px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="border-b border-gray-100 px-4 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="border-b border-gray-100 px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="border-b border-gray-100 px-4 py-3">
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                @can('manage-course', $course)
                                    <a class="text-sm font-medium text-blue-600 hover:text-blue-700" href="{{ route('courses.edit', $course) }}">Edit</a>
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Delete this course?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cursor-pointer rounded-md border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                                    </form>
                                @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
    <p id="course-empty-state" class="mt-5 rounded-lg border border-dashed border-gray-300 py-8 text-center text-sm text-gray-500" @if ($courses->isNotEmpty()) hidden @endif>No courses found.</p>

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
                td.className = 'border-b border-gray-100 px-4 py-3 whitespace-nowrap';
                td.textContent = text ?? '';
                return td;
            };

            function renderCourses(courses) {
                body.replaceChildren();
                courses.forEach((course) => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50';
                    const name = cell('');
                    const nameLink = document.createElement('a');
                    nameLink.href = course.show_url;
                    nameLink.className = 'font-medium text-blue-600 hover:text-blue-700';
                    nameLink.textContent = course.name;
                    name.append(nameLink);
                    row.append(name, cell(course.duration), cell(course.fee), cell(course.difficulty), cell(course.is_active ? 'Yes' : 'No'));

                    const actions = document.createElement('td');
                    actions.className = 'border-b border-gray-100 px-4 py-3';
                    const actionWrap = document.createElement('div');
                    actionWrap.className = 'flex items-center gap-2 whitespace-nowrap';
                    if (course.edit_url) {
                        const edit = document.createElement('a');
                        edit.href = course.edit_url;
                        edit.className = 'text-sm font-medium text-blue-600 hover:text-blue-700';
                        edit.textContent = course.edit_label;
                        actionWrap.append(edit);
                    }
                    if (course.delete_url) {
                        const form = document.createElement('form');
                        form.action = course.delete_url;
                        form.method = 'POST';
                        form.onsubmit = () => confirm(course.delete_confirmation);
                        const token = document.createElement('input');
                        token.type = 'hidden';
                        token.name = '_token';
                        token.value = '{{ csrf_token() }}';
                        const method = document.createElement('input');
                        method.type = 'hidden';
                        method.name = '_method';
                        method.value = 'DELETE';
                        form.append(token, method);
                        const button = document.createElement('button');
                        button.type = 'submit';
                        button.className = 'cursor-pointer rounded-md border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50';
                        button.textContent = course.delete_label;
                        form.append(button);
                        actionWrap.append(form);
                    }
                    actions.append(actionWrap);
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
                    const url = new URL("{{ route('courses.search') }}", window.location.origin);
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
