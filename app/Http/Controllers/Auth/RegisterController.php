<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegisterRequest;
use App\Interfaces\ResidentRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User; // Tambahkan ini

class RegisterController extends Controller
{
    private ResidentRepositoryInterface $residentRepository;

    public function __construct(ResidentRepositoryInterface $residentRepository)
    {
        $this->residentRepository = $residentRepository;
    }

    /**
     * Show the registration form.
     */
    public function index()
    {
        return view('pages.auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function store(StoreRegisterRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            // Handle avatar upload
            if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                $data['avatar'] = $request->file('avatar')->store('assets/avatars', 'public');
            } else {
                $data['avatar'] = 'assets/avatars/default-avatar.png';
            }

            // Simpan data resident + user
            $this->residentRepository->createResident($data);

            return redirect()
                ->route('login')
                ->with('success', 'Registrasi berhasil. Silakan login menggunakan akun Anda.')
                ->with('email', $data['email']);

        } catch (\Exception $e) {
            $errorMessage = 'Registrasi gagal. ';

            if (str_contains($e->getMessage(), 'Email sudah terdaftar')) {
                return back()
                    ->withInput()
                    ->withErrors(['email' => 'Email sudah digunakan.']);
            }

            return back()
                ->withInput()
                ->withErrors(['general' => $errorMessage . 'Silakan coba lagi.']);
        }
    }
    
    public function checkEmail(Request $request)
    {
        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }
}