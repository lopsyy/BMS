<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Official;
use Illuminate\Support\Facades\File;

class OfficialController extends Controller
{
    public function index()
    {
        $officials = Official::orderBy('order', 'asc')->latest()->get();
        return view('admin.officials', compact('officials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // 2MB Max
            'order' => 'nullable|integer'
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            $image->move(public_path('uploads/officials'), $imageName);
            
            $data['image_path'] = 'uploads/officials/' . $imageName;
        }

        Official::create($data);

        return redirect()->back()->with('success', 'Barangay Official added successfully!');
    }

    public function destroy($id)
    {
        $official = Official::findOrFail($id);

        if ($official->image_path && File::exists(public_path($official->image_path))) {
            File::delete(public_path($official->image_path));
        }

        $official->delete();

        return redirect()->back()->with('success', 'Official removed successfully!');
    }
}