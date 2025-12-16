<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralPlaylist;
use App\Models\Audio;
use Illuminate\Http\Request;

class GeneralPlaylistController extends Controller
{
    public function index()
    {
        $playlists = GeneralPlaylist::withCount('sounds')->get();
        return view('admin.general_playlists.index', compact('playlists'));
    }

    public function create()
    {
        $sounds = Audio::all();
        return view('admin.general_playlists.create', compact('sounds'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'sound_ids'   => 'array',
        ]);

        $playlist = GeneralPlaylist::create($data);

        if (!empty($data['sound_ids'])) {
            $playlist->sounds()->sync($data['sound_ids']);
        }

        return redirect()->route('admin.general-playlists.index')->with('success', 'Playlist created successfully');
    }

    public function edit(GeneralPlaylist $general_playlist)
    {
        $sounds = Audio::all();
        $selected = $general_playlist->sounds->pluck('id')->toArray();
        return view('admin.general_playlists.edit', compact('general_playlist', 'sounds', 'selected'));
    }

    public function update(Request $request, GeneralPlaylist $general_playlist)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'sound_ids'   => 'array',
        ]);

        $general_playlist->update($data);
        $general_playlist->sounds()->sync($data['sound_ids'] ?? []);

        return redirect()->route('admin.general-playlists.index')->with('success', 'Playlist updated successfully');
    }

    public function destroy(GeneralPlaylist $general_playlist)
    {
        $general_playlist->delete();
        return back()->with('success', 'Playlist deleted successfully');
    }

    public function show($id)
{
    $playlist = GeneralPlaylist::with('sounds')->findOrFail($id);

    return view('admin.general_playlists.show', compact('playlist'));
}

}

