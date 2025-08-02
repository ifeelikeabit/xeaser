<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ManageUserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return view('admin.users.index', compact('users'));
    }

    protected function validator(Request $request)
    {
        $request->validate([
            'name' => 'string|required',
            'email' => 'string|required',
            'password' => 'string'
        ]);
    }

    public function create(){
        
        return view('admin.users.create');
    }



    public function store(Request $request)
    {
        $this->validator($request);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);
        return redirect()->route('admin.users.index')->with('success', 'user created');
    }
}
