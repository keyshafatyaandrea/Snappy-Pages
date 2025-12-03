<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\User;
use App\Models\Magazine;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['user', 'magazine'])->get();
        return view('comments.index', compact('comments'));
    }

    public function create()
    {
        $users = User::all();
        $magazines = Magazine::all();
        return view('comments.create', compact('users', 'magazines'));
    }

   public function store(Request $request, $id)
{
    $request->validate([
        'content' => 'required|string|max:1000',
    ]);

    Comment::create([
        'user_id' => auth()->id(),
        'magazine_id' => $id, 
        'content' => $request->input('content'),
        'tanggal_komentar' => now(),
    ]);

    return back()->with('success', 'Komentar berhasil ditambahkan!');
}

    public function edit(Comment $comment)
    {
        $users = User::all();
        $magazines = Magazine::all();
        return view('comments.edit', compact('comment', 'users', 'magazines'));
    }

    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'magazine_id' => 'required|exists:magazines,id',
            'content' => 'required|string|max:1000',
        ]);

        $comment->update($request->all());

        return redirect()->route('comments.index')->with('success', 'Comment updated successfully.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->route('comments.index')->with('success', 'Comment deleted successfully.');
    }

    public function restore($id)
    {
        $comment = Comment::withTrashed()->findOrFail($id);
        $comment->restore();

        return redirect()->route('comments.index')->with('success', 'Comment restored successfully.');
    }
}
