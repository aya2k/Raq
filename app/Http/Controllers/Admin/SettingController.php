<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;


class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first();
       return view('settings.edit', compact('setting'));       
    }



    public function update(Request $request)
    {
       $setting = Setting::firstOrCreate([], []);

        $data = $request->validate([
            'logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'phone1' => 'nullable|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'telegram' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'about_app' => 'nullable|string',
            'values' => 'nullable|string',

        ]);

        $fileName = null;

        if ($request->hasFile('logo')) {
           
            $fileName = time() . '.' . $request->file('logo')->extension();
        
           
            $destinationPath = 'assets/settings/logo/' ;
        
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
        
          
            $request->file('logo')->move($destinationPath, $fileName);
        
            $data['logo'] = $destinationPath . $fileName;
        }

        

        $setting->update($data);

      return redirect()
        ->route('admin.settings.edit')
        ->with('success', 'تم حفظ التعديلات بنجاح!');
  

       
    }




    public function contact()
    {
        $settings = Setting::first(); 
        
        return response()->json([
            'phone1'     => 012444,
            'phone2'     => $settings->phone2 ??null,
            'email'      => $settings->email ??null,
            'location'   => $settings->location ??null,
            'facebook'   => $settings->facebook ??null,
            'instagram'  => $settings->instagram ??null,
            'twitter'    => $settings->twitter??null,
            'youtube'    => $settings->youtube??null,
            'telegram'   => $settings->telegram??null,
            'tiktok'     => $settings->tiktok??null,
            'about_app'  => $settings->about_app??null,
           'logo' => $settings->logo ? asset($settings->logo) : null,

             
            'values'     => $settings->values ??null,
        ]);
    }
}
