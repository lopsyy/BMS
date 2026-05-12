<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfileController extends Controller
{
   public function saveSetup(Request $request)
{
    $request->validate([
        'full_name' => 'required|string|max:255',
        'bday' => 'required|date',
        'sex' => 'required|in:Male,Female',
        'sitio' => 'required|string',
    ]);

    $user = Auth::user();
    
    $age = \Carbon\Carbon::parse($request->bday)->age;

    $user->update([
        'name' => $request->full_name,
        'birthday' => $request->bday, 
        'age' => $age,
        'sex' => $request->sex,
        'sitio' => $request->sitio,
    ]);

    return redirect()->route('dashboard')->with('success', 'Profile updated successfully!');
}
}