<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add_sodu($id)

    {
        //
        $user = User::findOrFail($id);
        return view('/admin/quan-ly_user/themsodu',compact('user'));
    }

  
    public function show(string $id)
    {
        //
    }
    
        public function update_sodu(Request $request, $id)
    {
            // dd($id);
            $sodumoi = $request->input('number_sodu');
            $user = User::findOrFail($id);
            $user->so_du += $sodumoi; // có thể truyền số âm để trừ
            $user->save();
            return back()->with('success', 'Cập nhật số dư thành công!');
            //dd($sodumoi);
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
