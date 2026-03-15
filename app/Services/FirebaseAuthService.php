<?php

namespace App\Services;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;

class FirebaseAuthService
{
    private $apiKey;
    private $client;
    private $projectId;

    public function __construct()
    {
        $this->apiKey = config('services.firebase.api_key');
        $this->projectId = config('services.firebase.project_id');
        $this->client = new Client([
            'base_uri' => 'https://identitytoolkit.googleapis.com/v1/',
            'timeout' => 10.0,
        ]);
    }

    // Register dengan Firebase
    public function register(string $email, string $password)
    {
        try {
            $response = $this->client->post('accounts:signUp', [
                'query' => ['key' => $this->apiKey],
                'json' => [
                    'email' => $email,
                    'password' => $password,
                    'returnSecureToken' => true
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            
            // Kirim email verifikasi
            $this->sendEmailVerification($data['idToken']);
            
            return $data;
        } catch (\Exception $e) {
            throw new Exception('Firebase registration failed: ' . $e->getMessage());
        }
    }

    // Login dengan Firebase
    public function login(string $email, string $password)
    {
        try {
            $response = $this->client->post('accounts:signInWithPassword', [
                'query' => ['key' => $this->apiKey],
                'json' => [
                    'email' => $email,
                    'password' => $password,
                    'returnSecureToken' => true
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            throw new Exception('Firebase login failed: ' . $e->getMessage());
        }
    }

    // Kirim email verifikasi
    public function sendEmailVerification(string $idToken)
    {
        try {
            $response = $this->client->post('accounts:sendOobCode', [
                'query' => ['key' => $this->apiKey],
                'json' => [
                    'requestType' => 'VERIFY_EMAIL',
                    'idToken' => $idToken
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            throw new Exception('Failed to send verification email: ' . $e->getMessage());
        }
    }

    // Verifikasi email
    public function verifyEmail(string $oobCode)
    {
        try {
            $response = $this->client->post('accounts:update', [
                'query' => ['key' => $this->apiKey],
                'json' => [
                    'oobCode' => $oobCode
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            throw new Exception('Email verification failed: ' . $e->getMessage());
        }
    }

    // Kirim ulang verifikasi email
    public function resendVerificationEmail(string $email)
    {
        try {
            // Dapatkan idToken dulu dengan login sementara
            $login = $this->getIdTokenForEmail($email);
            
            if ($login && isset($login['idToken'])) {
                return $this->sendEmailVerification($login['idToken']);
            }
            
            throw new Exception('Cannot get idToken for email');
        } catch (\Exception $e) {
            throw new Exception('Failed to resend verification email: ' . $e->getMessage());
        }
    }

    // Dapatkan user info
    public function getUser(string $idToken)
    {
        try {
            $response = $this->client->post('accounts:lookup', [
                'query' => ['key' => $this->apiKey],
                'json' => [
                    'idToken' => $idToken
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            throw new Exception('Failed to get user info: ' . $e->getMessage());
        }
    }

    // Helper: Dapatkan idToken untuk email
    private function getIdTokenForEmail(string $email)
    {
        // Untuk reset password, kita butuh API khusus
        // Atau gunakan database lokal untuk menyimpan idToken sementara
        return null;
    }
}