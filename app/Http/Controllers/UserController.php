<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
public function register(Request $request){
   $request->validate(
      [
         'name'=>'required|string|max:255',
         'email'=>'required|email|max:255|unique:users,email',
         'password'=>'required|string|min:8|confirmed'
      ]
      );
      $user=User::create([
         'name'=>$request->name,
         'email'=>$request->email,
         'password'=>Hash::make($request->password)
      ]);
      return response()->json([
         'message'=>'the user regesterd ,welcome to our family',
         'user_info'=> $user
      ],201);

}
public function login(Request $request){
  
   $request->validate([
      'email'=>'required|email',
      'password'=>'required|string'
   ]);
   if(!Auth::attempt($request->only('email','password')))
   return response()->json(['message'=>'invalid email or password'],401);
   $user=User::where('email',$request->email)->firstorfail();
   $name=$user->name;
   $token=$user->createToken('auth_token')->plainTextToken;
   return response()->json(["welcome $name, loged in successfully ",'token'=>$token],200);



}
public function logout(Request $request){

   $request->user()->currentAccessToken->delete();
   return  response()->json(['message'=>'user logged out successfully']);

}










 public function get_profile($id){
  //  $profile=Profile::where('user_id',$id)->get();
    $profile=User::find($id)->profile;
    return response()->json($profile);
    
    
 }
 public function user_get_tasks($id){
   $tasks=User::findOrfail($id)->tasks;
   return response()->json($tasks);
}
/*$request->validate(
      [
         'name'=>'required|string|max:255',
         'email'=>'required|email|max:255|unique:users,email',
         'password'=>'required|string|min:8|confirmed'
      ]
      );
      $user=User::create([
         'name'=>$request->name,
         'email'=>$request->email,
         'password'=>Hash::make($request->password)
      ]);
      return response()->json([
         'message'=>'the user regesterd ,welcome to our family',
         'user_info'=> $user
      ],201); */
}
