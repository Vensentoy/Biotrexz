<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = collect(); // if you have an orders table
        return view('myaccount', compact('user', 'orders'));
    }

    public function update(Request $request)
{
    $user = Auth::user();

    if (!$user) {
        abort(403, 'Unauthorized');
    }

    $validated = $request->validate([
        'first_name' => 'nullable|string|max:255',
        'last_name' => 'nullable|string|max:255',
        'contact_number' => 'nullable|string|max:20',
        'birthday' => 'nullable|date',
        'address' => 'nullable|string|max:255',
        'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $user->fill($validated);

    if ($request->hasFile('profile_picture')) {
        $filename = $request->file('profile_picture')->store('profile_pictures', 'public');
        $user->profile_picture = $filename;
    }

    $user->save(); // ✅ This will now work if DB columns match

    return redirect()->route('myaccount')->with('success', 'Profile updated successfully.');
}


}

