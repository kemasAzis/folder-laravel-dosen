<?php

use Illuminate\Support\Facades\Route;
use Laravel\Prompts\Title;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});
Route::get('/blog',function(){
    return view('blog', ['title' => 'Blog']);
});
Route::get('/about',function(){
    return view('about', ['name' => 'Rudi Mahsun','title'=>'Contact']);
});
Route::get('/contact',function(){
    return view('contact',['title' => 'Contact Page']);
});

