<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RolService;
use App\Http\Requests\RolRequest;


class RolController extends Controller
{
    protected $rolService;

    public function __construct(RolService $rolService)
    {
        $this->rolService = $rolService;
    }

    public function index()
    {
        $roles = $this->rolService->getAllRoles();

        return response()->json([
            'message' => 'Roles retrieved successfully',
            'data' => $roles
        ], 200);
    }

    public function show($id)
    {
        $role = $this->rolService->getRoleById($id);

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Role retrieved successfully',
            'data' => $role
        ], 200);
    }

    public function store(RolRequest $request)
    {
        $role = $this->rolService->createRole($request->validated());

        return response()->json([
            'message' => 'Role created successfully',
            'data' => $role
        ], 201);
    }

    public function update(RolRequest $request, $id)
    {
        $role = $this->rolService->updateRole($id, $request->validated());

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Role updated successfully',
            'data' => $role
        ], 200);
    }

    public function destroy($id)
    {
        $deleted = $this->rolService->deleteRole($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Role deleted successfully'
        ], 200);
    }
}
