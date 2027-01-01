<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignInRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function store(SignInRequest $request)
    {
        // Validar los datos de inicio de sesión
        $data = $request->validated();

        // validar si el usuario existe y la contraseña es correcta
        if (!Auth::attempt($data, true)) {
            return back()->with('error', 'Credenciales inválidas. Por favor, verifica tu correo electrónico y contraseña.');
        }

        // dd($data); // Aquí puedes realizar la lógica de inicio de sesión, como autenticar al usuario

        // Redirigir al usuario a la página deseada después del inicio de sesión
        return redirect()->route('dashboard');
    }
}
