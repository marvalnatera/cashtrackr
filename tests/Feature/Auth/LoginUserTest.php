<?php

/** @var \Tests\TestCase $this */

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PharIo\Manifest\Email;

uses(RefreshDatabase::class);

// verificar que la pagina de login exista
it('shows the login screen', function(){

    $response = $this->get(route('login'));

    $response->assertOK();

    $response->assertStatus(200);
    $response->assertSee('Iniciar Sesión');

});

// login con usuario verificado
it('logs in a verified user successfully', function(){
    //Crear usuario
    User::factory()->create([
        'email' => 'test@test.com',
        'password' => bcrypt('Jesus1202**'),
        'email_verified_at' => now()
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'test@test.com',
        'password' => 'Jesus1202**',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

});

// login con usuario con credenciales incorectas
it('does not log in with invalid credentials', function(){

    //Crear usuario
    User::factory()->create([
        'email' => 'test@test.com',
        'password' => bcrypt('Jesus1202**')
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'test@test.com',
        'password' => 'incorrect-Jesus1202**',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('error','Credenciales inválidas. Por favor, verifica tu correo electrónico y contraseña.');

    $this->assertGuest();
});

// login con usuario no verificado
it('prevents unverfied user from accessing dashboard', function(){

    //Crear usuario
    User::factory()->unverified()->create([
        'email' => 'test@test.com',
        'password' => bcrypt('Jesus1202**')
    ]);

    // enviando desde login a login.store usuario y clave
    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'test@test.com',
        'password' => 'Jesus1202**',
    ]);

    // Verificar redireccionamiento a dashboard
    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $dashboardResponse = $this->get(route('dashboard'));
    $dashboardResponse->assertRedirect(route('verification.notice'));
});

// 
it('does not allow acces to dashboard if email is not verified', function() {

    $user = User::factory()->create([
        'email_verified_at' => null
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('verification.notice'));
});


it('allow acces to dashboard if email is verified', function() {

    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
});

// usuario no existe
it('fails login if user does not exist', function() {
    $response = $this->from(route('login'))
                     ->post(route('login.store'), [
                        'email' => 'noexiste@dominio.com',
                        'password' => 'Jesus1202**'
                     ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors([
        'email' => 'El correo electrónico no está registrado en nuestra base de datos.'
    ]);

    $this->assertGuest();
});