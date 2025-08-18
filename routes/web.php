<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

//Home
Route::get('/' , [PostController::class , 'index'])->name('posts.index');

//All posts
Route::get('/posts' , [PostController::class , 'index'])->name('posts.index');

//Create post
Route::get('/posts/create' , [PostController::class , 'create'])->name('posts.create');

//Store a post
Route::post('/post' , [PostController::class , 'store'])->name('posts.store');

//Edit a post
Route::get('/posts/{post}/edit' , [PostController::class , 'edit'])->name('posts.edit');

//update an exist post
Route::put('/posts/{post}' , [PostController::class , 'update'])->name('posts.update');

//Show a post
Route::get('/posts/{post}' , [PostController::class , 'show'])->name('posts.show');

//Delete a post
Route::delete('/posts/{post}' ,[PostController::class , 'destroy'])->name('posts.destroy');


/**
 * 1- define a new route so the user can access it through browser
 * 2- define a controller that renders a view (function)
 * 3- define the view
 * 4- remove static data from html
 */


/**
 *  1-> @yield('ex')
 * 2-> @extends('layouts.app')
 * 3-> @section('ex')
 *        ------
 *     @endsection
 */


/**
 * forms
 * @csrf
 * @method('PUT') , @method('DELETE)
 */


/**
 * structure of database -> migrations
 * sql -> app/Models
 */