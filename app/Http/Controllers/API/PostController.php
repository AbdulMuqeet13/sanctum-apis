<?php

namespace App\Http\Controllers\API;

use Validator;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\PostRequest; 
use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{   
    use AuthorizesRequests;
     /**
     * @OA\Get(
     *     path="/posts",
     *     tags={"Posts"},
     *     summary="Get paginated posts",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of posts",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="integer", example=1),
     *             @OA\Property(property="message", type="string", example="Post fetched"),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="My post title"),
     *                     @OA\Property(property="body", type="string", example="My post body"),
     *                     @OA\Property(property="created_at", type="string", example="2025-12-09T10:00:00Z"),
     *                     @OA\Property(property="updated_at", type="string", example="2025-12-09T10:00:00Z")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 5);
        $posts = Post::paginate($perPage);

        // Return a paginated response with PostResource
        return response()->json([
            'status' => 1,
            'message' => 'Post fetched',
            'data' => PostResource::collection($posts),
        ]);
    }
    

/**
 * @OA\Post(
 *     path="/posts",
 *     tags={"Posts"},
 *     summary="Create a new post",
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"title","body"},
 *             @OA\Property(property="title", type="string", example="My post title"),
 *             @OA\Property(property="body", type="string", example="This is my post content")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Post created successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="integer", example=1),
 *             @OA\Property(property="message", type="string", example="Post created."),
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="title", type="string", example="My post title"),
 *                 @OA\Property(property="body", type="string", example="This is my post content"),
 *                 @OA\Property(property="user_id", type="integer", example=1),
 *                 @OA\Property(property="user", type="object", 
 *                     @OA\Property(property="id", type="integer", example=1),
 *                     @OA\Property(property="name", type="string", example="John Doe")
 *                 )
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="integer", example=0),
 *             @OA\Property(property="message", type="string", example="validation errors."),
 *             @OA\Property(property="data", type="array",
 *                 @OA\Items(type="string", example="The title field is required.")
 *             )
 *         )
 *     )
 * )
 */


   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'body' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 0,
            'message' => 'Validation errors.',
            'data' => $validator->errors()->all(),
        ]);
    }

    $post = Post::create([
        'user_id' => auth()->id(),
        'title' => $request->title,
        'body' => $request->body,
    ]);

    // Return the newly created post using PostResource
    return response()->json([
        'status' => 1,
        'message' => 'Post created.',
        'data' => new PostResource($post),
    ]);
}

    public function show(Request $request, $id)
{
    $post = Post::findOrFail($id);

    // Return the post using PostResource
    return response()->json([
        'status' => 1,
        'message' => 'Post returned',
        'data' => new PostResource($post),
    ]);
}
    /**
 * @OA\Put(
 *     path="/posts/{id}",
 *     tags={"Posts"},
 *     summary="Update a post",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         description="Post ID",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"title","body"},
 *             @OA\Property(property="title", type="string", example="Updated title"),
 *             @OA\Property(property="body", type="string", example="Updated body")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Post updated successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="integer", example=1),
 *             @OA\Property(property="message", type="string", example="post updated"),
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="title", type="string", example="Updated title"),
 *                 @OA\Property(property="body", type="string", example="Updated body")
 *             )
 *         )
 *     )
 * )
 */
    public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'body' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 0,
            'message' => 'Validation errors.',
            'data' => $validator->errors()->all(),
        ]);
    }

    $post = Post::findOrFail($id);
    $post->title = $request->title;
    $post->body = $request->body;
    $post->save();

    // Return the updated post using PostResource
    return response()->json([
        'status' => 1,
        'message' => 'Post updated.',
        'data' => new PostResource($post),
    ]);
}
    /**
 * @OA\Delete(
 *     path="/posts/{id}",
 *     tags={"Posts"},
 *     summary="Delete a post",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         description="Post ID",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Post deleted successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="integer", example=1),
 *             @OA\Property(property="message", type="string", example="post deleted"),
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="title", type="string", example="Deleted title"),
 *                 @OA\Property(property="body", type="string", example="Deleted body")
 *             )
 *         )
 *     )
 * )
 */
    public function destroy(Request $request, $id)
{
    $post = Post::findOrFail($id);
    $post->delete();

    // Return the deleted post in the structured format
    return response()->json([
        'status' => 1,
        'message' => 'Post deleted.',
        'data' => new PostResource($post),
    ]);
}
}
