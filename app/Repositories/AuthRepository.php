<?php

namespace App\Repositories;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;
use App\Services\FirebaseAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthRepository implements AuthRepositoryInterface
{
    private FirebaseAuthService $firebaseAuth;

    public function __construct(FirebaseAuthService $firebaseAuth)
    {
        $this->firebaseAuth = $firebaseAuth;
    }

    public function login(array $credentials): bool
    {
        try {
            // Coba login ke Firebase
            $firebaseResponse = $this->firebaseAuth->login(
                $credentials['email'], 
                $credentials['password']
            );
            
            // Cek apakah email sudah terverifikasi di Firebase
            $userInfo = $this->firebaseAuth->getUser($firebaseResponse['idToken']);
            
            if (!$userInfo['users'][0]['emailVerified']) {
                // Email belum terverifikasi di Firebase
                return false;
            }
            
            // Login ke Laravel
            $laravelLogin = Auth::attempt($credentials);
            
            if ($laravelLogin) {
                // Update email verification status di Laravel
                $user = Auth::user();
                $user->email_verified_at = now();
                $user->firebase_uid = $firebaseResponse['localId'];
                $user->save();
            }
            
            return $laravelLogin;
        } catch (\Exception $e) {
            // Fallback: Login biasa jika Firebase gagal
            return Auth::attempt($credentials);
        }
    }

    public function logout()
    {
        return Auth::logout();
    }

    public function register(array $data)
    {
        try {
            // 1. Register ke Firebase
            $firebaseResponse = $this->firebaseAuth->register(
                $data['email'], 
                $data['password']
            );
            
            // 2. Create user di Laravel (tapi belum verified)
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'firebase_uid' => $firebaseResponse['localId'],
                'email_verified_at' => null, // Belum terverifikasi
            ]);
            
            // 3. Simpan avatar jika ada
            if (isset($data['avatar'])) {
                $data['avatar'] = $data['avatar']->store('assets/avatars', 'public');
                $user->resident()->create(['avatar' => $data['avatar']]);
            } else {
                $user->resident()->create();
            }
            
            // 4. Assign role resident
            $user->assignRole('resident');
            
            return $user;
        } catch (\Exception $e) {
            throw new \Exception('Registration failed: ' . $e->getMessage());
        }
    }

    public function verifyEmail(Request $request)
    {
        $oobCode = $request->query('oobCode');
        
        if (!$oobCode) {
            return redirect()->route('login')->withErrors(['error' => 'Invalid verification code']);
        }
        
        try {
            // Verify di Firebase
            $result = $this->firebaseAuth->verifyEmail($oobCode);
            
            // Update di Laravel
            $email = $result['email'];
            $user = User::where('email', $email)->first();
            
            if ($user) {
                $user->email_verified_at = now();
                $user->save();
                
                // Auto login
                Auth::login($user);
                
                if ($user->hasRole('admin')) {
                    return redirect()->route('admin.dashboard')
                        ->with('success', 'Email verified successfully!');
                }
                
                return redirect()->route('home')
                    ->with('success', 'Email verified successfully!');
            }
            
            return redirect()->route('login')
                ->with('success', 'Email verified! Please login.');
                
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Email verification failed: ' . $e->getMessage()]);
        }
    }

    public function resendVerificationEmail(Request $request)
    {
        try {
            $email = $request->user()->email ?? $request->email;
            
            $this->firebaseAuth->resendVerificationEmail($email);
            
            return back()->with('success', 'Verification email sent!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to resend verification email']);
        }
    }
}