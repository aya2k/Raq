<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    protected $fillable = ['name', 'user_id'];

    public function sounds()
{
    return $this->belongsToMany(Audio::class, 'playlist_sounds', 'playlist_id', 'sound_id');
}


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
