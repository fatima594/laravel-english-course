<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('admin.category.index' , compact('categories'));
    }

    public function create(){
        return view('admin.category.create');
    }

    public function store(Request $request){
        $validatedData = $request->validate([
            'name'=>'required|min:8',

        ]);

        Category::create([
            'name'=>$validatedData['name'],
        ]);

        return redirect()->route('admin.category.index')->with('success', 'Category Added Successfully');
    }


    public function show(Category $category){
        return view('admin.category.show', compact('category'));
    }


    public function edit(Category $category){
        return view('admin.category.edit' , compact('category'));
    }


    public function update(Request $request , $id){

        $category= Category::findOrFail($id);


        $validatedData = $request->validate([
            'name'=>'required|min:8',
        ]);

        $category->update([
            'name'=>$validatedData['name'],
        ]);

        return redirect()->route('admin.category.index')->with('success',' Category Updated Successfully');

    }

    public function destroy(Category $category){

        $category->delete();

        return redirect()->route('admin.category.index')->with('success' , 'Category Updated Successfully');
    }
public function ajaxByCategory($slug)
{
    $category = Category::where('slug', $slug)->firstOrFail();
    $programs = $category->programs()->paginate(10);

    $programsHtml = view('partials.programs_list', compact('programs'))->render();

    return response()->json([
        'programsHtml' => $programsHtml,
    ]);
}


}
