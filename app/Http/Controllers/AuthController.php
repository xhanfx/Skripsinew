<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('Pages.logins.login');
    }

    //login function
    public function login(Request $request)
    {
        try {
            //validation
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ], [
                // Custom error message 
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'password.required' => 'Password harus diisi'
            ]);

            // pengecekan credentials
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();

                $user = Auth::user();

                // redirect berdasarkan role user
                if ($user->role === 'admin') {
                    $redirect = redirect()->route('admin.dashboard');
                } else {
                    $redirect = redirect()->intended('/dashboard');
                }

                $request->session()->forget('url.intended');

                return $redirect->with('success', 'Login berhasil.');
            }

            // error handling credential
            return back()
                ->withErrors(['email' => 'Email atau password salah'])
                ->withInput($request->only('email'));
        } catch (ValidationException $e) {
            // error handling validation
            return back()
                ->withErrors($e->errors())
                ->withInput($request->only('email'));
        }
    }

    // Show register form
    public function showRegisterForm()
    {
        return view('Pages.logins.register');
    }

    //register function
    public function register(Request $request)
    {
        //validation
        try {
            $credentials = $request->validate([
                'username' => [
                    'required',
                    'min:3',
                    'unique:users',
                    'regex:/^\S*$/u' // username tidak boleh ada spasi
                ],
                'email' => 'required|email|unique:users',
                'password' => [
                    'required',
                    'min:8',
                    'confirmed',
                    'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).+$/'
                ],
                'phone' => 'required|digits_between:10,13|numeric'
            ], [
                // Custom error message
                'username.required' => 'Username harus diisi',
                'username.min' => 'Username minimal 3 karakter',
                'username.unique' => 'Username sudah digunakan',
                'username.regex' => 'Username tidak boleh mengandung spasi',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'password.required' => 'Password harus diisi',
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak cocok',
                'password.regex' => 'Password harus mengandung setidaknya 1 angka, 1 huruf kapital dan 1 karakter khusus',
                'phone.required' => 'Nomor telepon harus diisi',
                'phone.digits_between' => 'Nomor telepon harus antara 10 sampai 13 digit',
                'phone.numeric' => 'Nomor telepon harus berupa angka',
            ]);

            //create user
            $user = User::create([
                'username' => $credentials['username'],
                'email' => $credentials['email'],
                'password' => Hash::make($credentials['password']), //hashing password
                'phone' => $credentials['phone']
            ]);

            //auto-login
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended('/dashboard')->with('success', 'registrasi berhasil.');
        } catch (ValidationException $e) {
            //error handling validation
            return back()->withErrors($e->errors())->withInput(
                $request->only(['username', 'email', 'phone'])
            );
        }
    }

    //logout function
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logout berhasil.');
    }
}
