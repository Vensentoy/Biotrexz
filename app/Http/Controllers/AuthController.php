<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return view('register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users',
            'password'   => 'required|string|min:3|confirmed',
        ]);

        // Create the user
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        // Log the user in
        Auth::login($user);

        // Redirect to homepage with welcome message
        return redirect('/')
            ->with('success', 'Welcome, ' . $user->first_name . '!');
    }

    /**
     * Show the sign-in form.
     */
    public function showSignInForm()
    {
        return view('signin');
    }

    /**
     * Handle sign-in request.
     */
    public function signin(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Redirect based on admin flag
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome Admin, ' . Auth::user()->first_name . '!');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Welcome back, ' . Auth::user()->first_name . '!');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
}
    /**
     * Show homepage for authenticated users.
     */
    public function home()
    {
        return view('sharks');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'You have been logged out successfully.');
    }
    /**
 * Handle profile picture upload.
 */
public function uploadProfile(Request $request)
{
    $request->validate([
        'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,webp,avif|max:4096',
    ]);

    $user = Auth::user();

    if ($user->profile_picture && \Storage::disk('public')->exists("profile_pictures/{$user->profile_picture}")) {
        \Storage::disk('public')->delete("profile_pictures/{$user->profile_picture}");
    }

    $file = $request->file('profile_picture');
    $filename = uniqid('profile_') . '.' . $file->getClientOriginalExtension();
    $file->storeAs('profile_pictures', $filename, 'public');

    $user->profile_picture = $filename;
    $user->save();

    // ✅ Correct AJAX return:
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'url' => asset("storage/profile_pictures/{$filename}")
        ]);
    }

    return back()->with('success', 'Profile picture updated successfully!');
}



public function removeProfile(Request $request)
{
    $user = Auth::user();

    if ($user->profile_picture && \Storage::disk('public')->exists("profile_pictures/{$user->profile_picture}")) {
        \Storage::disk('public')->delete("profile_pictures/{$user->profile_picture}");
    }

    // Set it back to null or default
    $user->profile_picture = null;
    $user->save();

    // For AJAX request
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'url' => asset('images/default-profile.png'),
            'message' => 'Profile picture removed successfully!'
        ]);
    }

    return back()->with('success', 'Profile picture removed successfully!');
}


}