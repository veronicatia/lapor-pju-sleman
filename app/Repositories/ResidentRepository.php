<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\Resident;
use App\Interfaces\ResidentRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection; // Optional: untuk type hinting

class ResidentRepository implements ResidentRepositoryInterface
{
    public function getAllResidents($perPage = 10)
{
    return Resident::whereHas('user', function($query) {
        $query->whereNull('deleted_at');
    })
    ->with(['user' => function($query) {
        $query->select([
            'id',
            'name',
            'email',
            'created_at',
            'deleted_at'
        ]);
    }])
    ->latest()
    ->paginate($perPage);
}

    public function getResidentById(int $id): ?Resident
    {
        return Resident::whereHas('user', function($query) {
            $query->whereNull('deleted_at');
        })
        ->with(['user' => function($query) {
            $query->select(['id', 'name', 'email', 'created_at', 'deleted_at']);
        }])
        ->find($id);
    }

    public function getResidentWithTrashed(int $id): ?Resident
    {
        // Untuk keperluan tertentu yang perlu data termasuk yang di-soft delete
        return Resident::with(['user' => function($query) {
            $query->withTrashed();
        }])->find($id);
    }

    public function createResident(array $data): Resident
    {
        // Validasi email unik
        if (User::where('email', $data['email'])->exists()) {
            throw new \Exception('Email sudah terdaftar.');
        }

        // Buat user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Assign role resident
        $user->assignRole('resident');

        // Buat resident melalui relasi user
        $resident = $user->resident()->create([
            'avatar' => $data['avatar'] ?? null,
        ]);

        // Reload dengan user data
        return $resident->load('user');
    }

    public function updateResident(int $id, array $data): Resident
    {
        $resident = $this->getResidentById($id);
        
        if (!$resident) {
            throw new \Exception('Resident tidak ditemukan.');
        }

        // Update user data
        $userData = [
            'name' => $data['name'],
        ];
        
        // Update email jika diubah dan unik
        if (isset($data['email']) && $data['email'] !== $resident->user->email) {
            if (User::where('email', $data['email'])->where('id', '!=', $resident->user_id)->exists()) {
                throw new \Exception('Email sudah digunakan oleh user lain.');
            }
            $userData['email'] = $data['email'];
        }
        
        // Update password hanya jika diisi
        if (!empty($data['password'])) {
            $userData['password'] = Hash::make($data['password']);
        }
        
        $resident->user->update($userData);

        // Update resident data
        $residentData = [];
        if (isset($data['avatar'])) {
            $residentData['avatar'] = $data['avatar'];
        }
        
        if (!empty($residentData)) {
            $resident->update($residentData);
        }

        // Reload dengan data terbaru
        return $resident->load('user');
    }

    public function deleteResident(int $id): bool
    {
        $resident = Resident::with(['user' => function($query) {
            $query->withTrashed();
        }])->find($id);
        
        if (!$resident) {
            throw new \Exception('Resident tidak ditemukan.');
        }

        // Soft delete user terlebih dahulu
        if ($resident->user && !$resident->user->trashed()) {
            $resident->user->delete();
        }

        // Soft delete resident
        if (!$resident->trashed()) {
            $resident->delete();
        }

        return true;
    }

    public function restoreResident(int $id): Resident
    {
        $resident = Resident::withTrashed()
            ->with(['user' => function($query) {
                $query->withTrashed();
            }])
            ->find($id);
        
        if (!$resident) {
            throw new \Exception('Resident tidak ditemukan.');
        }

        // Restore user terlebih dahulu
        if ($resident->user && $resident->user->trashed()) {
            $resident->user->restore();
        }

        // Restore resident
        if ($resident->trashed()) {
            $resident->restore();
        }

        return $resident->load('user');
    }

    public function forceDeleteResident(int $id): bool
    {
        $resident = Resident::withTrashed()
            ->with(['user' => function($query) {
                $query->withTrashed();
            }])
            ->find($id);
        
        if (!$resident) {
            throw new \Exception('Resident tidak ditemukan.');
        }

        // Force delete user jika ada
        if ($resident->user) {
            $resident->user->forceDelete();
        }

        // Force delete resident
        $resident->forceDelete();

        return true;
    }

    public function getActiveResidentsCount(): int
    {
        return Resident::whereHas('user', function($query) {
            $query->whereNull('deleted_at');
        })->count();
    }

    public function searchResidents(string $keyword): Collection
    {
        return Resident::whereHas('user', function($query) use ($keyword) {
            $query->whereNull('deleted_at')
                  ->where(function($q) use ($keyword) {
                      $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                  });
        })
        ->with('user')
        ->latest()
        ->get();
    }
    
    
}