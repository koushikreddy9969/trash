<?php

namespace Src\Contracts\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Http\Requests\UserRequest;
use Src\Models\User;

/**
 * Interface: UserServiceInterface
 *
 * Defines all user-related operations including:
 * - CRUD operations
 * - Authentication (register/login/logout)
 */
interface UserServiceInterface
{
    /**
     * Create a user (Admin usage - no token)
     *
     * @param UserRequest $request
     * @return User
     */
    public function createFromRequest(UserRequest $request): User;

    /**
     * Update an existing user
     *
     * @param int $id
     * @param UserRequest $request
     * @return User
     */
    public function updateFromRequest(int $id, UserRequest $request): User;

    /**
     * Get paginated list of users
     *
     * @param int $pageNumber
     * @param int $pageSize
     * @param bool|null $deleted Include soft-deleted records
     * @param bool|null $pagination Enable/disable pagination
     * @return LengthAwarePaginator
     */
    public function getUsers(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator;

    /**
     * Register user and return auth token
     *
     * @param UserRequest $request
     * @return array{user: User, token: string}
     */
    public function register(UserRequest $request): array;

    /**
     * Login user and return auth token
     *
     * @param string $phone
     * @param string $password
     * @return array{user: User, token: string}
     */
    public function login(string $phone, string $password): array;

    /**
     * Logout user (revoke tokens)
     *
     * @param User $user
     * @return void
     */
    public function logout(User $user): void;
}