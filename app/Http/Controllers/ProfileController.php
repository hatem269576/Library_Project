<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function showMyProfile()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return response()->json([
            'name' => $user->name,
            'phone' => $user->phone,
            'location' => $user->location,
            'image' => $profile?->image,
            'email' => $profile?->email
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $profile = $user->profile;
        $validated_data = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'email' => 'nullable|email|max:255|unique:profiles,email,' . $profile->id
        ]);

        if($request->hasFile('image'))
        {
            $validated_data['image'] = $request->file('image')->store('profiles_photos','public');

            if($profile->image)
            {
                Storage::disk('public')->delete($profile->image);
            }

            $profile->image = $validated_data['image'];
        }

        $profile->fill($validated_data);
        $profile->save();

        return response()->json([
            'message' => 'Profile updated successfully.',
            'profile' => $profile
        ], 200);
    }
}
