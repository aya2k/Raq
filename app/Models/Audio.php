<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audio extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'audios';


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function favoredByUsers()
    {
        return $this->belongsToMany(User::class, 'audio_user_favorites');
    }

    public function playlists()
    {
        return $this->belongsToMany(Playlist::class, 'playlist_sounds', 'sound_id', 'playlist_id');
    }

    public function adminPlaylists()
    {
        return $this->belongsToMany(GeneralPlaylist::class, 'general_sounds', 'sound_id', 'playlist_id')
                    ->withTimestamps();
    }
}
