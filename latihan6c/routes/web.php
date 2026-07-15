<?php

use App\Models\Post;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Laravel\Prompts\Title;

use function Pest\Laravel\post;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about',function(){
    return view('about', ['name' => 'Rudi Mahsun','title'=>'Contact']);
});

Route::get('/posts/', function(){
    return view('posts',['title' => 'Blog','posts' => Post::all()]);
});
    

Route::get('/posts/{post:slug}', function(Post $post){

    //$post = Post::find($id);

    return view('post', ['title' => 'Single Post', 'post'=>$post]);
});

Route::get('/contact',function(){
    return view('contact',['title' => 'Contact Page']);
});

