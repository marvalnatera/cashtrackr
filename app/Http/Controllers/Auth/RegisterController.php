<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function store(SignupRequest $request)
    {  
        $data = $request->validated();

        // Se guarda en la base de datos o se realiza alguna otra acción con los datos validados
        // dd($data);

        $user = User::create($data);

        event(new Registered($user));

        Auth::login($user);
 
        return redirect()->route('verification.notice');
    }
}
