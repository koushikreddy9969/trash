<?php

namespace Src\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Contracts\Services\UserServiceInterface;
use Src\Http\Requests\UserRequest;
use Src\Http\Requests\LoginRequest;
use Src\Http\Requests\PaginatedIndexRequest;
use Src\Http\Resources\UserResource;
use Src\Models\User;

class UserController extends Controller
{
    /**
     * Inject UserService via constructor (Dependency Injection)
     *
     * @param UserServiceInterface $service
     */
    public function __construct(
        private readonly UserServiceInterface $service
    ) {}

    /**
     * Display paginated list of users
     *
     * @param PaginatedIndexRequest $request
     * @return AnonymousResourceCollection
     */
    public function index(PaginatedIndexRequest $request): AnonymousResourceCollection
    {
        $records = $this->service->getUsers(
            $request->getPage(),
            $request->getSize(),
            $request->getDeleted(),
            $request->getPagination()
        );

        return UserResource::collection($records);
    }

    /**
     * Store a new user (Admin use-case)
     *
     * @param UserRequest $request
     * @return UserResource
     */
    public function store(UserRequest $request): UserResource
    {
        $user = $this->service->createFromRequest($request);

        return new UserResource($user);
    }

    /**
     * Display a single user
     *
     * @param int $id
     * @return UserResource
     */
    public function show(int $id): UserResource
    {

        $user = User::with('roles')->findOrFail($id);

        return new UserResource($user);
    }

    /**
     * Update user details
     *
     * @param UserRequest $request
     * @param int $id
     * @return UserResource
     */
    public function update(UserRequest $request, int $id): UserResource
    {
        $user = $this->service->updateFromRequest($id, $request);

        return new UserResource($user);
    }

    /**
     * Soft delete a user
     *
     * @param int $id
     * @return UserResource
     */
    public function destroy(int $id): UserResource
    {

        $user = User::findOrFail($id);

        $user->delete();

        return new UserResource($user);
    }

    /**
     * Register a new user (Auth)
     *
     * @param UserRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(UserRequest $request)
    {

        $data = $this->service->register($request);

        return response()->json([
            'user' => new UserResource($data['user']),
            'token' => $data['token'],
        ]);
    }

    /**
     * Login user (Auth)
     *
     * @param LoginRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request)
    {

        $data = $this->service->login(
            $request->phone,
            $request->password
        );

        return response()->json([
            'user' => new UserResource($data['user']),
            'token' => $data['token'],
        ]);
    }

    /**
     * Logout authenticated user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {

        $this->service->logout($request->user());

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}