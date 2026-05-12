<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = User::where('role', '!=', 'admin')->latest()->get();
        return view('admin.residents', compact('residents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'resident',
        ]);

        return redirect()->back()->with('success', 'Resident added successfully!');
    }

    public function update(Request $request, $id)
    {
        $resident = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $resident->id,
        ]);

        $resident->name = $request->name;
        $resident->email = $request->email;

        if ($request->filled('password')) {
            $resident->password = Hash::make($request->password);
        }

        $resident->save();

        return redirect()->back()->with('success', 'Resident details updated!');
    }

    public function destroy($id)
    {
        $resident = User::findOrFail($id);
        $resident->delete();

        return redirect()->back()->with('success', 'Resident removed from the system!');
    }
}