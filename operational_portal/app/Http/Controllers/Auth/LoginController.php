<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash; // Fixed capitalization
use Illuminate\Support\Facades\Http; // Fixed capitalization
use App\Models\User;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/admin/dashboard'; 
    protected $maxAttempts = 5;
    protected $decayMinutes = 15;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string|email',
            'password' => 'required|string',
        ]);
    }

    /**
     * Handle post-login logic (Check Active status & Log IP)
     */
    protected function authenticated(Request $request, $user)
    {
        // 1. Check if user is active
        if (!$user->is_active) {
            $this->guard()->logout();
            $request->session()->invalidate();
            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been deactivated. Please contact administrator.',
            ]);
        }

        // 2. Update stats
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
            // 'login_count' => $user->login_count + 1, // Uncomment if you have this column
        ]);

        // 3. Log it
        Log::info('User logged in', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip()
        ]);

        return redirect()->intended($this->redirectPath());
    }

    /**
     * Override the default login attempt to add Remote Check
     */
protected function attemptLogin(Request $request)
    {
        // 1. Try Standard Local Login First
        if ($this->guard()->attempt($this->credentials($request), $request->filled('remember'))) {
            return true;
        }

        try {
            $baseUrl = config('services.texas.base_url', 'https://texasconnect.site/api');
            $apiUrl = rtrim($baseUrl, '/') . '/remote-login-check';
            
            // DEBUG 1: verify SSL setting
           $verifySsl = config('services.texas.verify_ssl', false);

            // DEBUG 2: Check URL and Data
            // dd("Attempting Remote Login", $apiUrl, $verifySsl, $request->all()); 

            $response = Http::withOptions(['verify' => $verifySsl])->post($apiUrl, [
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'Operations'
            ]);
            if (!$response->json()) {
                dd("Server returned invalid JSON. Raw Body:", $response->body());   
            }

            // DEBUG 3: Inspect the Response from the Server
            if ($response->failed()) {
                dd("API Request Failed", $response->status(), $response->body());
            }

            // DEBUG 4: Inspect the Success Response
            if (!$response->successful() || $response->json()['status'] !== 'success') {
                 dd("API Success but returned Logic Error", $response->json());
            }

            if ($response->successful() && $response->json()['status'] === 'success') {
                $remoteUser = $response->json()['user'];

                $user = User::updateOrCreate(
                    ['email' => $remoteUser['email']], 
                    [
                        'name' => $remoteUser['name'],
                        'password' => Hash::make($request->password), 
                        'user_type' => $remoteUser['user_type'] ?? 'Operations',
                        'permissions' => $remoteUser['permissions'],
                        'is_active' => true, 
                        'email_verified_at' => now()
                    ]
                );

                $this->guard()->login($user, $request->filled('remember'));
                return true; 
            }

        } catch (\Exception $e) {
            // DEBUG 5: Catch any System Errors (like SSL or Connection)
            dd("System Exception Error:", $e->getMessage());
        }

        return false;
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Log::info('User logged out', ['email' => Auth::user()->email]);
        }

        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'You have been logged out successfully.');
    }
}