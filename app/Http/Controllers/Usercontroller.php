<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    public function CreateToken(User $user)
    {
        $userToken = $user -> createToken('User | Api');

    }
}
