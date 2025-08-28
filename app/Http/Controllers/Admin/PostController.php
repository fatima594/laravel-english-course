<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class PostController extends Controller
{
    public function index(){
        $posts = Post::with('category')->latest()->paginate(5);
        return view('admin.post.index' , compact('posts'));
    }


    public function create(){
        $categories= Category::all();
        return view('admin.post.create' ,compact('categories'));
    }


    public function store(Request $request){
        $validatedData=$request->validate([
        'title'=>'required',
        'name'=>'required',
        'body'=>'required',
        'category_id'=>'required',
        'type'=>'required',
        'image'=>'required |image',
        'smalimage' => 'required|image',

        ]);

           if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('post', 'public');
        }
        if($request->hasFile('smalimage')){
            $smalimage=$request->file('smalimage')->store('post' , 'public');
        }



        Post::create([
            'title'=>$validatedData['title'],
            'name'=>$validatedData['name'],
            'body'=>$validatedData['body'],
            'category_id'=>$validatedData['category_id'],
            'type'=>$validatedData['type'],
            'image' => $validatedData['image'] ?? null,
            'smalimage' => $smalimage,

        ]);

        return redirect()->route('admin.post.index')->with('success ' , 'Post Added Successfully');
    }



    public function edit($id){
        $post = Post::findOrFail($id);
        $categories=Category::all();

        return view('admin.post.edit' , compact('post' , 'categories'));

    }


    public function show($slug){
    $post = Post::where('slug', $slug)->with('category')->first();
        return view('admin.post.show' , compact('post'));
    }

    public function update(request $request , Post $post){
        $validatedData = $request->validate([
            'title'=>'required',
            'name'=>'required',
            'body'=>'required',
            'category_id'=>'required',
            'type'=>'required',
            'image'=>'required|image',
            'smalimage' => 'required|image',

        ]);


        if($request->hasFile('image')){
            $image=$request->file('image')->store('post' , 'public');
        }
          if($request->hasFile('smalimage')){
            $smalimage=$request->file('smalimage')->store('post' , 'public');
        }


        $post->update([
            'title'=>$validatedData['title'],
            'name'=>$validatedData['name'],
            'body'=>$validatedData['body'],
            'category_id'=>$validatedData['category_id'],
            'type'=>$validatedData['type'],
            'image'=>$image,
            'smalimage'=>$smalimage,

        ]);


        return redirect()->route('admin.post.index')->with('success' , 'Post Updated Successfully');
    }


    public function destroy($id){
        $post=Post::findOrFail($id);

        $post->delete();

        return redirect()->route('admin.post.index')->with('success', 'Post Deleted Successfully');

    }


}
