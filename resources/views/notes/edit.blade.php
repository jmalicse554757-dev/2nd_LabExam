@extends('layout')

@section('content')
    <h2>Edit Note</h2>
    <form action="{{ route('notes.update', $note->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $note->title) }}">
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label>Content</label>
        <textarea name="content" rows="5">{{ old('content', $note->content) }}</textarea>
        @error('content') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn btn-primary">Update Note</button>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection