<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use Symfony\Contracts\Service\Attribute\Required;

class ActivityController extends Controller
{
   public function index(){
    $activities= Activity::all();
    return view('admin.activity.index', compact('activities'));
   }


   public function create(){
    return view('admin.activity.create');
   }


   public function store(Request $request){

    $validateData = $request->validate([

        'title'=>'required',
        'body'=>'Required',
        'icone'=>'required',
    ]);

    if($request->hasFile('icone')){

        $icone=$request->file('icone')->store('icone' , 'public');
    }

    Activity::create([
        'title'=>$validateData['title'],
        'body'=>$validateData['body'],
        'icone'=>$icone,
    ]);
    return redirect()->route('admin.activity.index')->with('success', 'Activity Added Successfully');
   }


   public function show($id){
    $activity=Activity::findOrFail($id);
    return view('admin.activity.show' , compact('activity'));
   }


   public function edit($id){
    $activity=Activity::findOrFail($id);
    return view('admin.activity.edit' , compact('activity'));

   }


   public function update(Request $request ,Activity $activity){

    $activity=Activity::findOrFail($activity->id);
    $validateData=$request->validate([
        'title'=>'Required',
        'body'=>'required',
        'icone'=>'required',
    ]);
    if($request->hasFile('icone')){
        $icone=$request->file('icone')->store('icone', 'public');
    }


    Activity::update([
        'title'=>$validateData['title'],
        'body'=>$validateData['body'],
        'icone'=>$icone,
    ]);

    return redirect()->route('admin.activity.index')->with('success', 'Activity Updated Successfully');
   }


   public function destroy($id){
   $activity=Activity::findOrFail($id);

   $activity->delete();
    return redirect()->route('admin.activity.index')->with('success' , 'Activity Updated Successfully');
   }
}
