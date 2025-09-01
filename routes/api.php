<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\AdminSanctumController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\Api\Coordinator\CoordinatorController;
use App\Http\Controllers\Api\Beneficiary\BeneficiaryAuthController;
use App\Http\Controllers\Api\BeneficiaryDetailsController;

// Add these new RSBSA controllers

use App\Http\Controllers\Api\FarmProfileController;
use App\Http\Controllers\Api\FarmParcelController;
use App\Http\Controllers\Api\BeneficiaryLivelihoodController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\RsbsaEnrollmentController;
use App\Http\Controllers\Api\ReferenceDataController;
use App\Http\Controllers\Api\LivelihoodCategoryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// -------------------- Public routes --------------------
Route::post('/admin/login', [AdminSanctumController::class, 'login']);
Route::post('/admin/register', [AdminSanctumController::class, 'register']);

Route::post('/coordinator/login', [CoordinatorController::class, 'login']);

Route::post('/beneficiary/register', [BeneficiaryAuthController::class, 'store']);
Route::post('/beneficiary/login', [BeneficiaryAuthController::class, 'login']);
Route::get('/beneficiary/check-availability', [BeneficiaryAuthController::class, 'checkAvailability']);

// -------------------- Public Reference Data Routes --------------------
Route::get('/rsbsa/livelihood-categories', [ReferenceDataController::class, 'getLivelihoodCategories']);

// -------------------- Protected routes --------------------
Route::middleware('auth:sanctum')->group(function () {
    // Admin logout
    Route::post('/admin/logout', [AdminSanctumController::class, 'logout']);

    // Beneficiary logout
    Route::post('/beneficiary/logout', [BeneficiaryAuthController::class, 'logout']);

    // Sector CRUD + custom routes
    Route::apiResource('sectors', SectorController::class);
    Route::get('/sectors/check-name', [SectorController::class, 'checkName']);
    Route::get('/sectors/with-trashed', [SectorController::class, 'allWithTrashed']);
    Route::post('/sectors/{id}/restore', [SectorController::class, 'restore']);

    // Coordinator routes
    Route::get('/coordinators', [CoordinatorController::class, 'index']);
    Route::post('/coordinators', [CoordinatorController::class, 'store']);

    // -------------------- Beneficiary Details routes --------------------
    // Beneficiary profile management
    Route::get('/beneficiary-details/{userId}', [BeneficiaryDetailsController::class, 'show']);
    Route::post('/beneficiary-details', [BeneficiaryDetailsController::class, 'store']);
    Route::put('/beneficiary-details/{userId}', [BeneficiaryDetailsController::class, 'update']);
    Route::get('/beneficiary-details/{userId}/verification-status', [BeneficiaryDetailsController::class, 'getVerificationStatus']);
    
    // Admin/Coordinator only routes for beneficiary management
    Route::middleware(['role:admin,coordinator'])->group(function () {
        Route::get('/beneficiaries', [BeneficiaryDetailsController::class, 'index']);
        Route::post('/beneficiary-details/{userId}/verify', [BeneficiaryDetailsController::class, 'verify']);
        Route::post('/beneficiary-details/{userId}/reject', [BeneficiaryDetailsController::class, 'reject']);
    });

    // -------------------- RSBSA Routes (Clean Version) --------------------
    Route::prefix('rsbsa')->group(function () {

        // Beneficiary Details
        Route::prefix('beneficiary-details')->group(function () {
            Route::get('/', [BeneficiaryDetailsController::class, 'index']);
            Route::post('/', [BeneficiaryDetailsController::class, 'store']);
            Route::get('/{id}', [BeneficiaryDetailsController::class, 'show']);
            Route::put('/{id}', [BeneficiaryDetailsController::class, 'update']);
            Route::get('/user/{userId}', [BeneficiaryDetailsController::class, 'getByUserId']);
            Route::get('/check-rsbsa/{rsbsaNumber}', [BeneficiaryDetailsController::class, 'checkRsbsaAvailability']);
        });

        // Farm Profiles
        Route::prefix('farm-profiles')->group(function () {
            Route::post('/', [FarmProfileController::class, 'store']);
            Route::get('/{id}', [FarmProfileController::class, 'show']);
            Route::put('/{id}', [FarmProfileController::class, 'update']);
        });

        // Farm Parcels
        Route::prefix('farm-parcels')->group(function () {
            Route::post('/', [FarmParcelController::class, 'store']);
            Route::post('/bulk', [FarmParcelController::class, 'storeBulk']);
            Route::get('/farm-profile/{farmProfileId}', [FarmParcelController::class, 'getByFarmProfile']);
            Route::put('/{id}', [FarmParcelController::class, 'update']);
            Route::delete('/{id}', [FarmParcelController::class, 'destroy']);
        });

        // Livelihood Categories (Reference Data) - Using ReferenceDataController
        // Route::get('/livelihood-categories', [LivelihoodCategoryController::class, 'index']);

        // Beneficiary Livelihoods
        Route::prefix('beneficiary-livelihoods')->group(function () {
            Route::post('/', [BeneficiaryLivelihoodController::class, 'store']);
            Route::get('/beneficiary/{beneficiaryId}', [BeneficiaryLivelihoodController::class, 'getByBeneficiary']);
        });

        // Activities
        Route::prefix('farmer-activities')->group(function () {
            Route::post('/', [ActivityController::class, 'storeFarmerActivities']);
        });
        
        Route::prefix('fisherfolk-activities')->group(function () {
            Route::post('/', [ActivityController::class, 'storeFisherfolkActivities']);
        });
        
        Route::prefix('farmworker-activities')->group(function () {
            Route::post('/', [ActivityController::class, 'storeFarmworkerActivities']);
        });
        
        Route::prefix('agri-youth-activities')->group(function () {
            Route::post('/', [ActivityController::class, 'storeAgriYouthActivities']);
        });

        // RSBSA Enrollments
        Route::prefix('enrollments')->group(function () {
            Route::post('/', [RsbsaEnrollmentController::class, 'store']);
            Route::get('/user/{userId}', [RsbsaEnrollmentController::class, 'getByUserId']);
        });

        // Reference Data
        Route::get('/sectors', [ReferenceDataController::class, 'getSectors']);
        Route::get('/commodity-categories', [ReferenceDataController::class, 'getCommodityCategories']);
        Route::get('/commodities', [ReferenceDataController::class, 'getCommodities']);
    });
});
