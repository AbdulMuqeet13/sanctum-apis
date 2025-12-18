<?php
namespace App\Http\Controllers\API;
use Validator;
use App\Models\User;
use Illuminate\Http\Request;
use App\Jobs\SendWelcomeEmail;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegisterRequest;
/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Laravel API Documentation",
 *      description="API documentation for AuthController using Laravel Sanctum"
 * )
 *
 * @OA\Server(
 *      url="http://192.168.18.141:8000/api",
 *      description="Laravel API Server"
 * )
 *
 * @OA\SecurityScheme(
 *      type="http",
 *      scheme="bearer",
 *      bearerFormat="Token",
 *      securityScheme="sanctum"
 * )
 */

class AuthController extends Controller
{   
    /**
     * @OA\Post(
     *     path="/register",
     *     tags={"Auth"},
     *     summary="Register a new user",
     *     description="Register a user and return an API token",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","email","password","confirm_password"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", example="john.doe@example.com"),
     *             @OA\Property(property="password", type="string", example="password123"),
     *             @OA\Property(property="confirm_password", type="string", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User registered successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="integer", example=1),
     *             @OA\Property(property="message", type="string", example="User register"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="token", type="string", example="1|abc123xyz"),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", example="john.doe@example.com")
     *             )
     *         )
     *     )
     * )
     */
  public function register(RegisterRequest $request)
{

    $user = User::create([
        "name" => $request->name,
        "email" => $request->email,
        "password" => bcrypt($request->password)
    ]);
    dispatch(new SendWelcomeEmail($user));
    $response = [];
    $response["name"] = $user->name;
    $response["email"] = $user->email;

    return response()->json([
        "status" => 1,
        "message" => "user register",
        "data" => $user,
    ]);
}

      /**
     * @OA\Post(
     *     path="/login",
     *     tags={"Auth"},
     *     summary="Login a user",
     *     description="Authenticate user and return an API token",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", example="john.doe@example.com"),
     *             @OA\Property(property="password", type="string", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User logged in successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="integer", example=1),
     *             @OA\Property(property="message", type="string", example="User logged in"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="token", type="string", example="1|abc123xyz"),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", example="john.doe@example.com")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Authentication failed",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="integer", example=0),
     *             @OA\Property(property="message", type="string", example="Authentication error"),
     *             @OA\Property(property="data", type="null")
     *         )
     *     )
     * )
     */
   public function login(LoginRequest $request)
{
    if (Auth::attempt($request->only('email', 'password'))) {

        $user = Auth::user();

        $response = [
            "token" => $user->createToken("MyApp")->plainTextToken,
            "name"  => $user->name,
            "email" => $user->email,
        ];

        return response()->json([
            "status" => 1,
            "message" => "User logged in successfully",
            "data" => $response,
        ], 200);
    }

    return response()->json([
        "status" => 0,
        "message" => "Invalid email or password",
        "data" => null,
    ], 401);
}
}
