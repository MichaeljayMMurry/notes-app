<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        // ✅ Only show logged-in user's notes
        $notes = Note::where('user_id', auth()->id())->get();

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // ✅ Always attach user_id
        Note::create([
            'title'   => $request->title,
            'content' => $request->content,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('notes.index')
            ->with('success', 'Note created successfully!');
    }

    public function edit($id)
    {
        // ✅ Only owner can edit
        $note = Note::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $note = Note::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        $note->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('notes.index')
            ->with('success', 'Note updated successfully!');
    }

    public function destroy($id)
    {
        $note = Note::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Note deleted successfully!');
    }
}