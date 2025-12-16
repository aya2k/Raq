<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Playlist;


class PlaylistController extends Controller
{
    public function index()
{
    $userId = auth()->id(); 

    $playlists = Playlist::with('sounds')
        ->where('user_id', $userId)
        ->get();

    return response()->json($playlists);
}


  
   public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'nullable|string|max:255',
        'sounds' => 'array',
     'sounds.*' => 'exists:audios,id',

    ]);

    $playlist = Playlist::create([
        'name' => $data['name'],
        'user_id' => auth()->id(), 
    ]);

    if (!empty($data['sounds'])) {
        $playlist->sounds()->attach($data['sounds']);
    }

    return response()->json([
        'message' => 'Playlist created successfully',
        'playlist' => $playlist->load('sounds')
    ]);
}


    // 🟢 عرض قائمة معينة
    public function show($id)
    {
        $playlist = Playlist::with('sounds')->findOrFail($id);
        return response()->json($playlist);
    }

    // 🟢 تحديث قائمة
    public function update(Request $request, $id)
    {
        $playlist = Playlist::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            // 'sounds' => 'array',
            // 'sounds.*' => 'exists:sounds,id',
        ]);

        $playlist->update($data);

        if (isset($data['sounds'])) {
            $playlist->sounds()->sync($data['sounds']);
        }

        return response()->json(['message' => 'Playlist updated successfully', 'playlist' => $playlist->load('sounds')]);
    }

    // 🟢 حذف قائمة
    public function destroy($id)
    {
        $playlist = Playlist::findOrFail($id);
        $playlist->delete();

        return response()->json(['message' => 'Playlist deleted successfully']);
    }






    public function addSound(Request $request, $playlistId)
{
    $playlist = Playlist::findOrFail($playlistId);

    // نتحقق إن المستخدم هو صاحب البلاي ليست
    if ($playlist->user_id !== auth()->id()) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $data = $request->validate([
        'audio_id' => 'required|exists:audios,id',
    ]);

    // نضيف الصوت لو مش مضاف قبل كده
    if (! $playlist->sounds()->where('sound_id', $data['audio_id'])->exists()) {
        $playlist->sounds()->attach($data['audio_id']);
    }

    return response()->json([
        'message' => 'Sound added successfully 🎵',
        'playlist' => $playlist->load('sounds')
    ]);
}




public function removeSound(Request $request, $playlistId)
{
    $playlist = Playlist::findOrFail($playlistId);

    if ($playlist->user_id !== auth()->id()) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $data = $request->validate([
        'audio_id' => 'required|exists:audios,id',
    ]);

    $playlist->sounds()->detach($data['audio_id']);

    return response()->json([
        'message' => 'Sound removed successfully ❌',
        'playlist' => $playlist->load('sounds')
    ]);
}



}
