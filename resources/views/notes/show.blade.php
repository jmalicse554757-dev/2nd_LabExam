@extends('layout')

@section('content')
    <h2>{{ $note->title }}</h2>
    <p>{{ $note->content }}</p>
    <small>Created: {{ $note->created_at->format('M d, Y h:i A') }}</small>
    <br><br>
    <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('notes.index') }}" class="btn btn-secondary">Back</a>
@endsection