@extends('layout')

@section('content')

    <a href="{{ route('notes.create') }}" class="btn btn-primary">+ Add New Note</a>
    <br><br>

    @if($notes->isEmpty())
        <p>No notes yet. Create one!</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($notes as $note)
                <tr>
                    <td>{{ $note->id }}</td>
                    <td>
                        <a href="{{ route('notes.show', $note->id) }}">{{ $note->title }}</a>
                    </td>
                    <td>{{ $note->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning">Edit</a>

                        <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Delete this note?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

@endsection