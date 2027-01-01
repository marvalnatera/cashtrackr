<?php

/** @var \Tests\TestCase $this */

use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

//test o it 
it('shows the registration screen', function () {
    /** @var \Tests\TestCase $this */
    $response = $this->get(route('register'));

    $response->assertOK();

    $response->assertStatus(200);
    $response->assertSee('Crear Cuenta');
    $response->assertSee('Registrarme');


    $response->assertSeeInOrder([
        'Crear Cuenta',
        'Registrarme'
    ]);
     
});

it('register a new user as unverified and dispatches the registered event ', function (){
    /** @var \Tests\TestCase $this */

    Event::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'Juan perez',
        'email' => 'test@gmail.com',
        'password' => 'Jesus1202**',
        'password_confirmation' => 'Jesus1202**'
    ]);

    $response->assertRedirect(route('verification.notice'));

    $user = User::where('email','test@gmail.com')->first();

    expect($user)->not->toBeNull();
    expect($user->name)->toBe('Juan perez');
    expect($user->email)->toBe('test@gmail.com');
    expect($user->hasVerifiedEmail())->toBeFalse();

    Event::assertDispatched(Registered::class);
});

// validacion de datos de fomulario
it('should validate required fields the request body is empty', function (){
    /** @var \Tests\TestCase $this */

    $response = $this->post(route('register.store'));

    $response->assertSessionHasErrors([
        'name',
        'email',
        'password'
    ]);
    
    $response->assertSessionHasErrors([
        'name' => 'El campo nombre es obligatorio.',
        'email' => 'El campo correo electrónico es obligatorio.',
        'password' => 'El campo contraseña es obligatorio.'
    ]);



});

// verificacion de email duplicado 
it( 'prevents duplicate email addreses' , function (){
    /** @var \Tests\TestCase $this */

    User::factory()->create([
        'email' => 'test@gmail.com'
    ]);

    $response = $this->post(route('register.store'), [
        'name' => 'Juan perez',
        'email' => 'test@gmail.com',
        'password' => 'Jesus1202**',
        'password_confirmation' => 'Jesus1202**'
    ]); 

    $response->assertRedirect();

    $response->assertSessionHasErrors([
        'email' => 'El correo electrónico ya está en uso.'
    ]);

    
});

// verificacion de conformacion de email
it('sends the verification email notification after registration', function (){
    /** @var \Tests\TestCase $this */

    Notification::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'Juan perez',
        'email' => 'test@gmail.com',
        'password' => 'Jesus1202**',
        'password_confirmation' => 'Jesus1202**'
    ]);

    $response->assertRedirect(route('verification.notice'));

    $user = User::where('email','test@gmail.com')->first();
    
    Notification::assertSentTo($user, VerifyEmail::class);
});

// Confirmacion de cuenta
it('verifies the user email from a signed verification link', function(){
    /** @var \Tests\TestCase $this */

    $user = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]
    );

    // Realiza la acion de hacer click en el boton de verificacion
    $response = $this->actingAs($user)->get($verificationUrl);

    // Confirmamos la redireccion
    $response->assertRedirect(route('dashboard'));

    //dd($user);
    // Esperamos que el email este verificado
    expect($user->hasVerifiedEmail())->toBeTrue();

});

it('does not allow an unverified user to access the dashboard', function(){
    /** @var \Tests\TestCase $this */

    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('verification.notice'));
});

it('allows a unverified user to access the dashboard', function(){
    /** @var \Tests\TestCase $this */
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
});