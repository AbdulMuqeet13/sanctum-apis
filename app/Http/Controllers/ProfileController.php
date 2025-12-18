<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
class ProfileController extends Controller
{
    /**
     * Update the user's profile including the profile image.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,bmp,gif,svg,webp',
        ]);

    
        if($validator->fails()){
            return response()->json([
                'status' => 1,
                'message' => 'failed',
                'data' => $validator->errors(),
            ]);
        }

        $user = auth()->user(); // Get the authenticated user

        // Handle the profile image upload if provided
        if ($request->hasFile('profile_image')) {

        

            // Store the new image and get its path
            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $imagePath; // Update the user's profile image path
        }

        // Update other profile data

        $user->save();

        return response()->json([
            'status' => 1,
            'message' => 'Profile updated successfully.',
            'data' => [
                'profile_image' => $user->profile_image ? asset('storage/' . $user->profile_image) : null, // Return the profile image URL
            ],
        ]);
    }
}
