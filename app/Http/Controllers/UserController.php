<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::orderBy('name');
        $role = $request->get('role', 'student');
        $search = $request->get('search');

        $query->where('role', $role);

        if ($search && strlen($search) >= 2) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();
        return view('users.index', compact('users', 'role', 'search'));
    }

    public function create(Request $request)
    {
        $role = $request->get('role', 'student');
        return view('users.create', compact('role'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|min:2|max:100',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'role'     => 'required|string|in:admin,counsellor,student',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('users.index', ['role' => $data['role']])
            ->with('success', ucfirst($data['role']) . ' account created successfully.');
    }

    public function show(User $user)
    {
        $sessions = CounselingSession::with(['student', 'counsellor'])
            ->where(function ($q) use ($user) {
                $q->where('student_id', $user->id)
                  ->orWhere('counsellor_id', $user->id);
            })->latest()->limit(10)->get();
        return view('users.show', compact('user', 'sessions'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|min:2|max:100',
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'     => 'required|string|in:admin,counsellor,student',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return redirect()->route('users.show', $user)
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $activeAppointments = CounselingSession::where('student_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])->count();

        if ($activeAppointments > 0 && !request()->has('confirmed')) {
            return back()->with('confirm_delete', $user->id)
                ->with('active_count', $activeAppointments);
        }

        $user->delete();
        return redirect()->route('users.index', ['role' => $user->role])
            ->with('success', 'Account deleted successfully.');
    }
}
