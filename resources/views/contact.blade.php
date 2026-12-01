<!DOCTYPE html>
<html>
    <head>
        <title>Contact Form</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 2rem; }
            form { max-width: 420px; display: grid; gap: 1rem; }
            input, button { padding: 0.75rem; font-size: 1rem; }
            .error-list { color: #b91c1c; }
        </style>
    </head>
    <body>
        <h1>Contact Form</h1>

        <form method="POST" action="{{ route('contact.store') }}">
            @if ($errors->any())
                <div class="error-list">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @csrf

            <div>
                <label>Name:</label>
                <input type="text" name="name" value="{{ old('name') }}">
            </div>

            <div>
                <label>Email:</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <button type="submit">Submit</button>
        </form>
    </body>
</html>
