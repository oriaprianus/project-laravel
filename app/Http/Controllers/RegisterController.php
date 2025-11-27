<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class RegisterController extends Controller
{
    public function index()
    {
        return view('register.index', [
            'title' => 'Register',
            'active' => 'register'
        ]);
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|max:255',
            'username' => ['required', 'min:3', 'max:255', 'unique:users'],
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|min:5|max:255'
        ]);
        // dibawah ini dignakan untuk mengenkripsi PASSWORD bisa pake bcrypt atau hash, fungsinya sama

        // $validateData['password'] = bcrypt($validateData['password']);
        $validateData['password'] = Hash::make($validateData['password']);

        User::create($validateData);

        // pesan validasi registrasi
        // $request->session()->flash('success', 'Registration successfull! pleace login');  ==> atau bisa ditambahkan di redirect dengan with

        // setelah registrasi langsung pindah kelogin
        return redirect('/login')->with('success', 'Registration successfull! pleace login');
    }
}
