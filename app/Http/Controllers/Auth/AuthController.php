<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use Auth;
use Illuminate\Http\Request;
use Illuminate\View\Factory;
use Illuminate\Auth\AuthManager;
use App\Actions\Auth\RegisterUser;
use Illuminate\Routing\Redirector;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\RegisterRequest;
use Illuminate\Contracts\Routing\UrlGenerator;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthManager $auth,
        private readonly Redirector $redirector,
        private readonly UrlGenerator $url,
        private readonly Factory $view)
    {
    }

    public function showLoginForm()
    {
        return $this->view->make('auth.login');
    }

    public function showRegistrationForm()
    {
        return $this->view->make('auth.register');
    }

    public function login(LoginRequest $request)
    {
        /* Authentication Logic */
        if ($this->auth->attempt($request->only('email', 'password'), $request->boolean('remember'))) {

            $request->session()->regenerate();

            return $this->redirector->intended(route('dashboard', absolute: false));
        }

        // return back()->withInput()->withErrors(['email' => 'These credentials do not match our records']);
        return $this->redirector->back()
            ->withErrors(['email' => 'These credentials do not match our records'])
            ->withInput($request->except('password'));
    }

    public function register(RegisterRequest $request, RegisterUser $registerUser): RedirectResponse
    {
        $user = $registerUser->handle($request->validated());

        $this->auth->login($user); // Auth::login($user);

        return $this->redirector->intended($this->url->route('dashboard', absolute: false));

    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();  // new crsf token

        return $this->redirector->to('/');

    }
}
