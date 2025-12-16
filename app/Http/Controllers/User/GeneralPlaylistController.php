<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralPlaylist;

class GeneralPlaylistController extends Controller
{
    public function index()
    {
        $playlists = GeneralPlaylist::with('sounds')->get();
        return response()->json($playlists);
    }

    public function show($id)
    {
        $playlist = GeneralPlaylist::with('sounds')->findOrFail($id);
        return response()->json($playlist);
    }
}
