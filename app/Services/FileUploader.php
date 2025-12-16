<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploader
{
    /**
     * Handle file upload (image, pdf, etc.)
     */
    public static function upload(Request $request, string $fieldName, string $folder, string $disk = 'public')
    {
        if (!$request->hasFile($fieldName)) {
            return null;
        }

      
        $fileName = time() . '.' . $request->file($fieldName)->extension();

       
        $path = $request->file($fieldName)->storeAs($folder, $fileName, $disk);

        return $path; 
    }
    // Initialize $fileName variable

}
