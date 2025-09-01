<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sector;
use App\Models\LivelihoodCategory;
use App\Models\CommodityCategory;
use App\Models\Commodity;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ReferenceDataController extends Controller
{
    /**
     * Get all sectors.
     */
    public function getSectors(): JsonResponse
    {
        try {
            $sectors = Sector::active()->get();

            return response()->json([
                'success' => true,
                'data' => $sectors,
                'message' => 'Sectors retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching sectors: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch sectors',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all livelihood categories.
     */
    public function getLivelihoodCategories(): JsonResponse
    {
        try {
            $categories = LivelihoodCategory::all();

            return response()->json([
                'success' => true,
                'data' => $categories,
                'message' => 'Livelihood categories retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching livelihood categories: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch livelihood categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all commodity categories.
     */
    public function getCommodityCategories(): JsonResponse
    {
        try {
            $categories = CommodityCategory::all();

            return response()->json([
                'success' => true,
                'data' => $categories,
                'message' => 'Commodity categories retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching commodity categories: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch commodity categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all commodities.
     */
    public function getCommodities(): JsonResponse
    {
        try {
            $commodities = Commodity::with(['category', 'sector'])->get();

            return response()->json([
                'success' => true,
                'data' => $commodities,
                'message' => 'Commodities retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching commodities: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch commodities',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
