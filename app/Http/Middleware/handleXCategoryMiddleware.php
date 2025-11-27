<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class handleXCategoryMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $excluded = [
            'products'
        ];

        if (in_array($request->path(), $excluded)) {
            return $next($request);
        }

        $category = $request->header('x-category');

        if (!$category) {
            return response()->json([
                "success" => false,
                "message" => "Category header required",
                "data" => []
            ], 400);
        }

        app()->instance('category_id', $category);

        return $next($request);
    }
}
