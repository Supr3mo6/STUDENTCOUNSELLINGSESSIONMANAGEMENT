<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CounselingSession;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $announcements = Announcement::active()->get();

        if ($user->isAdmin()) {
            $stats = [
                'students'   => User::where('role', 'student')->count(),
                'counsellors'=> User::where('role', 'counsellor')->count(),
                'total'      => CounselingSession::count(),
                'pending'    => CounselingSession::where('status', 'pending')->count(),
                'approved'   => CounselingSession::where('status', 'approved')->count(),
                'completed'  => CounselingSession::where('status', 'completed')->count(),
                'cancelled'  => CounselingSession::where('status', 'cancelled')->count(),
            ];
            $recent = CounselingSession::with(['student', 'counsellor'])
                ->latest()->limit(5)->get();

            // Fixed months: May to November 2026
            $monthlyData = [];
            $monthLabels = [];
            $cumulative = [];
            $runningTotal = 0;
            $fixedMonths = [
                ['year' => 2026, 'month' => 5,  'label' => 'May 2026'],
                ['year' => 2026, 'month' => 6,  'label' => 'Jun 2026'],
                ['year' => 2026, 'month' => 7,  'label' => 'Jul 2026'],
                ['year' => 2026, 'month' => 8,  'label' => 'Aug 2026'],
                ['year' => 2026, 'month' => 9,  'label' => 'Sep 2026'],
                ['year' => 2026, 'month' => 10, 'label' => 'Oct 2026'],
                ['year' => 2026, 'month' => 11, 'label' => 'Nov 2026'],
            ];
            foreach ($fixedMonths as $m) {
                $count = CounselingSession::whereYear('scheduled_at', $m['year'])
                    ->whereMonth('scheduled_at', $m['month'])
                    ->count();
                $monthLabels[] = $m['label'];
                $monthlyData[] = $count;
                $runningTotal += $count;
                $cumulative[] = $runningTotal;
            }

            return view('dashboard.admin', compact('stats', 'recent', 'announcements', 'monthlyData', 'monthLabels', 'cumulative'));
        }

        if ($user->isCounsellor()) {
            $today = CounselingSession::where('counsellor_id', $user->id)
                ->whereDate('scheduled_at', today())->count();
            $pending = CounselingSession::where('counsellor_id', $user->id)
                ->where('status', 'pending')->count();
            $upcoming = CounselingSession::with('student')
                ->where('counsellor_id', $user->id)
                ->where('status', 'approved')
                ->where('scheduled_at', '>=', now())
                ->where('scheduled_at', '<=', now()->addDays(7))
                ->orderBy('scheduled_at')->get();
            return view('dashboard.counsellor', compact('today', 'pending', 'upcoming', 'announcements'));
        }

        // Student
        $latestSession = CounselingSession::where('student_id', $user->id)
            ->latest()->first();
        $nextSession = CounselingSession::where('student_id', $user->id)
            ->where('status', 'approved')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')->first();
        $counts = CounselingSession::where('student_id', $user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');
        return view('dashboard.student', compact('latestSession', 'nextSession', 'counts', 'announcements'));
    }
}
