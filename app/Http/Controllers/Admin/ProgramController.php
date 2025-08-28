<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Program;
use Illuminate\Http\Request;



class ProgramController extends Controller
{
    public function index(){
       $programs = Program::with('category')->latest()->paginate(5);
        return view('admin.program.index' , compact('programs'));
    }


    public function create(){
        $categories = Category::all();
        return view('admin.program.create' , compact('categories'));
    }

    public function store(Request $request){
        $validateData = $request->validate([
            'title'=>'required',
            'description'=>'required',
            'level'=>'required',
            'duration'=>'required',
            'start_dates'=>'required',
            'image_path' => 'required|image',
            'is_active'=>'required',
            'category_id'=>'required'

        ]);

        if($request->hasFile('image_path')){
            $image =$request->file('image_path')->store('image','public');
        }

        Program::create([
            'title'=>$validateData['title'],
            'description'=>$validateData['description'],
            'level'=>$validateData['level'],
            'duration'=>$validateData['duration'],
            'start_dates'=>$validateData['start_dates'],
            'image_path'=>$image,
            'is_active'=>$validateData['is_active'],
            'category_id'=>$validateData['category_id']
        ]);

        return redirect()->route('admin.program.index')->with('success', 'program added successfully');

    }

    public function show($id){
        $program=Program::with('category')->findOrFail($id);
        return view('admin.program.show',compact('program'));
    }

    public function edit($id){
        $categories = Category::all();
        $program = Program::findOrFail($id);
        return view('admin.program.edit', compact('categories','program'));

    }


   public function update(Request $request , Program $program){
    $program = Program::findOrFail($program->id);

    $validateData = $request->validate([
        'title'=>'required',
        'description'=>'required',
        'level'=>'required',
        'duration'=>'required',
        'start_dates'=>'required',
        'image_path' => 'nullable|image|max:2048',
        'is_active'=>'required',
        'category_id'=>'required'
    ]);

    $image = $program->image_path; // افتراضياً خليها مسار الصورة القديمة

    if($request->hasFile('image_path')){
        $image = $request->file('image_path')->store('image' , 'public');
    }

    $program->update([
        'title'=>$validateData['title'],
        'description'=>$validateData['description'],
        'level'=>$validateData['level'],
        'duration'=>$validateData['duration'],
        'start_dates'=>$validateData['start_dates'],
        'image_path'=>$image,
        'is_active'=>$validateData['is_active'],
        'category_id'=>$validateData['category_id']
    ]);

    return redirect()->route('admin.program.index')->with('success', 'program updated successfully');
}


    public function destroy($id){

        $program = Program::findOrFail($id);

        $program->delete();
        return redirect()->route('admin.program.index')->with('success', 'program deleted successfully');

    }


 
}
