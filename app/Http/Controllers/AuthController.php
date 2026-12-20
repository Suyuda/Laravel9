<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $person = ['required', 'string', 'max:80', "regex:/^[\p{L}]+(?:[ ’'-]\p{L}+)*$/u"];
        $data = $request->validate([
            'surname' => $person, 'name' => $person, 'patronymic' => $person,
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:72|confirmed',
            'password_confirmation' => 'required|string',
        ]);
        if (strlen($data['password']) > 72) {
            throw ValidationException::withMessages(['password' => 'Пароль должен занимать до 72 байт.']);
        }
        // Поле роли не принимается из формы. По умолчанию создаётся покупатель.
        unset($data['password_confirmation']);
        $data['password'] = Hash::make($data['password']);
        Auth::login(User::create($data));
        $request->session()->regenerate();
        return redirect()->route('catalog')->with('success', 'Регистрация завершена. Вы вошли в магазин.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email|max:255', 'password' => 'required|string|max:255',
        ]);
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages(['email' => 'Неверная почта или пароль.']);
        }
        $request->session()->regenerate();
        if ($request->integer('product') > 0) {
            return redirect()->route('product', $request->integer('product'));
        }
        return redirect()->intended(route('catalog'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('catalog');
    }
}
