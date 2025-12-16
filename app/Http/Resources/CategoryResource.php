<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'       => $this->id,
            'name'  => $this->name,
            'image'       => $this->image ? asset($this->image) : null,  
            'parent_id' => $this->parent_id,
            'children'  => CategoryResource::collection($this->whenLoaded('children')),
            'created_at'=> $this->created_at,

            'audios'    => $this->whenLoaded('audios', function () {
            return $this->audios->map(function ($audio) {
                return [
                    'id'    => $audio->id,
                    'title' => $audio->title,
                     'reciter'=> $audio->reciter ?? null,
                   
                 'file' => $audio->file ? asset($audio->file) : null,
                    'duration'=> $audio->duration ??null,
                ];
            });
        }),
           
        ];
    }
}
