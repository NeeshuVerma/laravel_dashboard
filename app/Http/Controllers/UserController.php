<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
{
    $users = User::paginate(5);
    return view('user.user', compact('users'));
}

//    public function singleuser(string $id)
// {
//     $user = DB::table('users')->where('id', $id)->first();

//     return $user;
// }
}


