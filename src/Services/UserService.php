<?php

namespace Src\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Src\Contracts\Services\UserServiceInterface;
use Src\Http\Requests\UserRequest;
use Src\Models\User;
use Src\Services\Concerns\HasPagination;

/**
 * Class UserService
 *
 * Handles business logic for:
 * - User creation & update
 * - Authentication (register/login/logout)
 * - Role assignment
 * - Pagination
 */
class UserService implements UserServiceInterface
{
    use HasPagination;

    /**
     * Create user (Admin side)
     */
    public function createFromRequest(UserRequest $request): User
    {
        return DB::transaction(function () use ($request) {

            $user = new User();

            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            if ($request->role_id) {
                $user->roles()->sync((array) $request->role_id);
            }

            return $user->load('roles');
        });
    }

    /**
     * Register user (with token)
     */
    public function register(UserRequest $request): array
    {
        return DB::transaction(function () use ($request) {

            $user = new User();

            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;

            $user->password = Hash::make($request->password);

            $user->save();

            if ($request->role_id) {
                $user->roles()->sync((array) $request->role_id);
            }

            $token = $user->createToken('mobile_app')->plainTextToken;

            return [
                'user' => $user->load('roles'),
                'token' => $token,
            ];
        });
    }

    /**
     * Login user
     */
    public function login(string $phone, string $password): array
    {
        $user = User::where('phone', $phone)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'auth' => ['Invalid credentials'],
            ]);
        }

        $token = $user->createToken('mobile_app')->plainTextToken;

        return [
            'user' => $user->load('roles'),
            'token' => $token,
        ];
    }

    /**
     * Update user
     */
    public function updateFromRequest(int $id, UserRequest $request): User
    {
        return DB::transaction(function () use ($id, $request) {

            $user = User::findOrFail($id);

            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->role_id) {
                $user->roles()->sync((array) $request->role_id);
            }

            $user->save();

            return $user->fresh()->load('roles');
        });
    }

    /**
     * Logout user (revoke all tokens)
     */
    public function logout(User $user): void
    {
        $user->tokens()->delete();
    }

    /**
     * Get paginated users
     */
    public function getUsers(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator {
        return $this->getPaginatedResults(
            User::with('roles'), 
            $pageNumber,
            $pageSize,
            $deleted,
            $pagination
        );
    }
}