<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CounselingSessionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $sessions = CounselingSession::latest()->paginate(15);
        } elseif ($user->role === 'counsellor') {
            $sessions = CounselingSession::where('counsellor_id', $user->id)->latest()->paginate(15);
        } else {
            $sessions = CounselingSession::where('student_id', $user->id)->latest()->paginate(15);
        }

        return view('sessions.index', compact('sessions'));
    }

    public function create()
    {
        $user = Auth::user();
        $counsellors = User::where('role', 'counsellor')->orderBy('name')->get();

        if ($user->role === 'student') {
            return view('sessions.create', compact('counsellors'));
        }

        $students = User::where('role', 'student')->orderBy('name')->get();

        return view('sessions.create', compact('students', 'counsellors'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'scheduled_at' => 'required|date|after:now',
            'concern' => 'required|string|max:1000',
            'intake_details' => 'nullable|string|max:2000',
        ];

        if ($user->role === 'student') {
            $rules['counsellor_id'] = 'required|exists:users,id';
        } else {
            $rules['student_id'] = 'required|exists:users,id';
            $rules['counsellor_id'] = 'nullable|exists:users,id';
            $rules['status'] = ['required', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])];
        }

        $data = $request->validate($rules);

        if ($user->role === 'student') {
            $data['student_id'] = $user->id;
            $data['status'] = 'pending';
        }

        CounselingSession::create($data);

        return redirect()->route('sessions.index')->with('status', __('Session request saved successfully.'));
    }

    public function show(CounselingSession $session)
    {
        $this->authorize(session: $session);

        return view('sessions.show', compact('session'));
    }

    public function edit(CounselingSession $session)
    {
        $this->authorize(session: $session);

        $user = Auth::user();
        $counsellors = User::where('role', 'counsellor')->orderBy('name')->get();
        $students = $user->role === 'student' ? null : User::where('role', 'student')->orderBy('name')->get();

        return view('sessions.edit', compact('session', 'students', 'counsellors'));
    }

    public function update(Request $request, CounselingSession $session)
    {
        $this->authorize(session: $session);

        $user = Auth::user();
        $rules = [];

        if ($user->role === 'student') {
            $rules = [
                'scheduled_at' => 'required|date|after:now',
                'concern' => 'required|string|max:1000',
                'intake_details' => 'nullable|string|max:2000',
            ];
            $data = $request->validate($rules);
        } else {
            $rules = [
                'status' => ['required', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])],
                'subjective' => 'nullable|string|max:2000',
                'objective' => 'nullable|string|max:2000',
                'assessment' => 'nullable|string|max:2000',
                'plan' => 'nullable|string|max:2000',
                'notes' => 'nullable|string|max:2000',
                'counsellor_id' => 'nullable|exists:users,id',
            ];

            if ($user->role === 'admin') {
                $rules['student_id'] = 'required|exists:users,id';
                $rules['scheduled_at'] = 'required|date|after:now';
                $rules['concern'] = 'required|string|max:1000';
                $rules['intake_details'] = 'nullable|string|max:2000';
            }

            $data = $request->validate($rules);
        }

        $session->update($data);

        return redirect()->route('sessions.show', $session)->with('status', __('Session updated successfully.'));
    }

    public function destroy(CounselingSession $session)
    {
        $user = Auth::user();

        if ($user->role !== 'admin' && ! ($user->role === 'student' && $session->student_id === $user->id && $session->status === 'pending')) {
            abort(403);
        }

        $session->delete();

        return redirect()->route('sessions.index')->with('status', __('Session deleted successfully.'));
    }

    protected function authorize(CounselingSession $session): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if ($session->student_id === $user->id || $session->counsellor_id === $user->id) {
            return;
        }

        abort(403);
    }
}
