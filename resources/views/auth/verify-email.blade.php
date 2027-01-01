@extends('layouts.auth')

@section('title')
    Confirma tu cuenta
@endsection

@section('auth-content')
    <p class="mt-5 text-lg"> Tu cuenta ha sido creada. Por favor, confirma tu dirección de correo electrónico. </p>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-14 space-y-5" novalidate>
        <input 
            type="submit" 
            value='Reenviar Correo de Confirmación'
            class="bg-amber-500 w-full text-center mt-5 py-2 uppercase font-bold cursor-pointer"
            value=" Renviar correo de verificacion" 
        />
    </form>

@endsection