<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Override;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    public function redirectToGoogle() {
        return Socialite::driver('google')->redirect();
    }
    
    // ... tus otros métodos ...

public function handleGoogleCallback() 
{
    $googleUser = Socialite::driver('google')->user();
    
    $user = User::updateOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'password' => bcrypt('password_aleatorio'),
    ]);

    Auth::login($user);

    // LLAMADA A LA LÓGICA DE GUARDADO
    $this->guardarDispositivo($user);

    return redirect('/home');
}

protected function authenticated(Request $request, $user)
{
    // LLAMADA A LA LÓGICA DE GUARDADO
    $this->guardarDispositivo($user);
}

// NUEVO MÉTODO CENTRALIZADO
protected function guardarDispositivo($user)
{
    $device = request()->header('User-Agent');
    $user->userDevices()->create(['device' => $device]);
}
}
