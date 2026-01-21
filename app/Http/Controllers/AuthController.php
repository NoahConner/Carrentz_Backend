<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'last_name' => 'required',
            // 'role' => 'required',
            'password' => 'required|string|min:6',
            // 'confirm_password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 403);
        }

        try {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'role' => 'User',
                'password' => Hash::make($request->password),
            ]);

            return response()->json(['message' => 'User registered successfully', 'user' => $user], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            $user = User::where('email', $request->input('email'))->first();

            if (!$user) {
                return response()->json(['error' => 'Email not found'], 404);
            }

            if (auth()->attempt($request->only(['email', 'password']))) {
                $user = auth()->user();

                // if ($user->role !== $request->input('role')) {
                //     return response()->json(['error' => 'Unauthorized: Role access denied.'], 403);
                // }

                $token = $user->createToken('passport_token')->accessToken;

                return response()->json([
                    'message' => 'Successfully logged in',
                    'token' => $token,
                    'user' => $user
                ], 200);
            }

            return response()->json([
                'success' => false,
                'error' => 'Invalid email or password.'
            ], 401);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function getUserProfile()
    {
        try {
            $user = Auth::user();
            return response()->json(['user' => $user], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fileUpload(Request $request)
    {
        // Validate the uploaded files
        $request->validate([
            'images.*' => 'required|file|mimes:jpg,png,pdf,docx|max:10240', // Allow image files (max 10MB)
        ]);
    
        $fileUrls = [];
    
        foreach ($request->file('images') as $file) {
            $path = $file->store('uploads', 'public'); // Store the file in the 'public' directory
            $url = Storage::url($path); // Generate the URL for the stored file
    
            $fileUrls[] = [
                'storageLink' => $path,
                'fullUrl' => url($url), // Full URL to access the file
            ];
        }
    
        return response()->json([
            'message' => 'Files uploaded successfully!',
            'files' => $fileUrls,
        ]);
    }
    


    public function roleUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required', 
        ]);

        $user = User::find($request->id);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $user->role = 'vendor';
        $user->save();

        return response()->json(['message' => 'Role updated successfully', 'user' => $user], 200);
    }


  
    
    
    
}
