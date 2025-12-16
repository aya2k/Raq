<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sound extends Model
{
    protected $fillable = ['playlist_id', 'sound_id'];

    public function playlist()
    {
        return $this->belongsTo(Playlist::class);
    }

    public function sound()
    {
        return $this->belongsTo(Sound::class);
    }
}
