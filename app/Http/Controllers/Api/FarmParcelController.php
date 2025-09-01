<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FarmParcel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class FarmParcelController extends Controller
{
    /**
     * Store a newly created farm parcel.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'farm_profile_id' => 'required|exists:farm_profiles,id',
                'sector_id' => 'required|exists:sectors,id',
                'parcel_number' => 'nullable|string',
                'barangay' => 'required|string|max:100',
                'farm_area' => 'required|numeric|min:0.01',
                'tenure_type' => 'required|in:registered_owner,tenant,lessee',
                'landowner_name' => 'nullable|string',
                'ownership_document_number' => 'nullable|string',
                'is_ancestral_domain' => 'boolean',
                'is_agrarian_reform_beneficiary' => 'boolean',
                'farm_type' => 'required|in:irrigated,rainfed upland,rainfed lowland',
                'is_organic_practitioner' => 'boolean',
                'remarks' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $farmParcel = FarmParcel::create($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $farmParcel->load(['farmProfile', 'sector']),
                'message' => 'Farm parcel created successfully'
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creating farm parcel: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create farm parcel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store multiple farm parcels.
     */
    public function storeBulk(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'parcels' => 'required|array|min:1',
                'parcels.*.farm_profile_id' => 'required|exists:farm_profiles,id',
                'parcels.*.sector_id' => 'required|exists:sectors,id',
                'parcels.*.barangay' => 'required|string|max:100',
                'parcels.*.farm_area' => 'required|numeric|min:0.01',
                'parcels.*.tenure_type' => 'required|in:registered_owner,tenant,lessee',
                'parcels.*.farm_type' => 'required|in:irrigated,rainfed upland,rainfed lowland'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $createdParcels = [];
            foreach ($request->parcels as $parcelData) {
                $parcel = FarmParcel::create($parcelData);
                $createdParcels[] = $parcel->load(['farmProfile', 'sector']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $createdParcels,
                'message' => 'Farm parcels created successfully'
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating farm parcels: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create farm parcels',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get farm parcels by farm profile ID.
     */
    public function getByFarmProfile(string $farmProfileId): JsonResponse
    {
        try {
            $parcels = FarmParcel::with(['farmProfile', 'sector'])
                ->where('farm_profile_id', $farmProfileId)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $parcels,
                'message' => 'Farm parcels retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching farm parcels: ' . $e->getMessage(), [
                'exception' => $e,
                'farm_profile_id' => $farmProfileId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch farm parcels',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified farm parcel.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $farmParcel = FarmParcel::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'sector_id' => 'exists:sectors,id',
                'parcel_number' => 'nullable|string',
                'barangay' => 'string|max:100',
                'farm_area' => 'numeric|min:0.01',
                'tenure_type' => 'in:registered_owner,tenant,lessee',
                'landowner_name' => 'nullable|string',
                'ownership_document_number' => 'nullable|string',
                'is_ancestral_domain' => 'boolean',
                'is_agrarian_reform_beneficiary' => 'boolean',
                'farm_type' => 'in:irrigated,rainfed upland,rainfed lowland',
                'is_organic_practitioner' => 'boolean',
                'remarks' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $farmParcel->update($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $farmParcel->load(['farmProfile', 'sector']),
                'message' => 'Farm parcel updated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating farm parcel: ' . $e->getMessage(), [
                'exception' => $e,
                'id' => $id,
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update farm parcel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified farm parcel.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $farmParcel = FarmParcel::findOrFail($id);
            $farmParcel->delete();

            return response()->json([
                'success' => true,
                'message' => 'Farm parcel deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting farm parcel: ' . $e->getMessage(), [
                'exception' => $e,
                'id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete farm parcel',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}