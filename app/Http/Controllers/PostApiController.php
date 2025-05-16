<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostApiController extends Controller
{
    //
    public function index(){
        return view('/welcome');
    }



    public function index_dash(){
        return view('/Admin/Dashcode'); 
    }
}
