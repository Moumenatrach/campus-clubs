<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function createPage($id)
    {
        $club = Club::findOrFail($id);
        return view('announcements.create', compact('club'));
    }

    public function createAction(Request $request, $id)
    {
        $fields = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $fields['club_id'] = $id;

        Announcement::create($fields);

        return redirect()
            ->route('clubs.show', $id)
            ->with('success', 'Announcement added successfully!');
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $club = $announcement->club;

        if (Auth::id() !== $club->user_id) {
            return redirect()
                ->back()
                ->with('error', 'You are not authorized to delete this announcement.');
        }

        $announcement->delete();

        return redirect()
            ->back()
            ->with('success', 'Announcement deleted successfully!');
    }
}
