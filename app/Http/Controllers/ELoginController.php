<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class ELoginController extends Controller
{
    /**
     * Show employee login form
     */

    /**
     * Handle employee login (AJAX)
     */
    public function loginSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        // ✅ Attempt login using EMPLOYEE guard
        if (Auth::guard('employee')->attempt(
            $request->only('email', 'password')
        )) {
            $request->session()->regenerate();

            return response()->json([
                'status'  => 'success',
                'message' => 'Employee login successful!'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'errors' => [
                'password' => ['Invalid email or password']
            ]
        ], 401);
    }

    /**
     * Employee logout
     */
    public function logout(Request $request)
    {
        Auth::guard('employee')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('employee.login');
    }


}
