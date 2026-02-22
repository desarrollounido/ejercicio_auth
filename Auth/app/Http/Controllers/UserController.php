<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Gate;


class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $userAuth = request()->user('api');

        if (!$userAuth) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado, Inicia Sesión'
            ], 401);
        }

        if($userAuth->roles->nombre_rol !== 'administrador') {
            return response()->json([
                'success' => false,
                'message' => 'Solo los administradores pueden listar usuarios'
            ], 403);
        }

        $data = $this->userService->getAllUsers();

        return response()->json([
            'success' => true,
            'message' => 'Usuarios listados correctamente',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

       if (Gate::denies('view', $user)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para acceder'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Usuario obtenido correctamente',
            'data' => $user
        ], 200);
    }

    public function store(UserRequest $request)
    {
        $userAuth = request()->user('api');
        $codRol = (int) $request['cod_rol'];
        

        if ($codRol === 1){
            if (!$userAuth) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado, Inicia Sesión'
                ], 401);
            }

            if ($userAuth->roles->nombre_rol !== 'administrador') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden crear usuarios con rol de administrador'
                ], 403);
            }
        }

        $data = $this->userService->createUser($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Usuario creado correctamente',
            'data' => $data
        ], 201);
    }

    public function update(UserRequest $request, $id)
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        if (Gate::denies('update', $user)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para actualizar este usuario'
            ], 403);
        }

        $data = $this->userService->updateUser($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado correctamente',
            'data' => $data
        ], 200);
    }

    public function destroy($id)
    {
        $userAuth = request()->user('api');

        if (!$userAuth) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado, Inicia Sesión'
            ], 401);
        }

        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        if (Gate::denies('delete', $user)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para eliminar este usuario'
            ], 403);
        }

        $result = $this->userService->deleteUser($id);

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo eliminar el usuario'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado correctamente'
        ], 200);
    }

}
