<?php

namespace Src\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Contracts\Services\RoleServiceInterface;
use Src\Http\Requests\RoleRequest;
use Src\Http\Requests\PaginatedIndexRequest;
use Src\Http\Resources\RoleResource;
use Src\Models\Role;

/**
 * API Controller for Role CRUD operations.
 */
class RoleController extends Controller
{
    /**
     * Constructor.
     *
     * @param RoleServiceInterface $service
     */
    public function __construct(
        private readonly RoleServiceInterface $service
    ) {
        //
    }

    /**
     * Display a paginated list of Roles.
     *
         * @param PaginatedIndexRequest $request
     * @return AnonymousResourceCollection
     */
    public function index(PaginatedIndexRequest $request): AnonymousResourceCollection
    {
        $deleted = $request->getDeleted();
        $pageSize = $request->getSize();
        $pageNumber = $request->getPage();
        $pagination = $request->getPagination();

        $records = $this->service->getRoles(
            $pageNumber,
            $pageSize,
            $deleted,
            $pagination
        );

        return RoleResource::collection($records);
    }

    /**
     * Store a newly created Role.
     *
     * @param RoleRequest $request
     * @return RoleResource
     */
    public function store(RoleRequest $request): RoleResource
    {
        $entity = $this->service->createFromRequest($request);

        return new RoleResource($entity);
    }

    /**
     * Display the specified Role.
     *
     * @param int $id
     * @return RoleResource
     */
    public function show(int $id): RoleResource
    {
        $entity = Role::findOrFail($id);

        return new RoleResource($entity);
    }

    /**
     * Update the specified Role.
     *
     * @param RoleRequest $request
     * @param int $id
     * @return RoleResource
     */
    public function update(RoleRequest $request, int $id): RoleResource
    {
        $entity = $this->service->updateFromRequest($id, $request);

        return new RoleResource($entity);
    }

    /**
     * Soft delete the specified Role.
     *
     * @param int $id
     * @return RoleResource
     */
    public function destroy(int $id): RoleResource
    {
        $entity = Role::findOrFail($id);
        $entity->delete();

        return new RoleResource($entity);
    }
}