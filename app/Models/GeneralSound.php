<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GeneralSound extends Model
{
    use HasFactory;

    protected $fillable = [
        'playlist_id',
        'sound_id',
    ];

    public function playlist()
    {
        return $this->belongsTo(GeneralPlaylist::class, 'playlist_id');
    }

    public function sound()
    {
        return $this->belongsTo(Audio::class, 'sound_id');
    }
}