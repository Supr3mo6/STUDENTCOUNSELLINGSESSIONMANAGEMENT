<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonateController extends Controller
{
    public function impersonate(User $user)
    {
        // Only admin can impersonate
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        // Store the original admin ID so we can switch back
        session(['impersonating_as' => $user->id, 'original_admin_id' => Auth::id()]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Now logged in as ' . $user->name);
    }

    public function stopImpersonating()
    {
        $adminId = session('original_admin_id');

        if (!$adminId) {
            return redirect()->route('dashboard');
        }

        $admin = User::find($adminId);
        session()->forget(['impersonating_as', 'original_admin_id']);

        Auth::login($admin);

        return redirect()->route('dashboard')->with('success', 'Switched back to admin account.');
    }
}
