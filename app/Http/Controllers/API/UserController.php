<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller {
    /* Display a listing of the resource. */
    public function index(){
        $users = User::paginate(10);

        return response()->json(["users" => $users], 200);
    }

    /* Store a newly created resource in storage. */
    public function store(CreateUserRequest $request){
        try{
            DB::beginTransaction();
            $validatedData = $request->validated();

            if($request->hasFile('image')){
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('users', $imageName, 'public');
                $validatedData['image'] = $imageName;
            }
            $validatedData['password'] = bcrypt($validatedData['password']);

            $user = User::create($validatedData);

            DB::commit();

            return response()->json([
                "status"  => true,
                "message" => "User created successfully.",
                "data"    => $user
            ], 201);
        }
        catch (\Exception $e){
            DB::rollBack();
            Log::error('User Creation Failed: ' . $e->getMessage());

            return response()->json(["message" => "Something went wrong. Please try again."], 500);
        }
    }

    /* Display the specified resource. */
    public function show(string $id){
        $user = User::findOrFail($id);

        return response()->json([
            "status" => true,
            "data"   => $user
        ], 200);
    }

    /* Update the specified resource in storage. */
    public function update(UpdateUserRequest $request, string $id){
        try{
            DB::beginTransaction();
            $validatedData = $request->validated();
            $user = User::findOrFail($id);

            if($request->hasFile('image')){
                if ($user->image && Storage::disk('public')->exists('users/' . $user->image)) {
                    Storage::disk('public')->delete('users/' . $user->image);
                }
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image = $image->storeAs('users', $imageName, 'public');
                $validatedData['image'] = $imageName;
            }

            if(!empty($validatedData['password'])){
                $validatedData['password'] = Hash::make($validatedData['password']);
            }
            else{
                unset($validatedData['password']);
            }

            $user->update($validatedData);
            DB::commit();

            return response()->json([
                "status"  => true,
                "message" => "User updated successfully."
            ], 200);
        }
        catch(\Exception $e){
            DB::rollBack();
            Log::error('User Update Failed: ' . $e->getMessage());

            return response()->json(["message" => "Something went wrong. Please try again."], 500);
        }
    }

    /* Remove the specified resource from storage. */
    public function destroy(string $id){
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            "status"  => true,
            "message" => "User deleted successfully."
        ], 200);
    }
}
