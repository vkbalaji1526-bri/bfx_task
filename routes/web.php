<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

Route::middleware(['auth', 'verified'])->group(function () {   
    // Dashboard
    Route::get('/', [PostController::class, 'index'])->name('home');
    Route::get('/dashboard', function () {
        $users = \App\Models\User::count();
        $posts = \App\Models\Post::count();
        $comments = \App\Models\Comment::count();
        return view('dashboard', compact('users', 'posts', 'comments'));
    })->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Posts
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
});
require __DIR__ . '/auth.php';
