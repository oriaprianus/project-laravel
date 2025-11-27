<?php

namespace App\Models;

class Post
{
    private static $blog_posts = [
        [
            "title" => "Judul Post Pertama",
            "slug" => "judul-post-pertama",
            "author" => "Riki Efendi",
            "body" => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora quas consectetur temporibus quisquam ad repellendus! Similique, id. Dolores distinctio sit a repudiandae blanditiis qui ea iusto nisi eaque, rem perspiciatis dicta dolorum ratione sequi sapiente minima eum fuga ipsam quibusdam culpa! Placeat assumenda nulla neque reiciendis, sint dolor quos dicta."
        ],
        [
            "title" => "Judul Post Kedua",
            "slug" => "judul-post-kedua",
            "author" => "Ori Manu",
            "body" => "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Labore aspernatur nesciunt maiores iste quo nisi est quos natus cum, asperiores alias placeat debitis inventore architecto illum. Et delectus optio, quos at dignissimos quisquam, cum est quas eius, itaque veniam voluptas! Porro quidem harum totam, repellendus voluptatum dignissimos laudantium accusantium tempore!"
        ]
    ];
    public static function all()
    {
        return collect(self::$blog_posts);
    }
    public static function find($slug)
    {
        $posts = static::all();
        // $post = [];
        // foreach ($posts as $p) {
        //     if ($p['slug'] === $slug) {
        //         $post = $p;
        //     }
        // }
        return $posts->firstWhere('slug', $slug);
    }
}
