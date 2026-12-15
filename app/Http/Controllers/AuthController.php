<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }
    public function showLogin() { return view('auth.login'); }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            // Strong password: 8+, mixed case, number, symbol
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);
        $user = User::create($data);          // role defaults to "user"
        Auth::login($user);
        $r->session()->regenerate();
        return redirect()->route('events.index');
    }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (Auth::attempt($cred)) {
            $r->session()->regenerate();      // prevents session fixation
            return redirect()->intended(route('events.index'));
        }
        Log::warning('FAILED LOGIN', ['email' => $r->input('email'), 'ip' => $r->ip(), 'ua' => $r->userAgent()]);
        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
