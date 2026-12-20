<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function homeIndex()
    {
        $homePages = \App\Models\HomePage::all();
        return view('admin.settings.home.index', compact('homePages'));
    }

    public function homeCreate()
    {
        return view('admin.settings.home.create');
    }

    public function homeStore(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle_1' => 'nullable|string|max:255',
            'content_1' => 'nullable|string',
            'subtitle_2' => 'nullable|string|max:255',
            'content_2' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('home_images', 'public');
            $validatedData['image'] = $imagePath;
        }

        \App\Models\HomePage::create($validatedData);

        return redirect()->route('admin.settings.home.index')->with('success', 'Home settings created successfully.');
    }
    public function homeEdit(\App\Models\HomePage $homePage)
    {
        return view('admin.settings.home.edit', compact('homePage'));
    }

    public function homeUpdate(Request $request, \App\Models\HomePage $homePage)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle_1' => 'nullable|string|max:255',
            'content_1' => 'nullable|string',
            'subtitle_2' => 'nullable|string|max:255',
            'content_2' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('home_images', 'public');
            $validatedData['image'] = $imagePath;
        }                                           

        $homePage->update($validatedData);

        return redirect()->route('admin.settings.home.index')->with('success', 'Home settings updated successfully.');
    }
}