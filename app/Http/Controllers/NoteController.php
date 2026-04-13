<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // Show all notes
    public function index()
    {
        $notes = Note::latest()->get();
        return view('notes.index', compact('notes'));
    }

    // Show form to create a note
    public function create()
    {
        return view('notes.create');
    }

    // Save new note to database
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        Note::create([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('notes.index')->with('success', 'Note created!');
    }

    // Show 
    public function show(Note $note)
    {
        return view('notes.show', compact('note'));
    }

    // edit a note
    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    // Update
    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        $note->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('notes.index')->with('success', 'Note updated!');
    }

    // Delete
    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Note deleted!');
    }
}