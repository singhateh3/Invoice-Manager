<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use AuthSession;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        Gate::authorize('manage-users');
        return UserResource::collection(
        User::query()->orderBy('id', 'desc')->paginate(10)
        );
    }

    public function store(RegisterUserRequest $request){
        $user = User::create($request->validated());
        return response()->json(['message'=> 'User Registered successfully','user'=>new UserResource($user)]);
    }

    public function show(User $user){
        Gate::authorize('manage-users');
        return response()->json(['message'=> 'success', 'user'=>new UserResource($user->load(['roles', 'permissions']))]);
    }

    public function update(User $user, UpdateUserRequest $request){
        Gate::authorize('manage-users');
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $user->update($data);
        return response()->json(['message'=>'success', 'user'=>$user]);
    }

    public function destroy(User $user){
        $user->delete();
        return response()->json(['message'=>'success']);
    }

}
