<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AudioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'file' => 'nullable|mimes:mp3,wav,ogg|max:102400',
             'reciter' => 'nullable|string|max:255',
             'duration' => ['nullable', 'regex:/^\d{1,2}:\d{2}$/'],
          
        ];
    }
}
