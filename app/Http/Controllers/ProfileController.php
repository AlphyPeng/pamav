<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return response()->json([
            'user'        => $user,
            'roles'       => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name')->values()
        ]);
    }

    public function changeTheme($theme)
    {
        if (!in_array($theme, ['light', 'dark'], true)) {
            return response()->json(['message' => 'Invalid theme.'], 422);
        }

        $userId = Auth::user()->id;

        User::where('id', $userId)
            ->update(
                [
                    'theme' => $theme
                ]
            );

        return response()->json([
            'message' => "Change theme successfully."
        ]);
    }
}
