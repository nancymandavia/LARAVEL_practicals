<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // READ — show all users
    public function index()
    {
        $users = User::all();
        return view('dashboard', compact('users'));
    }

    // EDIT — show the form pre-filled with one user
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('edit', compact('user'));
    }

    // UPDATE — validate and save changes
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        // Prevent using another user's email, while allowing this user's own email.
        $emailTaken = User::where('email', $validated['email'])
            ->where('id', '!=', $user->id)
            ->exists();

        if ($emailTaken) {
            return back()
                ->withErrors(['email' => 'This email is already taken.'])
                ->withInput();
        }

        $user->update($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'User updated successfully!');
    }

    // DELETE — remove a user
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User deleted successfully!');
    }
}
