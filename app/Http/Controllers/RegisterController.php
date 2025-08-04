<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function index() {
        return view('register.index' , [
            'title' => 'Register'
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|min:3|max:255|unique:users',
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|min:5|max:255'
        ]);
   
        $validatedData['password'] = bcrypt($validatedData['password']);

        User::create($validatedData);

        // session()->flash('sukses', 'Registrasi Berhasil ! Silahkan Login'); 

        return redirect('/login')->with('sukses', 'Registrasi Berhasil ! Silahkan Login');


    }
    // untuk users itu merupakan table di dalam databse yg mau di isi/tujuan dari resgitrasi yg di buat, kebetulan punya saya table users di database
    // dan untuk setiap rule di tambahi tanda | seperti di atas
}
