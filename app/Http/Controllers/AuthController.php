<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{

    public function createRegPage()
    {
        return view('auth.screens.reg');
    }
public function createLoginPage()
    {
        return view('auth.screens.log');
    }

   public function create(Request $request)
{
    $validator = Validator::make($request->all(), [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone_number' => 'required|string|max:20',
        'username' => 'required|string|unique:users,username|max:255',
        'password' => 'required|string|min:8|confirmed',
        'country' => 'required|string|max:255',
        'contact_address' => 'required|string|max:500',
        'front_image' => 'image|mimes:jpeg,png,jpg|max:2048',
        'back_image' => 'image|mimes:jpeg,png,jpg|max:2048'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 422,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $frontImagePath = null;
        $backImagePath = null;

        $uploadPath = public_path('uploads/documents');

        // Ensure the upload directory exists
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Handle front image upload
        if ($request->hasFile('front_image')) {
            $frontImage = $request->file('front_image');
            $frontImageName = time() . '_front_' . Str::random(10) . '.' . $frontImage->getClientOriginalExtension();
            $frontImage->move($uploadPath, $frontImageName);
            $frontImagePath = 'uploads/documents/' . $frontImageName;
        }

        // Handle back image upload
        if ($request->hasFile('back_image')) {
            $backImage = $request->file('back_image');
            $backImageName = time() . '_back_' . Str::random(10) . '.' . $backImage->getClientOriginalExtension();
            $backImage->move($uploadPath, $backImageName);
            $backImagePath = 'uploads/documents/' . $backImageName;
        }

        // Create user
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'country' => $request->country,
            'contact_address' => $request->contact_address,
            'front_image' => $frontImagePath,
            'back_image' => $backImagePath,
            'role' => 'user',
            'access_pass' => $request->password,
            'unique_id'=>"QRT".rand(000,999)
        ]);

        return response()->json([
            'status' => 201,
            'message' => 'Registration successful, you will receive an email that your account has been verified',
        ], 201);
 return redirect('/sign-in');
    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'Registration failed',
            // 'error' => $e->getMessage() // Uncomment for debugging
        ], 500);
    }
}


    public function verifyUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'otp' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::find($request->user_id);

            if (!$user) {
                return response()->json([
                    'status' => 404,
                    'message' => 'User not found'
                ], 404);
            }

            if ($user->otp !== $request->otp) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Invalid OTP'
                ], 400);
            }

            // if ($user->otp_expires_at < now()) {
            //     return response()->json([
            //         'status' => 400,
            //         'message' => 'OTP has expired'
            //     ], 400);
            // }

            $user->update([
                // 'otp_verified' => true,
                // 'otp' => null,
                // 'otp_expires_at' => null,
                'email_verified_at' => now()
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'OTP verified successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'OTP verification failed',
                // 'error' => $e->getMessage()
            ], 500);
        }
    }

public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|string|min:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 422,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Check password first to avoid timing attacks
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 401,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Check if user is verified
        if (!$user->isVerified) {
            return response()->json([
                'status' => 403,
                'message' => 'Please wait while your account is being verified',
                'user_id' => $user->id
            ], 403);
        }

        // Check if user is blocked
        if ($user->isBlocked) {
            return response()->json([
                'status' => 403,
                'message' => 'Your account has been suspended. Please contact support.',
                'user_id' => $user->id
            ], 403);
        }





        // Login the user
        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();

       
        // Log successful login
        Log::info("User {$user->id} logged in successfully", [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Login successful',
             'user'=>$user

        ], 200);

    } catch (\Exception $e) {
        // Log the error for debugging
        Log::error('Login error: ' . $e->getMessage(), [
            'email' => $request->email,
        ]);

        return response()->json([
            'status' => 500,
            'message' => 'Login failed. Please try again.',
        
            // 'error' => app()->environment('local') ? $e->getMessage() : null
        ], 500);
    }
}

   public function updateProfile(Request $request)
    {
        try {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username,' . Auth::id(),
                'phone_number' => 'required|string|max:20',
                'contact_address' => 'required|string|max:500',
                'password' => 'nullable|string|min:8|confirmed',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();

            // Update user data
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->username = $request->username;
            $user->phone_number = $request->phone_number;
            $user->contact_address = $request->contact_address;

            // Update password if provided
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating profile.',
                // 'error' => $e->getMessage()
            ], 500);
        }
    }


public function forgetPwdPage(){
    return view('auth.screens.forget_pwd');
}


 public function forgotPassword(Request $request)
{
    try {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.exists' => 'No account found with this email address.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        // Check if user exists and is active
        if (!$user) {
            return response()->json([
                'status' => 404,
                'message' => 'No account found with this email address.'
            ], 404);
        }

        // Check rate limiting (prevent spam) using DB facade
        $recentRequest = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('created_at', '>', Carbon::now()->subMinutes(2))
            ->first();

        if ($recentRequest) {
            return response()->json([
                'status' => 429,
                'message' => 'Please wait 2 minutes before requesting another reset link.'
            ], 429);
        }

        // Generate reset token
        $token = Str::random(64);

        // Delete any existing password reset tokens for this email
        DB::table('password_resets')->where('email', $request->email)->delete();

        // Create new password reset token using DB facade
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => Hash::make($token), 
            'created_at' => Carbon::now()
        ]);

        // Create reset URL
        $resetUrl = url('/reset-password?token=' . $token . '&email=' . urlencode($request->email));

        // Send email
        Mail::to($user->email)->send(new ResetPasswordMail($user, $resetUrl, $token));

        return response()->json([
            'status' => 200,
            'message' => 'Password reset link has been sent to your email address. Please check your inbox (and spam folder).'
        ]);

    } catch (\Exception $e) {
        \Log::error('Forgot Password Error: ' . $e->getMessage());

        return response()->json([
            'status' => 500,
            'message' => 'Failed to send reset link. Please try again later.'
        ], 500);
    }
}
    /**
     * Show reset password form
     */
public function showResetPasswordForm(Request $request)
{
    $token = $request->query('token');
    $email = $request->query('email');

    // Validate token and email
    if (!$token || !$email) {
        return redirect('/sign-in')->with('error', 'Invalid reset link.');
    }

    // Check if token exists and is not expired using DB facade
    $passwordReset = DB::table('password_resets')
        ->where('email', $email)
        ->where('created_at', '>', Carbon::now()->subHours(24))
        ->first();

    if (!$passwordReset) {
        return redirect('/sign-in')->with('error', 'Reset link has expired or is invalid.');
    }

    // Verify the token matches (since we hashed it when storing)
    if (!Hash::check($token, $passwordReset->token)) {
        return redirect('/sign-in')->with('error', 'Invalid reset token.');
    }

    return view('auth.screens.reset-pwd', compact('token', 'email'));
}

    /**
     * Handle password reset
     */
public function resetPassword(Request $request)
{
    try {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'token.required' => 'Reset token is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.exists' => 'No account found with this email address.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password_confirmation.required' => 'Password confirmation is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if token exists and is not expired using DB facade
        $passwordReset = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('created_at', '>', Carbon::now()->subHours(24))
            ->first();

        if (!$passwordReset) {
            return response()->json([
                'status' => 400,
                'message' => 'Reset link has expired or is invalid.'
            ], 400);
        }

        if (!Hash::check($request->token, $passwordReset->token)) {
            return response()->json([
                'status' => 400,
                'message' => 'Invalid reset token.'
            ], 400);
        }

        // Find user and update password
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 404,
                'message' => 'User not found.'
            ], 404);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        
        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Password has been reset successfully. You can now login with your new password.'
        ]);

    } catch (\Exception $e) {
        \Log::error('Reset Password Error: ' . $e->getMessage());

        return response()->json([
            'status' => 500,
            'message' => 'Failed to reset password. Please try again later.'
        ], 500);
    }
}
public function logout(Request $request)
{
    try {
        Auth::logout(); // Log out the user

        $request->session()->invalidate();
        $request->session()->regenerateToken(); 

        return redirect('/sign-in')->with('status', 'Logged out successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Logout failed. Please try again.');
    }
}

public function uploadDocuments(Request $request)
{
    try {
        
        $request->validate([
            'front_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'back_image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $frontImagePath = null;
        $backImagePath = null;
        $uploadPath = public_path('uploads/documents');
        
        // Ensure the upload directory exists
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Handle front image upload
        if ($request->hasFile('front_image')) {
            $frontImage = $request->file('front_image');
            $frontImageName = time() . '_front_' . Str::random(10) . '.' . $frontImage->getClientOriginalExtension();
            $frontImage->move($uploadPath, $frontImageName);
            $frontImagePath = 'uploads/documents/' . $frontImageName;
        }

        // Handle back image upload
        if ($request->hasFile('back_image')) {
            $backImage = $request->file('back_image');
            $backImageName = time() . '_back_' . Str::random(10) . '.' . $backImage->getClientOriginalExtension();
            $backImage->move($uploadPath, $backImageName);
            $backImagePath = 'uploads/documents/' . $backImageName;
        }

      
        $user = auth()->user(); 
        $user->update([
            'front_image' => $frontImagePath,
            'back_image' => $backImagePath,
            'document_status' => 'pending', 
            'documents_uploaded_at' => now() 
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Documents uploaded successfully!',
            'data' => [
                'front_image' => $frontImagePath,
                'back_image' => $backImagePath
            ]
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while uploading documents',
            // 'error' => $e->getMessage()
        ], 500);
    }
}
}
