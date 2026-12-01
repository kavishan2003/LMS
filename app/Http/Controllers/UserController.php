<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function index()
    {
        $Users = User::all();

        return view('pages.users', [
            'Users' => $Users,
        ]);
    }

    public function show()
    {
        return view('pages.profile');

    }
}
