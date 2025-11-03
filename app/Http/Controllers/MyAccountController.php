<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class MyAccountController extends Controller
{
    public function index()
{
    $user = auth()->user();
    $orders = Order::where('user_id', $user->id)->latest()->get();
    return view('myaccount', compact('user', 'orders'));
}

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'contact_number' => 'nullable|string|max:15',
            'birthday' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }
    
}
