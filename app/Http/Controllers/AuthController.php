<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class AuthController
{
    public function show()
    {
        if (!empty($_SESSION['user'])) return redirect('/employees');
        return view('login');
    }

    public function login(Request $request)
    {
        $token = $request->input('_token');
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            return response('Token CSRF tidak valid.', 419);
        }
        $username = $request->input('username');
        $password = $request->input('password');
        $configuredUser = (string) env('DEMO_USERNAME', '');
        $configuredPass = (string) env('DEMO_PASSWORD', '');
        if ($configuredUser === '' || $configuredPass === '' ||
            !is_string($username) || !is_string($password) ||
            !hash_equals($configuredUser, $username) ||
            !hash_equals($configuredPass, $password)) {
            return response(view('login', ['error' => 'Username atau password salah.'])->render(), 401);
        }
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return redirect('/employees');
    }

    public function logout(Request $request)
    {
        $token = $request->input('_token');
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            return response('Token CSRF tidak valid.', 419);
        }
        $_SESSION = [];
        session_regenerate_id(true);
        return redirect('/login');
    }
}
