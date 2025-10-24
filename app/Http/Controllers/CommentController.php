<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;

class CommentController extends Controller
{   
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'body'=>'required|string'
        ]);
        $comment = $post->comments()->create([
            'user_id'=>auth()->id(),
            'body'=>$request->body,
        ]);
        $comment->load('user');
        return response()->json(['success'=>true,'comment'=>$comment]);
    }
}
