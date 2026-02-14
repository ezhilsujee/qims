<?php
namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\RolePermission;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use DB;
class PermissionController extends Controller
{
    public function index()
{
$permission = RolePermission::all();
$modules = Module::all();

    return view('permission.index', compact('permission','modules'));
}
    public function store(Request $request)
    {
      
try {

    $validated = $request->validate([
        'role'        => 'required|string|max:255',
        'permissions' => 'required|array',
    ]);

    DB::beginTransaction();

    // 1️⃣ Create or Update role permissions
    $rolePermission = RolePermission::updateOrCreate(
        ['role' => $request->role],
        ['permission' =>$request->permissions]
    );

    // 2️⃣ Update all users having this role
    Employee::where('user_role', $request->role)
        ->update([
            'permissioncheck' => json_encode($request->permissions)
        ]);

    DB::commit();

    return response()->json([
        'status'  => true,
        'message' => 'Role & permissions added successfully'
    ]);

} catch (ValidationException $e) {

    DB::rollBack();

    return response()->json([
        'status' => false,
        'errors' => $e->errors()
    ], 422);

} catch (\Exception $e) {

    DB::rollBack();

    return response()->json([
        'status'  => false,
        'message' => $e->getMessage()
    ], 500);
}

    }
   public function edit($id)
{
    $user = RolePermission::findOrFail($id);

    return response()->json([
        'status' => true,
        'data' => $user
    ]);
}

    public function update(Request $request, $id)
    {
try {

    $validated = $request->validate([
        'role'        => 'required|string',
        'permissions' => 'required|array',
    ]);

    // 🔥 REMOVE DUPLICATES & RE-INDEX
    $uniquePermissions = array_values(array_unique($validated['permissions']));

    DB::beginTransaction();

    // 1️⃣ Update RolePermission (ARRAY)
    RolePermission::updateOrCreate(
        ['role' => $validated['role']],
        ['permission' => $uniquePermissions]
    );

    // 2️⃣ Update User (JSON)
  Employee::where('user_role', $validated['role'])
    ->update([
        'permissioncheck' => json_encode($uniquePermissions)
    ]);


    DB::commit();

    return response()->json([
        'status'  => true,
        'message' => 'Permissions updated successfully'
    ]);

} catch (ValidationException $e) {

    DB::rollBack();

    return response()->json([
        'status' => false,
        'errors' => $e->errors()
    ], 422);

} catch (\Exception $e) {

    DB::rollBack();

    return response()->json([
        'status'  => false,
        'message' => $e->getMessage()
    ], 500);
}


    }
}
