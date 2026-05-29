<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StaffSyncController extends Controller
{
    public function sync(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string',
            'user_type' => 'required|in:Admin,Operations,Accounts',
            'permissions' => 'array',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->update([
            'name' => $request->name,
            'user_type' => $request->user_type,
            'permissions' => $request->permissions ?? [],
        ]);

        return response()->json(['message' => 'User synced successfully']);
    }
}
