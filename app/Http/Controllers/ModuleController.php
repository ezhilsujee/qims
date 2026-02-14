<?php
namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ModuleController extends Controller
{
    public function index()
{
$modules = Module::latest()
                 ->get();
    return view('modules.index', compact('modules'));
}
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'module'     => 'required|string|max:255',
            ]);

         
            // ✅ Create module
            Module::create([
                'module'      => $request->module,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Module created successfully'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }
   public function edit($id)
{
    $module = Module::findOrFail($id);

    return response()->json([
        'status' => true,
        'data' => $module
    ]);
}

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'module'     => 'required|string|max:255',
            ]);

         
            // ✅ Update module
            $module = Module::findOrFail($id);
            $module->module = $request->module;
            $module->save();

            return response()->json([
                'status' => true,
                'message' => 'Module updated successfully'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }
}
