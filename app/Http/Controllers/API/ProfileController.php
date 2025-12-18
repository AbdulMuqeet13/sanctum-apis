<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    /**
     * Update the user's profile including the profile image.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request): JsonResponse
    {
        dd($request->all());
        // Validate the incoming request data
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,bmp,gif,svg,webp',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 1,
                'message' => 'Validation failed.',
                'data' => $validator->errors(),
            ],401);
        }

        // Get the authenticated user
        $user = auth()->user();

        // Prepare data to update
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Handle the profile image upload if provided
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            dd($file);
            // Generate a unique filename for the profile image (optional, using UUID)
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Store the image using storeAs to specify the filename explicitly
            Storage::disk('public')->putFileAs('profile_images', $file, $filename);

            // Add the profile image to the update data array
            $updateData['profile_image'] = "profile_images/{$filename}";
        }
    
        // Use the User::update query to update the profile data
        User::where('id', $user->id)->update($updateData);
        dd($updateData);
        // Return the updated profile with the image URL if available
        return response()->json([
            'status' => 1,
            'message' => 'Profile updated successfully.',
            'data' => [
                'name' => $user->name,
                'email' => $user->email,
                'profile_image' => $user->profile_image ? asset('storage/' . $user->profile_image) : null, // Return the image URL
            ],
        ]);
    }
}
