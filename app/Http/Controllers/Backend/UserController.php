<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CreateUserRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller {
    use AuthorizesRequests;

    /** Display a listing of the resource. */
    public function index(){
        $this->authorize('viewAny', User::class);
        $users = User::all();
        $title = 'All Users | ' . setting()->site_name;
        return view('Backend.Pages.Users-View', compact('users', 'title'));
    }

    /** Show the form for creating a new resource. */
    public function create(){
        $this->authorize('create', User::class);
        $title = 'User Create | ' . setting()->site_name;
        return view('Backend.Pages.Users-Create-View', compact('title'));
    }

    /** Store a newly created resource in storage. */
    public function store(CreateUserRequest $request){
        $this->authorize('create', User::class);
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

            User::create($validatedData);

            DB::commit();
            return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
        }
        catch (\Exception $e){
            DB::rollBack();
            Log::error('User Creation Failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /** Display the specified resource. */
    public function show(string $id){
        $this->authorize('view', User::class);
        $user = User::findOrFail($id);
        $title = 'User View | ' . setting()->site_name;
        return view('Backend.Pages.Single-User-View', compact('user', 'title'));
    }

    /** Show the form for editing the specified resource. */
    public function edit(string $id){
        $this->authorize('update', User::class);
        $user = User::findOrFail($id);
        $title = 'User Edit | ' . setting()->site_name;
        return view('Backend.Pages.Users-Edit-View', compact('user', 'title'));
    }

    /** Update the specified resource in storage. */
    public function update(UpdateUserRequest $request, string $id){
        try{
            DB::beginTransaction();
            $validatedData = $request->validated();
            $user = User::findOrFail($id);
            $this->authorize('update', User::class);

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

            return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
        }
        catch(\Exception $e){
            DB::rollBack();
            Log::error('User Update Failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /** Remove the specified resource from storage. */
    public function destroy(string $id){
        $this->authorize('delete', User::class);
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
