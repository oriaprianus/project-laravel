<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Post extends Model
{
    use HasFactory;
    use Sluggable;

    //* $fillable = yg perlu diisi 
    // protected $fillable = ['title', 'excerpt', 'body'];

    //* $guarded = kebalikan dari $fillable
    protected $guarded = ['id'];

    protected $with = ['author', 'category'];

    public function scopeFilter($query, array $filters)
    {
        // if (isset($filters['search']) ? $filters['search'] : false) {
        //     return $query->where('title', 'like', '%' .  $filters['search']  . '%')
        //         ->orWhere('body', 'like', '%' .  $filters['search']  . '%');
        // }
        //*versi isset
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('title', 'like', '%' .  $search  . '%')
                ->orWhere('body', 'like', '%' .  $search  . '%');
        });
        // *versi call back
        $query->when($filters['category'] ?? false, function ($query, $category) {
            return $query->whereHas('category', function ($query) use ($category) {
                $query->where('slug', $category);
            });
        });
        //*versi array function
        $query->when(
            $filters['author'] ?? false,
            fn ($query, $author) =>
            $query->whereHas(
                'author',
                fn ($query) =>
                $query->where('username', $author)
            )
        );
    }

    // *menghubungkan model post dengan model category
    // *dibawah ini adl method, nama method harus sama dgn nama modelnya
    //*  post memiliki banyak category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    //* membuat slug untuk route recouse dashboard
    public function getRouteKeyName(): string
        {
            return 'slug';
        }

        //* membuat slug otomatis di form create
        public function sluggable(): array
        {
            return [
                'slug' => [
                    'source' => 'title'
                ]
            ];
        }
}
