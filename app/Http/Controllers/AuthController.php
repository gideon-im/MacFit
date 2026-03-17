<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use App\Models\UserOtp;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request){
        $validated=$request->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:3|max:15',
            'user_image'=>'nullable|string|max:255|mimes:jpeg,jpg,png',
            'role_id'=>'required|integer|exists:roles,id',
            'phoneNumber'=>'nullable|string',
            'gender'=>'nullable|string',
            'dob'=>'nullable|string',
            'gymLocation'=>'nullable|string',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role_id = $validated['role_id'];
        $user->phoneNumber = $validated['phoneNumber'];
        $user->gender = $validated['gender'];
        $user->dob = $validated['dob'];
        $user->gymLocation = $validated['gymLocation'];
        $user->is_active = 1;

        if($request->hasFile('user_image')){
            $filename = $request->file('user_image')->store('users', 'public');
        } else{
            $filename = null;
        }
        $user->user_image = $filename;

         try{
            $user->save();

            $signedUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id'=>$user->id,
                'hash'=>sha1($user->email)
            ]
        );

        //$user->notify(new VerifyEmailNotification($signedUrl));

       // return response()->json([
            //'message'=>'Verification Email resent successfully.'
       // ], 200);

        $token = $user->createToken('auth-token')->plainTextToken;
        return response()->json([
            'message' => 'Registration successful',
            'user' => $user,
            'token'=> $token,
        ], 201);


        }
        catch(\Exception $exception){
            return response()->json([
                'error'=>'Registration Failed',
                'message'=>$exception->getMessage()
            ], 500);
        }
    }

    public function login(Request $request){
        $validated=$request->validate([
            'email'=>'required|email',
            'password'=>'required|string|min:3|max:15',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if(!$user || !Hash::check($validated['password'], $user->password)){
            throw ValidationException::withMessages([
                'error'=>'Invalid Credentials'
            ], 401);
        }

        if(!$user->is_active){
            return response()->json([
                'message'=>'Account is not active. Please Verify your email address.'
            ], 403);
        }

        //$otp = rand(100000, 999999);
        //$expiresAt = now()->addMinutes(5);

        //UserOtp::updateOrCreate([
          //  'user_id'=>$user->id,
            //'otp'=>$otp,
            //'expires_at'=>$expiresAt
        //]);

        //Mail::to($user->email)->send(new OtpMail($otp));
        
        //return response()->json([
        //    'message'=>'OTP Sent to your email. Please verify to complete login',
        //], 201);

        $token = $user->createToken('auth-token')->plainTextToken;
        return response()->json([
            'message' => 'Registration successful',
            'user' => $user,
            'token'=> $token,
        ], 201);

    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json("Logout Successful");

    }

    public function userInfo(){
        // return response()->json(auth()->user());
    }
}