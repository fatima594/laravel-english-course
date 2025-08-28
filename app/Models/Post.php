<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Post extends Model
{
    use HasFactory , Sluggable;



    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    protected $fillable= [
        'title',
        'name',
        'body',
        'image',
        'type',
        'category_id',
        'slug',
        'smalimage'

    ];


    public function category(){
        return $this->belongsTo(Category::class);
    }
}
