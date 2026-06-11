<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = session('notes', []);
        return view('notes.index', [
            'notes' => $notes
        ]);
    }

    public function store(Request $request)
    {
        $notes = session('notes', []);

        $notes[] = [
            'id' => count($notes) + 1,
            'title' => $request->title,
            'content' => $request->content,
            // 'document' => $path,
            'summary' => null,
            'quizzes' => [],
        ];

        session([
            'notes' => $notes
        ]);

        return redirect('/notes');
    }
}
