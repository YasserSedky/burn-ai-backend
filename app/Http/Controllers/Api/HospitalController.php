<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Hospital::where('is_active', true);

        if ($gov = $request->query('governorate')) {
            $query->where('governorate', $gov);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('governorate', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $hospitals = $query->orderByDesc('has_tissue_bank')->orderBy('name')->get();
        $governorates = Hospital::where('is_active', true)->distinct()->pluck('governorate');

        return response()->json([
            'hospitals' => $hospitals,
            'governorates' => $governorates,
        ]);
    }
}
