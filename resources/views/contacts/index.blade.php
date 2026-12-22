@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Contacts</h1>
            <p class="mt-1 text-sm text-gray-500">This page shows all saved contacts.</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('contacts.create') }}">Add Contact</a>
    </div>

    @if ($contacts->isEmpty())
        <p class="rounded-lg border border-dashed border-gray-300 py-8 text-center text-sm text-gray-500">No contacts found.</p>
    @else
        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="w-full min-w-[600px] text-sm">
            <thead>
                <tr>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Name</th>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Email</th>
                    <th class="border-b border-gray-200 bg-gray-50 px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                    <tr class="hover:bg-gray-50">
                        <td class="border-b border-gray-100 px-4 py-3"><a class="font-medium text-blue-600 hover:text-blue-700" href="{{ route('contacts.show', $contact) }}">{{ $contact->name }}</a></td>
                        <td class="border-b border-gray-100 px-4 py-3">{{ $contact->email }}</td>
                        <td class="border-b border-gray-100 px-4 py-3">
                            <div class="flex items-center gap-2">
                            <a class="text-sm font-medium text-blue-600 hover:text-blue-700" href="{{ route('contacts.edit', $contact) }}">Edit</a>
                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete this contact?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer rounded-md border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
@endsection
