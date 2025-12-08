<?php 
  
namespace App\Http\Controllers; 
  
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash; 
use App\Models\User; 
  
class AuthController extends Controller 
{ 
    // Tampilkan form registrasi 
    public function showRegister() 
    { 
        return view('auth.register'); 
    } 
  
    // Proses registrasi 
    public function register(Request $request) 
    { 
        // validasi sederhana (boleh diperluas) 
        $request->validate([ 
            'name' => 'required|string|max:255', 
            'email' => 'required|email|unique:users,email', 
            'password' => 'required|min:6|confirmed', 
        ]); 
  
        // buat user baru (password di-hash) 
        $user = User::create([ 
            'name' => $request->name, 
            'email'=> $request->email, 
            'password' => Hash::make($request->password), 
            'role' => $request->role ?? 'mahasiswa', 
        ]); 
  
        // login otomatis setelah register (opsional) 
        Auth::login($user); 
  
        return redirect()->intended('/dashboard'); 
    } 
  
    // Tampilkan form login 
    public function showLogin() 
    { 
        return view('auth.login'); 
    } 
  
    // Proses login (sederhana, redirect berdasarkan role)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Dapatkan role pengguna yang login
            $user = Auth::user()->role;

            // Redirect berdasarkan role (sesuaikan dengan routes/web.php)
            switch ($user) {
                case 'admin':
                    return redirect()->intended('/admin');
                case 'mahasiswa':
                    return redirect()->intended('/mahasiswa/dashboard');
                case 'dosen':
                    return redirect()->intended('/dosen/dashboard');
                default:
                    return redirect()->intended('/mahasiswa');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }
  
    // Logout 
    public function logout(Request $request) 
    { 
        Auth::logout(); 
        // invalidate session 
        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 
  
        return redirect('/login'); 
    } 
} 