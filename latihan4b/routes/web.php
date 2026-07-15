<?php

use Illuminate\Support\Facades\Route;
use Laravel\Prompts\Title;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});
Route::get('/posts',function(){
    return view('posts', ['title' => 'Blog', 'posts' => [
        [
            'id' => 1,    
            'title' => 'Judul Artikel 1',
            'author' => 'Rudi Mahusun',
            'body' =>'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum.'
        ],
        [
            'id' => 2,
            'title' => 'Judul Artikel 2',
            'author' => 'Rudi Mahusun',
            'body' =>' otehr artikel amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum. Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum.'
        ]
    ]]);
});

Route::get('/about',function(){
    return view('about', ['name' => 'Rudi Mahsun','title'=>'About']);
});
Route::get('/contact',function(){
    return view('contact',['title' => 'Contact Page']);
});

