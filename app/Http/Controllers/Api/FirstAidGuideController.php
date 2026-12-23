<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FirstAidGuide;
use Illuminate\Http\JsonResponse;

class FirstAidGuideController extends Controller
{
    public function index(): JsonResponse
    {
        $guides = FirstAidGuide::where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'guides' => $guides,
        ]);
    }

    public function show(string $idOrSlug): JsonResponse
    {
        $guide = FirstAidGuide::where('is_published', true)
            ->where(function ($query) use ($idOrSlug) {
                $query->where('id', $idOrSlug)->orWhere('slug', $idOrSlug);
            })
            ->firstOrFail();

        return response()->json([
            'guide' => $guide,
        ]);
    }
}
