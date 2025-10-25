<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed',
            'role' => 'in:admin,editor,viewer',
             'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('avatars'), $filename);
        $data['avatar'] = $filename;
        } else {
            $data['avatar'] = 'default.png';
        }
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $token = JWTAuth::fromUser($user);
        return response()->json(
        [
        "message" => "User create Successfully",
        'user'=>$user,
        'token'=>$token],
        201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if(!$token = auth('api')->attempt($credentials)){
            throw
            ValidationException::withMessages(
    [
                'email'=>['Invalid credentials']
        ]);
        }

        return response()->json(['token'=>$token,'user'=>auth('api')->user()]);
    }

    public function logout()
    {
        auth('api')->logout();
        return response()->json(['message'=>'Logged out']);
    }

    public function me()
    {
        return response()->json(auth('api')->user());
    }
}
