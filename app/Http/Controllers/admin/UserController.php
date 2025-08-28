<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Show paginated list of users
    public function index(){
        $users = User::orderBy("created_at", "DESC")->paginate(5);
        return view('admin.users.index', compact('users'));
    }

    // Show form to create a new user
    public function create(){
        return view('admin.users.create');
    }

    // Store the new user
    public function store(Request $request){
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users')->with('status', 'User created successfully!');
    }

    // Show form to edit an existing user
    public function edit($id){
        $user = User::findOrFail($id);

        if ($user->is_blocked) {
            return redirect()->route('admin.users')->with('status', 'Blocked users cannot be edited.');
        }

        return view('admin.users.edit', compact('user'));
    }

    // Update user info
    public function update(Request $request, $id){
        $user = User::findOrFail($id);

        if ($user->is_blocked) {
            return redirect()->route('admin.users')->with('status', 'Blocked users cannot be updated.');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,$id",
            'password' => 'nullable|min:6',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users')->with('status', 'User updated successfully!');
    }

    // Delete a user
    public function destroy($id){
        $user = User::findOrFail($id);

        if ($user->is_blocked) {
            return redirect()->route('admin.users')->with('status', 'Blocked users cannot be deleted.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('status', 'User deleted successfully!');
    }

    // Block a user
    public function block($id){
        $user = User::findOrFail($id);
        $user->is_blocked = true;
        $user->save();

        return redirect()->route('admin.users')->with('status', 'User has been blocked.');
    }

    // Unblock a user
    public function unblock($id){
        $user = User::findOrFail($id);
        $user->is_blocked = false;
        $user->save();

        return redirect()->route('admin.users')->with('status', 'User has been unblocked.');
    }
}
