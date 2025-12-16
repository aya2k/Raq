<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Audio;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;


class AudioController extends Controller
{
    public function index(Category $category)
    {
        $audios = $category->audios()->get();

        return response()->json([
            'category' => $category->name,
            'audios'   => $audios->map(function ($audio) {
                return [
                    'id'       => $audio->id,
                    'title'    => $audio->title,
                    'reciter'  => $audio->reciter,
                    'duration' => $audio->duration,
                    'file'     => url('storage/' . $audio->file_path),
                ];
            })
        ]);
    }



    public function store(Request $request)
{
    $request->validate([
        'file'  => 'required|file',
        'title' => 'nullable|string|max:255',
    ]);

    $user = Auth::user();

    // limit to 5 audios per user
    $audioCount = Audio::where('user_id', $user->id)->count();
    if ($audioCount >= 5) {
        return response()->json([
            'message' => 'عذرا لا يمكنك رفع أكثر من 5 ملفات صوتية.'
        ], 403);
    }

    $path = null;

    if ($request->hasFile('file')) {
        // generate unique name
        $fileName = time() . '.' . $request->file('file')->extension();
        $destinationPath = public_path('assets/audioes/');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // move file
        $request->file('file')->move($destinationPath, $fileName);

        // relative path to save in DB
        $path = 'public/assets/audioes/' . $fileName;
    }

    // save to DB
    $audio = Audio::create([
        'user_id' => $user->id,
        'title'   => $request->title,
        'file'    => $path,
    ]);

    // prepare response
    $audioData = [
        'id'         => $audio->id,
        'user_id'    => $audio->user_id,
        'title'      => $audio->title,
        'file'       => $audio->file ? asset($audio->file) : null, // full URL here
        'created_at' => $audio->created_at,
        'updated_at' => $audio->updated_at,
    ];

    return response()->json([
        'message' => 'تم رفع الملف الصوتي بنجاح.',
        'data'    => $audioData,
    ]);
}




    public function myaudios(Request $request)
    {
        $audios = Audio::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => $audios,
        ]);
    }


    public function playAudio($id)
    {
        $payment = Payment::where('user_id', auth()->id())
            ->where('audio_id', $id)
            ->where('repeats', '>', 0)
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'لا توجد صلاحية لتشغيل هذا المقطع'], 403);
        }


        $payment->decrement('repeats');

        return response()->json([
            'message' => 'تم تشغيل المقطع',
            'repeats_left' => $payment->repeats
        ]);
    }


    public function toggleFavorite(Request $request, Audio $audio)
    {
        $user = $request->user();

        if ($user->favoriteAudios()->where('audio_id', $audio->id)->exists()) {
            $user->favoriteAudios()->detach($audio->id);
            $status = 'removed';
        } else {
            $user->favoriteAudios()->attach($audio->id);
            $status = 'added';
        }

        return response()->json([
            'status' => $status,
            'audio_id' => $audio->id,
        ]);
    }


    public function favorites(Request $request)
    {
        $audios = $request->user()->favoriteAudios()->get();

        return response()->json([
            'favorites' => $audios->map(function ($audio) {
                return [
                    'id'       => $audio->id,
                    'title'    => $audio->title,
                    'reciter'  => $audio->reciter,
                    'duration' => $audio->duration,
                    'file'     => $audio->file ? asset($audio->file) : null,
                ];
            })
        ]);
    }


    public function destroy($id)
{
    $audio = Audio::findOrFail($id);

    // تأكد أن المستخدم هو صاحب الملف
    if ($audio->user_id !== auth()->id()) {
        return response()->json([
            'message' => 'غير مسموح لك بحذف هذا الملف.'
        ], 403);
    }

    // حذف الملف من السيرفر
    if ($audio->file && file_exists(public_path(str_replace('public/', '', $audio->file)))) {
        unlink(public_path(str_replace('public/', '', $audio->file)));
    }

    // حذف من قاعدة البيانات
    $audio->delete();

    return response()->json([
        'message' => 'تم حذف الملف الصوتي بنجاح.'
    ]);
}


}
