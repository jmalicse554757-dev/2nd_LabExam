@extends('layout')

@section('content')
    <h2>Create Note</h2>
    <form action="{{ route('notes.store') }}" method="POST">
        @csrf
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label>Content</label>
        <textarea name="content" rows="5">{{ old('content') }}</textarea>
        @error('content') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn btn-primary">Save Note</button>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection 