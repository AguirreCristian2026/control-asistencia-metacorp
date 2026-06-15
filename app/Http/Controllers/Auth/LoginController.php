<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Redirigir después del login según el rol
     */
    protected function redirectTo()
    {
        $user = auth()->user();
        
        if ($user->role == 'guardia') {
            return '/guardia/dashboard';
        }
        
        return '/home';
    }

    /**
     * Opcional: Si quieres usar el campo role_redirect del formulario
     */
    protected function authenticated(Request $request, $user)
    {
        // Si viene del formulario con role_redirect, validar que coincida
        if ($request->has('role_redirect')) {
            if ($request->role_redirect == 'admin' && $user->role != 'admin') {
                auth()->logout();
                return redirect()->back()->withErrors(['email' => 'No tienes permisos de administrador']);
            }
            if ($request->role_redirect == 'guardia' && $user->role != 'guardia') {
                auth()->logout();
                return redirect()->back()->withErrors(['email' => 'No tienes permisos de guardia']);
            }
        }
    }
}