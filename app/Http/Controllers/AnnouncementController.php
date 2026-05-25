<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(20);
        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:5|max:150',
            'body'  => 'required|string|min:10|max:2000',
        ]);

        Announcement::create([
            'title'     => $request->title,
            'body'      => $request->body,
            'is_active' => true,
        ]);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement published.');
    }

    public function deactivate(Announcement $announcement)
    {
        $announcement->update(['is_active' => false]);
        return back()->with('success', 'Announcement deactivated.');
    }

    public function activate(Announcement $announcement)
    {
        $announcement->update(['is_active' => true]);
        return back()->with('success', 'Announcement activated.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }
}
