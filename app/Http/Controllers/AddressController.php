<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storerequest;
use Illuminate\Http\Request;
use App\Models\User;

class AddressController extends Controller
{
    //
    public function HasSearch(Storerequest $request)
    {
        $users = User::has('posts')->get();
        $users = User::has('posts')->has('comments')->get();
        $users = User::has('posts','>','2')->get();
        $users = User::has('posts')->has('comments')->get();
        $users = User::doesntHave('posts')->get();
        $users = User::has('posts.comments')->get();
        $users = User::whereHas('posts', function($query){
            return $query->where('is_active',1);
        })->get();  

    }
}
