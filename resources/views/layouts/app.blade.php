<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Training Institute Manager')</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f3f4f6;
                margin: 0;
                padding: 2rem;
                color: #111827;
            }

            .container {
                max-width: 960px;
                margin: 0 auto;
                background: white;
                border-radius: 12px;
                padding: 2rem;
                box-shadow: 0 10px 30px rgba(17, 24, 39, 0.08);
            }

            nav {
                display: flex;
                gap: 1rem;
                margin-bottom: 1.5rem;
            }

            a {
                color: #2563eb;
                text-decoration: none;
            }

            a:hover {
                text-decoration: underline;
            }

            h1, h2, h3 {
                margin-top: 0;
            }

            .alert {
                background: #dcfce7;
                color: #166534;
                border: 1px solid #86efac;
                padding: 0.75rem 1rem;
                border-radius: 8px;
                margin-bottom: 1rem;
            }

            .error-list {
                background: #fef2f2;
                color: #b91c1c;
                border: 1px solid #fecaca;
                border-radius: 8px;
                padding: 0.75rem 1rem;
                margin-bottom: 1rem;
            }

            form {
                display: grid;
                gap: 1rem;
            }

            label {
                display: block;
                margin-bottom: 0.35rem;
                font-weight: 600;
            }

            input, button {
                padding: 0.75rem 0.9rem;
                border-radius: 8px;
                border: 1px solid #d1d5db;
                font-size: 1rem;
            }

            button {
                background: #2563eb;
                color: white;
                border: none;
                cursor: pointer;
            }

            .actions {
                display: flex;
                gap: 0.5rem;
                align-items: center;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 1rem;
            }

            th, td {
                padding: 0.75rem;
                border-bottom: 1px solid #e5e7eb;
                text-align: left;
            }

            .danger {
                background: #dc2626;
                color: white;
                border: none;
            }

            .muted {
                color: #6b7280;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <nav>
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('courses.index') }}">Courses</a>
                <a href="{{ route('contacts.index') }}">Contacts</a>
                <a href="{{ route('contacts.create') }}">Add Contact</a>
                <a href="{{ route('contact.form') }}">Legacy Form</a>
            </nav>

            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </body>
</html>
