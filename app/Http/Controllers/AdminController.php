<?php

namespace App\Http\Controllers;

use App\Models\User;


class AdminController extends Controller
{
    public function index()
    {
        // Fetch all users
        $users = User::all();

        // Pass them to the correct view
        return view('admin.users', compact('users'));
    }
}