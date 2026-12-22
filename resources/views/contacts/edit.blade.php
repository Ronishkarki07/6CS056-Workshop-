@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
    <div class="mx-auto w-full max-w-lg rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Contact</h1>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="grid gap-5" method="POST" action="{{ route('contacts.update', $contact) }}">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Name</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="name" type="text" name="name" value="{{ old('name', $contact->name) }}">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700" for="email">Email</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="email" type="email" name="email" value="{{ old('email', $contact->email) }}">
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row">
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('contacts.index') }}">Cancel</a>
            <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" type="submit">Update Contact</button>
        </div>
    </form>
    </div>
@endsection
