@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <h1>Contacts</h1>
    <p class="muted">This page shows all saved contacts.</p>

    <div class="actions">
        <a href="{{ route('contacts.create') }}">Add Contact</a>
    </div>

    @if ($contacts->isEmpty())
        <p>No contacts found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                    <tr>
                        <td><a href="{{ route('contacts.show', $contact) }}">{{ $contact->name }}</a></td>
                        <td>{{ $contact->email }}</td>
                        <td class="actions">
                            <a href="{{ route('contacts.edit', $contact) }}">Edit</a>
                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete this contact?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
