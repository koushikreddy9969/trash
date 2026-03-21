<?php

namespace Src\Contracts\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Http\Requests\RoleRequest;
use Src\Models\Role;

/**
 * Interface for handling Role service operations.
 */
interface RoleServiceInterface
{
    /**
     * Create a new Role from request data.
     *
     * @param RoleRequest $request
     * @return Role
     */
    public function createFromRequest(
        RoleRequest $request
    ): Role;

    /**
     * Update an existing Role.
     *
     * @param int $id
     * @param RoleRequest $request
     * @return Role
     */
    public function updateFromRequest(
        int $id,
        RoleRequest $request
    ): Role;

    /**
     * Retrieve paginated Roles.
     *
     * @param int       $pageNumber
     * @param int       $pageSize
     * @param bool|null $deleted
     * @param bool|null $pagination
     *
     * @return LengthAwarePaginator
     */
    public function getRoles(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator;
}