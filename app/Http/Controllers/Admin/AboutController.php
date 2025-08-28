<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutSection;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $about_us = AboutSection::all();
        return view('admin.about.index', compact('about_us'));
    }

    public function create()
    {
        return view('admin.about.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:11',
            'description' => 'required|min:11',
            'years' => 'nullable|integer',
            'students' => 'nullable|integer',
            'faculty' => 'nullable|string',
            'signature_image' => 'nullable|image|max:2048',
            'signature_name' => 'nullable|string|max:255',
            'signature_title' => 'nullable|string|max:255',
            'image_top' => 'nullable|image|max:2048',
            'image_bottom' => 'nullable|image|max:2048',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
            'values' => 'nullable|string',
        ]);

        // Handle file uploads
        if ($request->hasFile('signature_image')) {
            $validated['signature_image'] = $request->file('signature_image')->store('about_images', 'public');
        }
        if ($request->hasFile('image_top')) {
            $validated['image_top'] = $request->file('image_top')->store('about_images', 'public');
        }
        if ($request->hasFile('image_bottom')) {
            $validated['image_bottom'] = $request->file('image_bottom')->store('about_images', 'public');
        }

        AboutSection::create($validated);

        return redirect()->route('admin.about.index')->with('success', 'About information added successfully!');
    }


    public function show($id){
      $about = AboutSection::findOrFail($id);
      return view('admin.about.show' , compact('about'));
    }

    public function edit($id)
    {
        $about = AboutSection::findOrFail($id);
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request, AboutSection $about)
    {
        $validated = $request->validate([
            'title' => 'required|min:11',
            'description' => 'required|min:11',
            'years' => 'nullable|integer',
            'students' => 'nullable|integer',
            'faculty' => 'nullable|string',
            'signature_image' => 'nullable|image|max:2048',
            'signature_name' => 'nullable|string|max:255',
            'signature_title' => 'nullable|string|max:255',
            'image_top' => 'nullable|image|max:2048',
            'image_bottom' => 'nullable|image|max:2048',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
            'values' => 'nullable|string',
        ]);

        // Handle file uploads and delete old files if updated
        if ($request->hasFile('signature_image')) {
            if ($about->signature_image) {
                Storage::disk('public')->delete($about->signature_image);
            }
            $validated['signature_image'] = $request->file('signature_image')->store('about_images', 'public');
        }
        if ($request->hasFile('image_top')) {
            if ($about->image_top) {
                Storage::disk('public')->delete($about->image_top);
            }
            $validated['image_top'] = $request->file('image_top')->store('about_images', 'public');
        }
        if ($request->hasFile('image_bottom')) {
            if ($about->image_bottom) {
                Storage::disk('public')->delete($about->image_bottom);
            }
            $validated['image_bottom'] = $request->file('image_bottom')->store('about_images', 'public');
        }

        $about->update($validated);

        return redirect()->route('admin.about.index')->with('success', 'About information updated successfully!');
    }



    public function destroy(AboutSection $about)
    {
        // Delete images
        if ($about->signature_image) {
            Storage::disk('public')->delete($about->signature_image);
        }
        if ($about->image_top) {
            Storage::disk('public')->delete($about->image_top);
        }
        if ($about->image_bottom) {
            Storage::disk('public')->delete($about->image_bottom);
        }

        $about->delete();

        return redirect()->route('admin.about.index')->with('success', 'About information deleted successfully!');
    }
}
