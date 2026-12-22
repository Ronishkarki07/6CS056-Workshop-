@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage student records.</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('students.create') }}">Add Student</a>
    </div>

    <div class="mb-5">
        <label class="mb-2 block text-sm font-medium text-gray-700" for="student-search">Search students</label>
        <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="student-search" name="search" type="search" placeholder="Search by name, email, or phone" autocomplete="off">
    </div>
    <p class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" id="student-error" role="alert" hidden></p>
    <div class="md:overflow-x-auto md:rounded-xl md:border md:border-gray-200 md:bg-white [&_table]:block [&_table]:min-w-0 md:[&_table]:table md:[&_table]:min-w-[700px] [&_thead]:sr-only md:[&_thead]:not-sr-only [&_tbody]:block md:[&_tbody]:table-row-group [&_tr]:mb-4 [&_tr]:block [&_tr]:rounded-xl [&_tr]:border [&_tr]:border-gray-200 [&_tr]:bg-white [&_tr]:shadow-sm md:[&_tr]:mb-0 md:[&_tr]:table-row md:[&_tr]:border-0 md:[&_tr]:bg-transparent md:[&_tr]:shadow-none [&_td]:block [&_td]:whitespace-normal [&_td]:break-words md:[&_td]:table-cell md:[&_td]:whitespace-nowrap [&_td]:before:mb-1 [&_td]:before:block [&_td]:before:text-xs [&_td]:before:font-semibold [&_td]:before:text-gray-500 md:[&_td]:before:hidden [&_td:nth-child(1)]:before:content-['ID'] [&_td:nth-child(2)]:before:content-['Name'] [&_td:nth-child(3)]:before:content-['Email'] [&_td:nth-child(4)]:before:content-['Phone'] [&_td:nth-child(5)]:before:content-['Actions']">
        <table class="w-full min-w-[700px] text-sm">
            <thead>
                <tr>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">ID</th>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Name</th>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Email</th>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Phone</th>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body"></tbody>
        </table>
    </div>
    <p id="student-empty-state" class="mt-5 rounded-lg border border-dashed border-gray-300 py-8 text-center text-sm text-gray-500" hidden>No students found.</p>
    <div class="mt-5 flex items-center justify-between gap-3" aria-label="Student pagination">
        <button class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-previous" disabled>Previous</button>
        <span class="text-sm text-gray-500" id="student-page" aria-live="polite">Page 1</span>
        <button class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-next" disabled>Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;

        document.addEventListener('DOMContentLoaded', () => {
            const search = document.getElementById('student-search');
            const body = document.getElementById('student-table-body');
            const empty = document.getElementById('student-empty-state');
            const error = document.getElementById('student-error');
            const previous = document.getElementById('student-previous');
            const next = document.getElementById('student-next');
            const pageIndicator = document.getElementById('student-page');
            let debounceTimer;

            function updateStudentPagination() {
                pageIndicator.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
                previous.disabled = currentStudentPage <= 1;
                next.disabled = currentStudentPage >= lastStudentPage;
            }

            function renderStudents(data) {
                body.replaceChildren();
                data.students.forEach((student) => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50';
                    const addCell = (text) => {
                        const td = document.createElement('td');
                            td.className = 'border-b border-gray-100 px-4 py-3 whitespace-nowrap';
                        td.textContent = text ?? '';
                        row.append(td);
                        return td;
                    };
                    addCell(student.id);
                    const nameCell = addCell('');
                    const view = document.createElement('a');
                    view.href = student.show_url;
                    view.className = 'font-medium text-blue-600 hover:text-blue-700';
                    view.textContent = student.name;
                    nameCell.append(view);
                    addCell(student.email);
                    addCell(student.phone);
                    const actions = addCell('');
                    actions.className = 'border-b border-gray-100 px-4 py-3';
                    const actionWrap = document.createElement('div');
                    actionWrap.className = 'flex items-center gap-2 whitespace-nowrap';
                    const edit = document.createElement('a');
                    edit.href = student.edit_url;
                    edit.className = 'text-sm font-medium text-blue-600 hover:text-blue-700';
                    edit.textContent = student.edit_label;
                    actionWrap.append(edit);
                    const form = document.createElement('form');
                    form.action = student.delete_url;
                    form.method = 'POST';
                    form.onsubmit = () => confirm(student.delete_confirmation);
                    const token = document.createElement('input');
                    token.type = 'hidden';
                    token.name = '_token';
                    token.value = @json(csrf_token());
                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.append(token, method);
                    const button = document.createElement('button');
                    button.type = 'submit';
                    button.className = 'cursor-pointer rounded-md border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50';
                    button.textContent = student.delete_label;
                    form.append(button);
                    actionWrap.append(form);
                    actions.append(actionWrap);
                    body.append(row);
                });
                empty.hidden = data.students.length > 0;
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination();
            }

            async function loadStudents(page = 1) {
                studentController?.abort();
                const controller = new AbortController();
                studentController = controller;
                error.hidden = true;
                try {
                    const url = new URL(@json(route('students.data')), window.location.origin);
                    url.searchParams.set('search', search.value);
                    url.searchParams.set('page', page);
                    const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: controller.signal });
                    if (!response.ok) throw new Error('Unable to load students. Please try again.');
                    const data = await response.json();
                    if (controller.signal.aborted) return;
                    renderStudents(data);
                } catch (exception) {
                    if (exception.name === 'AbortError' || controller.signal.aborted) return;
                    error.textContent = exception instanceof TypeError
                        ? 'A network error occurred while loading students.'
                        : (exception.message || 'Unable to load students. Please try again.');
                    error.hidden = false;
                }
            }

            previous.addEventListener('click', () => {
                clearTimeout(debounceTimer);
                if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
            });
            next.addEventListener('click', () => {
                clearTimeout(debounceTimer);
                if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
            });
            search.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => loadStudents(1), 300);
            });
            loadStudents(1);
        });
    </script>
@endsection
