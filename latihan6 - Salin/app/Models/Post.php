<?php

namespace App\Models;

use Illuminate\Support\Arr;

class Post
{
    public static function all()
    {
        return 
        [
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
        ];
    }
    public static function find($slug): array
    {
        //return Arr::first(static::all(), function ($post) use ($slug) {
        //    return $post['slug'] == $slug;
        //});
        $post = Arr::first(static::all(), fn ($post) => $post['slug']==$slug);

        if (!$post){
            abort(4004);
        }
    return $post;
    }
}

?>