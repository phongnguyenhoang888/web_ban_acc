<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
 
    public function user_main()
    {
        //
         $users = User::select('id', 'name', 'email', 'role', 'created_at')
                     ->paginate(10);
        //dd($users);
         return response()->json([
            
            'message' => 'Danh sách người dùng',
            'data' => $users
        ]);
        
    }   //
}
