<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;

class PostController extends Controller
{
    public function index(){
        $posts = Post::with('user','comments.user')->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }
    public function store(Request $request){
        $request->validate([
            'body'=>'required|string',
            'attachment'=>'nullable|image|max:5120'
        ]);
        $path = null;
        if($request->hasFile('attachment')){
            $file = $request->file('attachment');
            $filename = Str::random(16).'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('post_attachments', $filename, 'public');
        }
        $post = Post::create([
            'user_id'=>auth()->id(),
            'body'=>$request->body,
            'attachment'=>$path,
        ]);
        $post->load('user','comments.user');
        return response()->json(['success'=>true,'post'=>$post]);
    }
}
