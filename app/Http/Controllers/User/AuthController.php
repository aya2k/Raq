<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'full_name'    => 'required|string|max:255',
            'gender'       => 'nullable|in:male,female', 
            'birth_date'   => 'nullable|date',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:6',
            'phone'        => 'nullable|string|max:20',
            'city'         => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);


         $fileName = null;
        $path = null;
       if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->file('image')->extension();
            $destinationPath = public_path('assets/users/images/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Move the uploaded file
            $request->file('image')->move($destinationPath, $fileName);

            // Store relative path in DB
           $imagePath = 'https://www.programshouse.com/raq/public/assets/users/images/' . $fileName;
        }

        $user = User::create([
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'full_name'    => $request->full_name,
            'gender'       => $request->gender,
            'birth_date'   => $request->birth_date,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'city'         => $request->city,
            'description'  => $request->description,
            'image'        => null,
            'password'     => Hash::make($request->password),
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'user'  => $user,
            'token' => $token
        ], 201);
    }



   public function login(Request $request)
{
    $request->validate([
        'email' => 'required',
        'password'       => 'required',
    ]);

    // جرب تسجيل الدخول بالبريد أو الهاتف
    $login_type = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

    $credentials = [
        $login_type => $request->email,
        'password'  => $request->password,
    ];

    if (! $token = Auth::guard('user_api')->attempt($credentials)) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    Auth::guard('user_api')->user()->update([
        'last_login_at' => now()
    ]);

    return response()->json([
        'token'      => $token,
        'type'       => 'bearer',
        'expires_in' => 1440 * 60,
        'user'       => auth('user_api')->user(),
    ]);
}



    public function me()
    {
        return response()->json(auth('user_api')->user());
    }



    public function update(Request $request)
    {
        $user = Auth::guard('user_api')->user();

        $data = $request->validate([
            'first_name'   => 'nullable|string|max:255',
            'last_name'    => 'nullable|string|max:255',
            'full_name'    => 'nullable|string|max:255',

            'email' => 'nullable|email|unique:users,email,' . $user->id,
           
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'city' => 'nullable|string|max:255',
            'description' => 'nullable|text',
        ]);


       
        if ($request->hasFile('image')) {
        
        if ($user->image) {
            $oldPath = public_path(str_replace('public/', '', $user->image));
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

       
        $fileName = time() . '.' . $request->file('image')->extension();
        $destinationPath = public_path('assets/users/images/');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $request->file('image')->move($destinationPath, $fileName);

       
        $data['image'] = 'https://www.programshouse.com/raq/public/assets/users/images/' . $fileName;
    }


        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }


        $user->update($data);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    public function logout()
    {
        auth('user_api')->logout();
        return response()->json(['message' => 'User logged out']);
    }


    public function updatePassword(Request $request)
{
    $user = Auth::guard('user_api')->user();

    $data = $request->validate([
        'current_password' => 'required|string',
        'new_password'     => 'required|string|min:6|confirmed',
    ]);

  
   if (Hash::check($request->new_password, $user->password)) {
    return response()->json([
        'message' => 'The new password cannot be the same as the current password'
    ], 422);
}


    if (!Hash::check($data['current_password'], $user->password)) {
        return response()->json(['message' => 'Current password is incorrect'], 422);
    }

 
    $user->update([
        'password' => Hash::make($data['new_password']),
    ]);

    return response()->json(['message' => 'Password updated successfully']);
}

}
