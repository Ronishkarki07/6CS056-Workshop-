@extends('layouts.app')

@section('title', 'Contact Details')

@section('content')
    <h1>{{ $contact->name }}</h1>

    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Created:</strong> {{ $contact->created_at->format('M d, Y') }}</p>

    <div class="actions">
        <a href="{{ route('contacts.edit', $contact) }}">Edit</a>
        <a href="{{ route('contacts.index') }}">Back to Contacts</a>
    </div>
@endsection
