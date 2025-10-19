<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClubsController extends Controller
{
    /** Show club creation page */
    public function createPage()
    {
        return view('clubs.create');
    }

    /** Handle club creation */
    public function createAction(Request $request)
    {
        $fields = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'img'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('clubsImage'), $imageName);
            $fields['img'] = 'clubsImage/' . $imageName;
        }

        $fields['user_id'] = Auth::id();
        Club::create($fields);

        return redirect('/')->with('success', 'Club created successfully!');
    }

    /** Show all clubs */
    public function index()
    {
        $clubs = Club::with('user')->get();
        return view('home', compact('clubs'));
    }

    /** Show single club */
    public function show($id)
    {
        $club = Club::with([
            'user',
            'members',
            'announcements' => fn($query) => $query->orderByDesc('created_at'),
        ])->findOrFail($id);

        return view('clubs.show', compact('club'));
    }

    /** Edit club page */
    public function edit($id)
    {
        $club = Club::findOrFail($id);
        return view('clubs.create', compact('club'));
    }

    /** Update club */
    public function update(Request $request, $id)
    {
        $club = Club::findOrFail($id);

        $fields = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'img'         => 'nullable|image|max:2048',
        ]);

        $club->fill($fields);

        if ($request->hasFile('img')) {
            if ($club->img && file_exists(public_path($club->img))) {
                unlink(public_path($club->img));
            }

            $image = $request->file('img');
            $imageName = time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('clubsImage'), $imageName);
            $club->img = 'clubsImage/' . $imageName;
        }

        $club->save();

        return redirect()
            ->route('clubs.show', $club->id)
            ->with('success', 'Club updated successfully!');
    }

    /** Delete club */
    public function destroy($id)
    {
        $club = Club::findOrFail($id);

        if ($club->img && file_exists(public_path($club->img))) {
            unlink(public_path($club->img));
        }

        $club->delete();

        return redirect()
            ->route('home')
            ->with('success', 'Club deleted successfully!');
    }

    /** Join club */
    public function join($id)
    {
        $club = Club::findOrFail($id);

        if (!$club->members()->where('user_id', Auth::id())->exists()) {
            $club->members()->attach(Auth::id());
        }

        return back()->with('success', 'You joined the club!');
    }

    /** Leave club */
    public function leave($id)
    {
        $club = Club::findOrFail($id);
        $club->members()->detach(Auth::id());

        return back()->with('success', 'You left the club.');
    }
}
