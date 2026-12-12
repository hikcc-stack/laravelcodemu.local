<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', ['users' => $users]);
    }

    // 1
    public function create()
    {
        return view('user.create');
    }

    // 2
    public function store(Request $request)
    {
        if (!$request->filled('name') || !$request->filled('email') || !$request->filled('password')) {
            return back()->withInput();
        }
        $user = new User;
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('users.index');
    }



}
