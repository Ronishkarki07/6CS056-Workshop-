@extends('layouts.app')

@section('title', 'Contact Details')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-5 text-2xl font-bold text-gray-900">{{ $contact->name }}</h1>

        <div class="grid gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p><strong class="mb-1 block text-sm text-gray-500">Email</strong><span class="font-semibold text-gray-900">{{ $contact->email }}</span></p>
            <p><strong class="mb-1 block text-sm text-gray-500">Created</strong><span class="font-semibold text-gray-900">{{ $contact->created_at->format('M d, Y') }}</span></p>
        </div>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('contacts.edit', $contact) }}">Edit</a>
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="{{ route('contacts.index') }}">Back to Contacts</a>
        </div>
    </div>
@endsection
