<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, string $slug): JsonResponse
    {
        $favorite = $request->user()->favorites()->where('product_slug', $slug)->first();

        if ($favorite) {
            $favorite->delete();
            $active = false;
        } else {
            $request->user()->favorites()->create(['product_slug' => $slug]);
            $active = true;
        }

        return response()->json([
            'active' => $active,
            'count' => $request->user()->favorites()->count(),
        ]);
    }

    public function ids(Request $request): JsonResponse
    {
        return response()->json([
            'slugs' => $request->user()->favorites()->pluck('product_slug'),
        ]);
    }
}
