<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    // parent
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // children
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

   
    public function audios()
    {
        return $this->hasMany(Audio::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function questions()
{
    return $this->hasMany(Question::class);
}



}

