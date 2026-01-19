<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegLogController extends Controller
{
  public function register(Request $request)
  {
    $request->validate([
      "name" => "required|between:2,60",
      "surname" => "required|between:2,60",
      "patronymic" => "nullable|between:2,60",
      "phone" => "required|between:11,11|unique:users,phone",
      "login" => "required|between:5,30|unique:users,login",
      "email" => "required|email|unique:users,email",
      "password" =>
      [
        'confirmed',
        Password::min(6)
          ->letters()
          ->numbers()
          ->symbols()
          ->mixedCase()
          ->default()
      ],
      "age" => "required|numeric|min:18",
    ]);

    User::create([
      "name" => $request->name,
      "surname" => $request->surname,
      "patronymic" => $request->patronymic,
      "phone" => $request->phone,
      "login" => $request->login,
      "email" => $request->email,
      "password" => bcrypt($request->password),
      "age" => $request->age,
      "role_id" => 1,
    ]);

    if (Auth::attempt($request->only(['email', 'password']))) {
      return redirect('/');
    }

    return redirect()
      ->back()
      ->withErrors(['email' => 'Invalid credentials'])
      ->withInput();
  }

  public function login(Request $request)
  {
    $request->validate([
      "email" => "required|email|exists:users,email",
      "password" =>
      [
        'required',
      ],
    ]);

    if (Auth::attempt($request->only(['email', 'password']))) {
      return redirect('/');
    }

    return redirect()
      ->back()
      ->withErrors(['email' => 'Invalid credentials'])
      ->withInput();
  }

  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->regenerateToken();
    $request->session()->invalidate();
    return redirect('/');
  }
}
