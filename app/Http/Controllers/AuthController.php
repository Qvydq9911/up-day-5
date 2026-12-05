<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister() { return view('register'); }

    public function register(Request $request)
    {
        $request->validate([
            'login'    => ['required','min:6','regex:/^[A-Za-z0-9]+$/','unique:users,login'],
            'password' => ['required','min:8'],
            'fio'      => ['required','string'],
            'phone'    => ['required','string'],
            'email'    => ['required','email','unique:users,email'],
        ], [
            'login.regex'       => 'Логин должен содержать только латинские буквы и цифры',
            'login.min'         => 'Логин минимум 6 символов',
            'login.unique'      => 'Такой логин уже существует',
            'password.min'      => 'Пароль минимум 8 символов',
            'email.unique'      => 'Email уже зарегистрирован',
        ]);

        User::create([
            'login'    => $request->login,
            'password' => Hash::make($request->password),
            'fio'      => $request->fio,
            'phone'    => $request->phone,
            'email'    => $request->email,
        ]);

        return redirect('/login')->with('success','Регистрация успешна! Войдите в систему.');
    }

    public function showLogin() { return view('login'); }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required',
            'password' => 'required',
        ]);

        $user = User::where('login', $request->login)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Неверный логин или пароль']);
        }

        session(['user_id' => $user->id, 'user_login' => $user->login]);
        return redirect('/dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}
