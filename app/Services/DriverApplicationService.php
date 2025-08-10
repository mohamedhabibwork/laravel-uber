<?php

namespace App\Services;

use App\Enums\DriverApplicationStatus;
use App\Enums\DriverStatus;
use App\Enums\LoginType;
use App\Models\Driver;
use App\Models\DriverApplication;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DriverApplicationService
{
    /**
     * Approve a driver application and create driver profile
     */
    public function approveApplication(DriverApplication $application): bool
    {
        return DB::transaction(function () use ($application) {
            try {
                // Update application status
                $application->update([
                    'status' => DriverApplicationStatus::APPROVED,
                    'reviewed_at' => now(),
                    'reviewed_by' => \Illuminate\Support\Facades\Auth::id(),
                ]);

                // Update user login type to driver
                $application->user->update([
                    'login_type' => LoginType::DRIVER,
                ]);

                // Create driver profile
                $driver = Driver::create([
                    'user_id' => $application->user_id,
                    'license_number' => $application->license_number,
                    'license_expiry' => $application->license_expiry,
                    'status' => DriverStatus::ACTIVE,
                    'rating' => 0,
                    'total_trips' => 0,
                    'total_earnings' => 0,
                    'current_location' => [
                        'lat' => 0,
                        'lng' => 0,
                    ],
                    'is_online' => false,
                    'last_online_at' => null,
                ]);

                // Create vehicle for the driver
                Vehicle::create([
                    'driver_id' => $driver->id,
                    'make' => $application->vehicle_make,
                    'model' => $application->vehicle_model,
                    'year' => $application->vehicle_year,
                    'color' => $application->vehicle_color,
                    'license_plate' => $application->vehicle_license_plate,
                    'vin' => $application->vehicle_vin,
                    'vehicle_type' => $application->vehicle_type,
                    'capacity' => $application->vehicle_capacity,
                    'is_active' => true,
                    'registration_expiry' => now()->addYears(2),
                    'insurance_expiry' => now()->addYears(1),
                ]);

                // Create wallet for the driver
                $driver->wallet()->create([
                    'currency' => 'USD',
                    'balance' => 0,
                ]);

                Log::info('Driver application approved', [
                    'application_id' => $application->id,
                    'user_id' => $application->user_id,
                    'driver_id' => $driver->id,
                ]);

                return true;
            } catch (\Exception $e) {
                Log::error('Failed to approve driver application', [
                    'application_id' => $application->id,
                    'error' => $e->getMessage(),
                ]);
                throw $e;
            }
        });
    }

    /**
     * Reject a driver application
     */
    public function rejectApplication(DriverApplication $application, string $reason): bool
    {
        return DB::transaction(function () use ($application, $reason) {
            try {
                $application->update([
                    'status' => DriverApplicationStatus::REJECTED,
                    'reviewed_at' => now(),
                    'reviewed_by' => \Illuminate\Support\Facades\Auth::id(),
                    'rejection_reason' => $reason,
                ]);

                Log::info('Driver application rejected', [
                    'application_id' => $application->id,
                    'user_id' => $application->user_id,
                    'reason' => $reason,
                ]);

                return true;
            } catch (\Exception $e) {
                Log::error('Failed to reject driver application', [
                    'application_id' => $application->id,
                    'error' => $e->getMessage(),
                ]);
                throw $e;
            }
        });
    }

    /**
     * Withdraw a driver application
     */
    public function withdrawApplication(DriverApplication $application): bool
    {
        return DB::transaction(function () use ($application) {
            try {
                $application->update([
                    'status' => DriverApplicationStatus::WITHDRAWN,
                ]);

                Log::info('Driver application withdrawn', [
                    'application_id' => $application->id,
                    'user_id' => $application->user_id,
                ]);

                return true;
            } catch (\Exception $e) {
                Log::error('Failed to withdraw driver application', [
                    'application_id' => $application->id,
                    'error' => $e->getMessage(),
                ]);
                throw $e;
            }
        });
    }

    /**
     * Check if a user can apply to be a driver
     */
    public function canUserApply(User $user): bool
    {
        // User must be a passenger
        if (!$user->isPassenger()) {
            return false;
        }

        // User must not already have a driver profile
        if ($user->hasDriverProfile()) {
            return false;
        }

        // User must not have a pending application
        if ($user->hasPendingApplication()) {
            return false;
        }

        return true;
    }

    /**
     * Get application statistics
     */
    public function getApplicationStats(): array
    {
        return [
            'total' => DriverApplication::count(),
            'pending' => DriverApplication::where('status', DriverApplicationStatus::PENDING)->count(),
            'approved' => DriverApplication::where('status', DriverApplicationStatus::APPROVED)->count(),
            'rejected' => DriverApplication::where('status', DriverApplicationStatus::REJECTED)->count(),
            'withdrawn' => DriverApplication::where('status', DriverApplicationStatus::WITHDRAWN)->count(),
        ];
    }
}
