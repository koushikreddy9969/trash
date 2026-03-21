<?php

namespace Src\Contracts\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Http\Requests\UserRoleRequest;
use Src\Models\UserRole;

/**
 * Interface for handling UserRole service operations.
 */
interface UserRoleServiceInterface
{
    /**
     * Assign a role to a user.
     *
     * @param UserRoleRequest $request
     * @return UserRole
     */
    public function createFromRequest(
        UserRoleRequest $request
    ): UserRole;

    /**
     * Update an existing UserRole mapping.
     *
     * @param int $id
     * @param UserRoleRequest $request
     * @return UserRole
     */
    public function updateFromRequest(
        int $id,
        UserRoleRequest $request
    ): UserRole;

    /**
     * Retrieve paginated UserRole mappings.
     *
     * @param int       $pageNumber
     * @param int       $pageSize
     * @param bool|null $deleted
     * @param bool|null $pagination
     *
     * @return LengthAwarePaginator
     */
    public function getUserRoles(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator;
}