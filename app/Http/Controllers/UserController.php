<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->get();
         return view('welcome', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("addUser");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
           'user_name' => 'required|string|max:50',
           'email'     => 'required|email',
           'password'  => 'required|numeric|min:6',
           'salary'    => 'required|numeric|min:0',
           'dob'       => 'required|date|before:today',
        ]);   

     
        User::create([
            'user_name' => $request->user_name,
            'email'     => $request->email,
            'password'  => $request->password, 
            'salary'    => $request->salary,
            'dob'       => $request->dob,
        ]);

        return redirect()->route('user.index')->with('success', 'User created successfully!');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $user = User::find($id);
          return view('show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        return view('edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $request->validate([
           'user_name' => 'required|string|max:50',
           'email'     => 'required|email',
           'password'  => 'required|numeric|min:6',
           'salary'    => 'required|numeric|min:0',
           'dob'       => 'required|date|before:today',
    ]);

    $user = User::findOrFail($id);

    $user->update([              
        'user_name' => $request->user_name,
        'email'     => $request->email,
        'salary'    => $request->salary,
        'dob'       => $request->dob,
         ...($request->filled('password')
            ? ['password' => bcrypt($request->password)]
            : []),
    ]);

    return redirect()->route('user.index')->with('success', 'User updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user.index')->with('success','User data delete successfully!');
    }
}
