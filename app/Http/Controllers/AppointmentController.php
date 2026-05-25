<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $appointments = CounselingSession::with(['student', 'counsellor'])
                ->latest()->paginate(20);
        } elseif ($user->isCounsellor()) {
            $appointments = CounselingSession::with('student')
                ->where('counsellor_id', $user->id)
                ->orderBy('scheduled_at')->paginate(20);
        } else {
            $appointments = CounselingSession::with('counsellor')
                ->where('student_id', $user->id)
                ->latest()->paginate(20);
        }
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $counsellors = User::where('role', 'counsellor')->orderBy('name')->get();
        return view('appointments.create', compact('counsellors'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'counsellor_id'  => 'required|exists:users,id',
            'scheduled_at'   => ['required', 'date', 'after:' . now()->addHour()->toDateTimeString()],
            'concern_type'   => 'required|in:Academic,Personal,Family,Career',
            'concern'        => 'required|string|min:10|max:1000',
        ]);

        // Duplicate booking check
        $exists = CounselingSession::where('student_id', $user->id)
            ->where('counsellor_id', $data['counsellor_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('scheduled_at', date('Y-m-d', strtotime($data['scheduled_at'])))
            ->exists();

        if ($exists) {
            return back()->withErrors(['scheduled_at' => 'You already have a pending or approved appointment with this counsellor on that date.'])->withInput();
        }

        CounselingSession::create([
            'student_id'    => $user->id,
            'counsellor_id' => $data['counsellor_id'],
            'scheduled_at'  => $data['scheduled_at'],
            'concern_type'  => $data['concern_type'],
            'concern'       => $data['concern'],
            'status'        => 'pending',
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment request submitted successfully.');
    }

    public function show(CounselingSession $appointment)
    {
        $this->authorizeAccess($appointment);
        return view('appointments.show', compact('appointment'));
    }

    public function approve(CounselingSession $appointment)
    {
        $this->authorizeCounsellor($appointment);
        if ($appointment->status !== 'pending') abort(403);

        // Conflict check
        $conflict = CounselingSession::where('counsellor_id', $appointment->counsellor_id)
            ->where('id', '!=', $appointment->id)
            ->where('status', 'approved')
            ->where('scheduled_at', $appointment->scheduled_at)
            ->exists();

        if ($conflict) {
            return back()->with('error', 'Scheduling conflict: another approved appointment exists at this time.');
        }

        $appointment->update(['status' => 'approved']);
        return back()->with('success', 'Appointment approved.');
    }

    public function reject(CounselingSession $appointment)
    {
        $this->authorizeCounsellor($appointment);
        if ($appointment->status !== 'pending') abort(403);
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment rejected.');
    }

    public function reschedule(Request $request, CounselingSession $appointment)
    {
        $this->authorizeCounsellor($appointment);
        if (!in_array($appointment->status, ['pending', 'approved'])) abort(403);

        $data = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:' . now()->addHour()->toDateTimeString()],
        ]);

        $appointment->update(['scheduled_at' => $data['scheduled_at']]);
        return back()->with('success', 'Appointment rescheduled.');
    }

    public function cancel(CounselingSession $appointment)
    {
        $user = Auth::user();
        if ($appointment->student_id !== $user->id) abort(403);
        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Only pending appointments can be cancelled.');
        }
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment cancelled.');
    }

    public function notes(CounselingSession $appointment)
    {
        $this->authorizeCounsellor($appointment);
        if ($appointment->status !== 'approved') abort(403);
        return view('appointments.notes', compact('appointment'));
    }

    public function saveNotes(Request $request, CounselingSession $appointment)
    {
        $this->authorizeCounsellor($appointment);
        if ($appointment->status !== 'approved') abort(403);

        $data = $request->validate([
            'subjective' => 'required|string|max:5000',
            'objective'  => 'nullable|string|max:5000',
            'assessment' => 'required|string|max:5000',
            'plan'       => 'nullable|string|max:5000',
            'notes'      => 'nullable|string|max:5000',
        ]);

        $appointment->update(array_merge($data, ['status' => 'completed']));
        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Session notes saved and appointment marked as completed.');
    }

    protected function authorizeAccess(CounselingSession $appointment): void
    {
        $user = Auth::user();
        if ($user->isAdmin()) return;
        if ($appointment->student_id === $user->id || $appointment->counsellor_id === $user->id) return;
        abort(403);
    }

    protected function authorizeCounsellor(CounselingSession $appointment): void
    {
        $user = Auth::user();
        if ($user->isCounsellor() && $appointment->counsellor_id === $user->id) return;
        if ($user->isAdmin()) return;
        abort(403);
    }
}
