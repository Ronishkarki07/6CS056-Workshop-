@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>
    <p class="muted">Manage student records.</p>

    <div class="actions page-actions">
        <a class="button-link" href="{{ route('students.create') }}">Add Student</a>
    </div>

    <label for="student-search">Search students</label>
    <input id="student-search" type="search" placeholder="Search by name, email, or phone" autocomplete="off">
    <p id="student-error" class="error-list" role="alert" hidden></p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
            </thead>
            <tbody id="student-table-body"></tbody>
        </table>
    </div>
    <p id="student-empty-state" class="muted" hidden>No students found.</p>
    <div class="actions page-actions" aria-label="Student pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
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
                    const addCell = (text) => {
                        const td = document.createElement('td');
                        td.textContent = text ?? '';
                        row.append(td);
                        return td;
                    };
                    addCell(student.id);
                    const nameCell = addCell('');
                    const view = document.createElement('a');
                    view.href = student.show_url;
                    view.textContent = student.name;
                    nameCell.append(view);
                    addCell(student.email);
                    addCell(student.phone);
                    const actions = addCell('');
                    actions.className = 'actions';
                    const edit = document.createElement('a');
                    edit.href = student.edit_url;
                    edit.textContent = 'Edit';
                    actions.append(edit);
                    const form = document.createElement('form');
                    form.action = student.delete_url;
                    form.method = 'POST';
                    form.onsubmit = () => confirm('Delete this student?');
                    form.innerHTML = `<input type="hidden" name="_token" value="${@json(csrf_token())}"><input type="hidden" name="_method" value="DELETE">`;
                    const button = document.createElement('button');
                    button.type = 'submit';
                    button.className = 'danger';
                    button.textContent = 'Delete';
                    form.append(button);
                    actions.append(form);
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
                    const url = new URL(@json(route('students.data', [], false)), window.location.origin);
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
