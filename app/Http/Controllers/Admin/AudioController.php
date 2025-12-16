<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AudioRequest;
use App\Models\Audio;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class AudioController extends Controller
{
    public function index()
    {
        $audios = Audio::with('category')->whereNull('user_id')->get();
        return view('admin.audios.index', compact('audios'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.audios.create', compact('categories'));
    }

    public function store(AudioRequest $request)
    {
        $data = $request->validated();

        // [$minutes, $seconds] = explode(':', $request->duration);
        // $durationInSeconds = ($minutes * 60) + $seconds;


        $data['duration'] = null;

        if ($request->hasFile('file')) {
            // Generate a unique filename
            $fileName = time() . '.' . $request->file('file')->extension();

            // Define destination path
            $destinationPath = 'assets/categories/audios/';

            // Create directory if not exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Move uploaded file
            $request->file('file')->move($destinationPath, $fileName);

            // Save relative path to DB
            $data['file'] = $destinationPath . $fileName;
        }




        Audio::create($data);

        return redirect()
            ->route('admin.audios.index')
            ->with('success', 'Audio created successfully');
    }

    public function show(Audio $audio)
    {
        return $audio->load('category');
        return view('admin.audios.show', compact('audio'));
    }

    public function edit(Audio $audio)
    {
        $categories = Category::all();
        return view('admin.audios.edit', compact('audio', 'categories'));
    }

    public function update(AudioRequest $request, Audio $audio)
{
    $data = $request->validated();

    // duration not used currently
    $data['duration'] = null;

    if ($request->hasFile('file')) {
        // حذف الملف القديم إن وجد
        if ($audio->file && file_exists($audio->file)) {
            unlink($audio->file);
        }

        // إنشاء اسم جديد للملف
        $fileName = time() . '.' . $request->file('file')->extension();

        // نفس المسار المستخدم في store
        $destinationPath = 'assets/categories/audios/';

        // إنشاء المجلد إن لم يكن موجودًا
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // نقل الملف الجديد
        $request->file('file')->move($destinationPath, $fileName);

        // حفظ المسار في قاعدة البيانات
        $data['file'] = $destinationPath . $fileName;
    }

    $audio->update($data);

    return redirect()->route('admin.audios.index')
        ->with('success', 'تم تحديث الملف الصوتي بنجاح');
}


    public function destroy(Audio $audio)
    {
        if ($audio->file) {
            Storage::disk('public')->delete($audio->file);
        }
        $audio->delete();

        return redirect()->route('admin.audios.index')
            ->with('success', 'Audio deleted successfully');
    }

    public function usersAudioes()
    {

        $audios = Audio::with('user')->whereNotNull('user_id')->latest()->get();

        return view('admin.audios.users', compact('audios'));
    }
}
