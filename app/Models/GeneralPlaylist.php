<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GeneralPlaylist extends Model
{
   use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

   
    public function sounds()
    {
        return $this->belongsToMany(Audio::class, 'general_sounds', 'playlist_id', 'sound_id')
                    ->withTimestamps();
    }
}
