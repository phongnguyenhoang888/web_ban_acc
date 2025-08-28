<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostApiController extends Controller
{
    //
    public function index(){
        return view('/Fe/home');
    }



    public function index_dash(){
        return view('/Admin/Dashcode'); 
    }
}
