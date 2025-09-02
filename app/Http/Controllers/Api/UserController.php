<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController extends Controller{
   public function show()
    {
        $user =auth()->user();
        return response()->json($user);
    }

    // تحديث البروفايل
    public function update(Request $request)
    {
        $user =auth()->user();
        

        $data = $request->validate([
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'bio'     => 'nullable|string',
            'avatar'  => 'nullable|image|max:2048',
        ]);

        // رفع الصورة لو موجودة
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

       $user->phone=$request->phone??$user->phone;
       $user->address=$request->address??$user->address;
       $user->save();


        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $user,
        ]);
    }}