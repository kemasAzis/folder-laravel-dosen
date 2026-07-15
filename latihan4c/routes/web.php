<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Laravel\Prompts\Title;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about',function(){
    return view('about', ['name' => 'Rudi Mahsun','title'=>'About']);
});

Route::get('/posts/', function(){
    return view('posts',['title' => 'Blog','posts' => [
        [
            'id' => 1,
            'slug' => 'judul-artikel-1',    
            'title' => 'Judul Artikel 1',
            'author' => 'Rudi Mahusun',
            'body' =>'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum.'
        ],
        [
            'id' => 2,
            'title' => 'Judul Artikel 2',
            'slug' => 'judul-artikel-2',
            'author' => 'Rudi Mahusun',
            'body' =>' otehr artikel amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum. Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum.'
        ]
    ]]);
});
    

Route::get('/posts/{slug}', function($slug){
    $posts = [
        [
            'id' => 1,
            'slug' => 'judul-artikel-1',   
            'title' => 'Judul Artikel 1',
            'author' => 'Rudi Mahusun',
            'body' =>'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum.'
        ],
        [
            'id' => 2,
            'slug' => 'judul-artikel-2',
            'title' => 'Judul Artikel 2',
            'author' => 'Rudi Mahusun',
            'body' =>' otehr artikel amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum. Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet tempora enim recusandae et eligendi harum nisi perspiciatis ipsam, quia officiis, sequi voluptate tempore modi in inventore ipsa, quasi nostrum cum.'
        ]
    ];

    $post = Arr::first($posts, function ($post) use ($slug) {
        return $post['slug'] == $slug;
    });

    return view('post', ['title' => 'Single Post', 'post'=>$post]);
});

Route::get('/contact',function(){
    return view('contact',['title' => 'Contact Page']);
});

