<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\Category;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(){
        $trainings=Training::with('category')->latest()->paginate(5);
        return view('admin.training.index' , compact('trainings'));
    }


    public function create(){
        $categories = Category::all();
        return view('admin.training.create' , compact('categories'));
    }


    public function store(Request $request){
        $validateData = $request->validate([
            'title'=>'required',
            'description'=>'required',
            'category_id'=>'required',
            'start_date'=>'required',
            'time'=>'required',
            'location'=>'required',
            'price'=>'required',
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:20000', // 20MB max
        ]);
        if ($request->hasFile('video')) {
              $videoPath = $request->file('video')->store('videos', 'public');
                 } else {
                   $videoPath = null;
                   }

        Training::create([
            'title'=>$validateData['title'],
            'description'=>$validateData['description'],
            'category_id'=>$validateData['category_id'],
            'start_date'=>$validateData['start_date'],
            'time'=>$validateData['time'],
            'location'=>$validateData['location'],
            'price'=>$validateData['price'],
             'video'=>$videoPath,


        ]);

        return redirect()->route('admin.training.index')->with('success ' , 'Training Added Successfully');
    }

    public function show($id){
        $training=Training::findOrFail($id);
        return view('admin.training.show' , compact('training'));
    }


    public function edit($id){
        $category=Category::all();
        $trainig = Training::findOrFail($id);

    return view('admin.training.edit' , compact('trainig ' , 'category'));
    }

    public function update(Request $request , Training $training){

     $training= Training::findOrFail($training->id);

        $validateData = $request->validate([
            'title'=>'required',
            'description'=>'required',
            'category_id'=>'required',
            'start_date'=>'required',
            'time'=>'required',
            'location'=>'required',
            'price'=>'required',
            'video'=>'nullable|url'

        ]);

        $training->update([
             'title'=>$validateData['title'],
            'description'=>$validateData['description'],
            'category_id'=>$validateData['category_id'],
            'start_date'=>$validateData['start_date'],
            'time'=>$validateData['time'],
            'location'=>$validateData['location'],
            'price'=>$validateData['price'],
            'video'=>$validateData['video'] ?? $training->video,

        ]);

        return redirect()->route('admin.training.index')->with('success' , 'Training Updated Successfully');
        }


        public function destroy($id){
            $training=Training::findOrFail($id);

            $training->delete();

            return redirect()->route('admin.training.index')->with('success' , 'Training Updated Successfully');
        }
}
