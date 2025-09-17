<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile ;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //
    public function index(){
        $all= Profile::all();
        return response()->json($all);
    }
    public function store(StoreProfileRequest $request){
       $user= Auth::user()->id;
        $validated=$request->validated();
        $validated['user_id']=$user;
        if($request->hasFile('image')){
            $path=$request->file('image')->store('my_photo','local');
            $validated['image']=$path;
        }
       $profile= Profile::create($validated);
        return response()->json([
            'message'=>'created successfully ',
            $profile
        ],201);

    }
    public function update(UpdateProfileRequest $request,Profile $profile){
        
       $profile-> update($request->validated());
        return response()->json(
        ['message'=>'profile updated ']
        );
    }
    public function destroy(Profile $profile){

        $deleted=Profile::destroy($profile);
        if($deleted){
            Storage::delete($profile->image);
        }
    }

}
