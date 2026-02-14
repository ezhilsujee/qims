<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\RolePermission;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
{
$users = Employee::get();
    $modules = Module::pluck('module'); // ['employee','holidays',...]

    return view('users.index', compact('users','modules'));
}
    
   public function edit($id)
{
    $user = Employee::findOrFail($id);
$user->permissioncheck = json_decode($user->permissioncheck, true);

    return response()->json([
        'status' => true,
        'data' => $user
    ]);
}

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([

                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:employees,email,' . $id,
                'mobileno' => 'required|digits:10',
                'role'     => 'required',
                'permissions' => 'required|array',
            ]);

            // ✅ Save / Update role permissions
            RolePermission::updateOrCreate(
                ['role' => $request->role],
                ['permission' => $request->permissions]
            );

            // ✅ Update user
            $user = Employee::findOrFail($id);
            $user->username = $request->name;
            $user->email = $request->email;
            // if ($request->filled('password')) {
            //     $user->password = Hash::make($request->password);
            // }
            $user->user_role = $request->role;
            $user->phone = $request->mobileno;
            $user->permissioncheck = json_encode($validated['permissions']); // ✅ FIX
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'User updated successfully'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }
}
