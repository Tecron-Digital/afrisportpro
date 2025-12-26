<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = User::where('admin', true)->orderBy('created_at', 'desc')->get();
        return view('admin.admins', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->admin = true;
        $user->super_admin = false;
        $user->save();
        return redirect()->route('admin.admins')->with('success', 'Sub-admin created successfully.');
    }

    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        if ($admin->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }
        if ($admin->super_admin) {
            return back()->with('error', 'You cannot delete a super admin.');
        }
        $admin->delete();
        return back()->with('success', 'Admin deleted successfully.');
    }
}
