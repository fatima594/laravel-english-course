<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    use HasFactory;

    protected $fillable=[

        'title',
        'description',
        'years',
        'students',
        'faculty',
        'signature_image',
        'signature_name',
        'signature_title',
        'image_top',
        'image_top',
        'image_bottom',
        'mission',
        'vision',
        'values'


    ];
}

