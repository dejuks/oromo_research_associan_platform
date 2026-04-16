<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Module;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 📌 GET ALL USERS
    public function index()
    {
        $users = User::with(['roles'])->get();

        return response()->json([
            'status' => true,
            'message' => 'Users fetched successfully',
            'data' => $users
        ]);
    }

    // 📌 STORE USER
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'username'   => 'required|unique:users',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:6',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'username'   => $request->username,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'password'   => Hash::make($request->password),
        ]);

        // Assign roles
        if ($request->roles) {
            foreach ($request->roles as $role_id) {
                $user->roles()->attach($role_id, [
                    'module_id' => $request->module_id
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'User created successfully',
            'data' => $user
        ]);
    }

    // 📌 SHOW SINGLE USER
    public function show($id)
    {
        $user = User::with(['roles'])->find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $user
        ]);
    }

    // 📌 UPDATE USER
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        $user->update($request->only([
            'first_name',
            'last_name',
            'username',
            'email',
            'phone'
        ]));

        // Update roles
        if ($request->roles) {
            $user->roles()->sync([]);

            foreach ($request->roles as $role_id) {
                $user->roles()->attach($role_id, [
                    'module_id' => $request->module_id
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'User updated successfully',
            'data' => $user
        ]);
    }

    // 📌 DELETE USER
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}