<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostApiController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user' => function($query) {
            $query->select('id', 'name'); // only id and name from users
        }])
        ->select('id', 'user_id', 'title', 'content', 'created_at') // only these fields from posts
        ->latest()
        ->get();

        return response()->json([
            'status' => 'success',
            'data' => $posts
        ], 200, [], JSON_PRETTY_PRINT);
    }
}
