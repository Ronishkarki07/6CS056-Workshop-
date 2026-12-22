<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Training Institute Manager')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-50 text-gray-900">
        <div class="flex min-h-screen flex-col">
            <x-navbar />

            <main class="mx-auto flex w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 md:py-8 lg:px-8">
                <div class="w-full">
                    <x-alert />
                    @yield('content')
                </div>
            </main>

            <x-footer />
        </div>
    </body>
</html>
