<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RsbsaEnrollment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class RsbsaEnrollmentController extends Controller
{
    /**
     * Store a newly created enrollment.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
                'beneficiary_id' => 'required|exists:beneficiary_details,id',
                'farm_profile_id' => 'required|exists:farm_profiles,id',
                'application_reference_code' => 'required|string|unique:rsbsa_enrollments',
                'enrollment_year' => 'required|integer|min:2020|max:' . (date('Y') + 1),
                'enrollment_type' => 'in:new,renewal,update',
                'application_status' => 'in:draft,submitted,reviewing,approved,rejected,cancelled'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $enrollment = RsbsaEnrollment::create($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $enrollment->load(['user', 'beneficiaryDetail', 'farmProfile']),
                'message' => 'RSBSA enrollment created successfully'
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creating RSBSA enrollment: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create RSBSA enrollment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get enrollment by user ID.
     */
    public function getByUserId(string $userId): JsonResponse
    {
        try {
            $enrollment = RsbsaEnrollment::with([
                'beneficiaryDetail.beneficiaryLivelihoods.livelihoodCategory',
                'beneficiaryDetail.beneficiaryLivelihoods.farmerActivity',
                'beneficiaryDetail.beneficiaryLivelihoods.fisherfolkActivity',
                'beneficiaryDetail.beneficiaryLivelihoods.farmworkerActivity',
                'beneficiaryDetail.beneficiaryLivelihoods.agriYouthActivity',
                'farmProfile.farmParcels'
            ])->where('user_id', $userId)->latest()->first();

            if (!$enrollment) {
                return response()->json([
                    'success' => false,
                    'message' => 'No enrollment found for this user'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $enrollment,
                'message' => 'Enrollment retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching enrollment by user ID: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => $userId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch enrollment',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}