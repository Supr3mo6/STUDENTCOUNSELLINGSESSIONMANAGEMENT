<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $appointments = CounselingSession::with('counsellor')
            ->where('student_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('history.index', compact('appointments'));
    }

    public function show(CounselingSession $appointment)
    {
        if ($appointment->student_id !== Auth::id()) abort(403);
        return view('history.show', compact('appointment'));
    }
}
