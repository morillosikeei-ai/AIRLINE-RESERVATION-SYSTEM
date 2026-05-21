<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // GET /api/users/staff - get all staff members (admin only)
    public function getStaff()
    {
        return response()->json(User::where('role', 'staff')->get());
    }

    // POST /api/users/staff - create a new staff member (admin only)
    public function createStaff(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => 'staff',
        ]);

        return response()->json([
            'message' => 'Staff created successfully',
            'user' => $user
        ], 201);
    }

    // DELETE /api/users/{id} - delete a user (admin only)
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted']);
    }
}

