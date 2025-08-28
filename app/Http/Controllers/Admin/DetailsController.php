<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;



class DetailsController extends Controller
{
    public function indexByCategory($slug){
       $category = Category::where('slug', $slug)->firstOrFail();
       $posts = $category->posts()->paginate(10);

    return view('user.blog' , compact('category' , 'posts'));
    }


    public function show($slug){
        $relatedPost = Post::with(['category' , 'comments'])->where('slug', $slug)->firstOrFail()
        ->where('slug' , '!=' , $slug)
        ->limit(3)->take(5)->get()
        ->unique('slug');

    $category = Category::all();
    $posts = Post::all();

   return view('user.singlepost' , compact('category' , 'posts'));
    }

}

