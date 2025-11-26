<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\LogoutResource;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    
    public function register(RegisterRequest $request)

    {
        
        $data = $this->userRepository->register($request->validated());
        return new JsonResponse([
            'data' => (new AuthResource($data))->toArray($request),
            'status' => 'success',
            'message' => 'Registeration successful',
        ], 201);
    }

   
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $data = $this->userRepository->login($request->only('email', 'password'));

            return response()->json([
                'status' => 'success',
                'message' => 'Logged in successfully',
                'data' => (new AuthResource($data))->toArray($request),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 401);
        }
    }


   
    public function logout(Request $request)
    {
        return $request;
        $this->userRepository->logout($request->user());
       // return new LogoutResource(null);
    }
}