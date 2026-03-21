<?php

namespace Src\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Contracts\Services\RoleServiceInterface;
use Src\Http\Requests\RoleRequest;
use Src\Models\Role;
use Src\Services\Concerns\HasPagination;

/**
 * Service responsible for handling business logic
 * related to Role entities.
 */
class RoleService implements RoleServiceInterface
{
    use HasPagination;

    /**
     * Create a new Role.
     */
    public function createFromRequest(RoleRequest $request): Role
    {
        $role = new Role;

        $role->name = $request->name;

        $role->save();

        return $role;
    }

    /**
     * Update an existing Role.
     */
    public function updateFromRequest(int $id, RoleRequest $request): Role
    {
        $role = Role::findOrFail($id);

        $role->name = $request->name;

        $role->save();

        return $role->fresh();
    }

    /**
     * Retrieve paginated Roles.
     */
    public function getRoles(
        int $pageNumber = 1,
        int $pageSize = 10,
        ?bool $deleted = null,
        ?bool $pagination = null
    ): LengthAwarePaginator {
        return $this->getPaginatedResults(
            Role::query(),
            $pageNumber,
            $pageSize,
            $deleted,
            $pagination
        );
    }
}