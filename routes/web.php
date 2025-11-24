<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\pollController;
use App\Http\Controllers\blogController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\commentController;
use App\Http\Controllers\adminController;
/*
Route::get('/', function () {
    return view('home');
});
*/

// Route ที่ guest เข้าถึงได้
Route::get('/', [blogController::class, 'home']);
Route::get('/blog/{blog_id}', [blogController::class, 'blog'])->name('blog');
Route::get('/blog/{id}', [BlogController::class, 'show']);
Route::get('/category', [categoryController::class, 'showCategory'])->name('category');
Route::get('/category/{category_id}/blogs', [categoryController::class, 'showBlog'])->name('blog_category');
Route::get('/blog/{blog_id}', [blogController::class, 'blog'])->name('blog');
Route::POST('/search', [blogController::class, 'search'])->name('search');
Route::get('/myblogs', [blogController::class, 'myblog'])->name('myblogs');
Route::get('/category', [categoryController::class, 'showCategory'])->name('category');
Route::get('/category/{category_id}/blogs', [categoryController::class, 'showBlog'])->name('blog_category');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/myblogs', [blogController::class, 'myblog'])->name('myblogs');
    Route::get('/addblog', [categoryController::class, 'add']);
    Route::POST('/addblog/upload', [blogController::class, 'createBlog']);
    Route::POST('/vote', [pollController::class, 'vote'])->name('vote');
    Route::get('/comment/{comment_id}/delete', [commentController::class, 'delete'])->name('deleteComment');
    //Route::get('/blog/{blog_id}', [blogController::class, 'blog'])->name('blog');
    Route::get('/blog/{blog_id}/delete', [blogController::class, 'delete'])->name('deleteBlog');
    Route::get('/blog/{blog_id}/update', [blogController::class, 'editBlog'])->name('editBlog');
    Route::POST('/blog/update', [blogController::class, 'updateBlog']);
    Route::post('/blogs/hide/{blog_id}', [blogController::class, 'hideBlog'])->name('hideBlog');
    Route::post('/blog/addcomment', [CommentController::class, "addComment"])->name("addComment");
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [adminController::class, 'admin'])->name('admin');
    Route::get('/admin/filter/{order}', [adminController::class, 'filterBlogs'])->name('admin.filter');
    Route::post('/upload_category', [categoryController::class, 'createCate'])->name('upload_category');
    Route::get('/upload_category', [categoryController::class, 'createCate'])->name('upload_category');
    //Route::get('blog/{blog_id}', [blogController::class, 'blog'])->name('blog');
    Route::post('/admin/hide-blog/{id}', [blogController::class, 'hideBlog'])->name('admin.hideBlog');
    Route::post('/blogs/hide/{blog_id}', [blogController::class, 'hideBlog'])->name('hideBlog');

});