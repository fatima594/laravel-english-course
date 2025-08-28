<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Training extends Model
{
    use HasFactory;

    protected $fillable=[
        'title',
        'description',
        'category_id',
        'start_date',
        'time',
        'location',
        'price',

    ];



    public function category()
    {
       return $this->belongsTo(Category::class);
    }


    public function purchases()
    {
       return $this->hasMany(Purchase::class);
    }
}
