<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $employeeIds = DB::table('employees')->pluck('id');

        // Insert 20 notifications per employee
        foreach ($employeeIds as $employeeId) {
            for ($i = 0; $i < 20; $i++) {
                $notificationDate = $faker->dateTimeBetween('-1 month', 'now');

                DB::table('notifications')->insert([
                    'employee_id' => $employeeId,
                    'message' => $faker->sentence(8),
                    'status' => $faker->randomElement(['unread', 'read']),
                    'notification_date' => $notificationDate,
                    'created_at' => $notificationDate,
                    'updated_at' => $notificationDate,
                ]);
            }
        }

        $startDate = Carbon::create(2025, 7, 1);
        $endDate = Carbon::create(2025, 7, 30);

        // Insert work_details: 30 records per employee for July 2025
        foreach ($employeeIds as $employeeId) {
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                DB::table('work_details')->insert([
                    'employee_id' => $employeeId,
                    'total_call' => $faker->numberBetween(0, 20),
                    'total_msg' => $faker->numberBetween(0, 50),
                    'new_customer' => $faker->numberBetween(0, 5),
                    'today_business' => $faker->randomFloat(2, 0, 10000),
                    'created_at' => $date->format('Y-m-d') . ' 09:00:00',
                    'updated_at' => $date->format('Y-m-d') . ' 09:00:00',
                ]);
            }
        }

        // Insert 50 random leave requests
        foreach (range(1, 50) as $i) {
            $employeeId = $faker->randomElement($employeeIds);
            $approvers = array_diff($employeeIds->toArray(), [$employeeId]);
            $leaveApprovedBy = $faker->randomElement($approvers);

            $requestDate = $faker->dateTimeBetween('2025-07-01', '2025-07-31')->format('Y-m-d');

            DB::table('leaves')->insert([
                'employee_id' => $employeeId,
                'leave_type' => $faker->randomElement(['free', 'paid']),
                'reason' => $faker->sentence(10),
                'request_date' => $requestDate,
                'leave_approved_by' => $faker->randomElement([$leaveApprovedBy, null]),
                'status' => $faker->randomElement(['pending', 'approved', 'rejected']),
                'is_read' => $faker->boolean(),
                'created_at' => $requestDate . ' 09:00:00',
                'updated_at' => $requestDate . ' 09:00:00',
            ]);
        }

        // Insert business_metrics with fixed goal_business per employee for July 2025
        foreach ($employeeIds as $employeeId) {
            $goalBusiness = $faker->randomFloat(2, 80000, 150000);
            $currentBusiness = 0;

            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $todayBusiness = $faker->randomElement([0, $faker->randomFloat(2, 500, 5000)]);
                $currentBusiness += $todayBusiness;

                DB::table('business_metrics')->insert([
                    'employee_id' => $employeeId,
                    'today_business' => $todayBusiness,
                    'current_business' => $currentBusiness,
                    'goal_business' => $goalBusiness,
                    'created_at' => $date->format('Y-m-d') . ' 09:00:00',
                    'updated_at' => $date->format('Y-m-d') . ' 09:00:00',
                ]);
            }
        }

        // Insert attendances for 30 random days in July 2025 per employee
        foreach ($employeeIds as $employeeId) {
            $dates = collect(range(1, 31))->shuffle()->take(30);

            foreach ($dates as $day) {
                $date = "2025-07-" . str_pad($day, 2, '0', STR_PAD_LEFT);
                $status = $faker->randomElement(['present', 'leave']);

                $checkIn = $status === 'present' ? $faker->time('H:i:s', '09:30:00') : null;
                $checkOut = $status === 'present' ? $faker->time('H:i:s', '18:30:00') : null;

                DB::table('attendances')->insert([
                    'employee_id' => $employeeId,
                    'date' => $date,
                    'status' => $status,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'is_last_action' => $status === 'present' ? $faker->randomElement([0, 1]) : null,
                    'late_by' => $status === 'present' ? $faker->randomElement([0, 1]) : null,
                    'early_leave' => $status === 'present' ? $faker->randomElement([10, 20, 30]) : null,
                    'is_half_day' => $status === 'present' ? $faker->randomElement([0, 1]) : null,
                    'latitude' => $status === 'present' ? $faker->randomFloat(7, 21.0000000, 23.0000000) : null,
                    'longitude' => $status === 'present' ? $faker->randomFloat(7, 72.0000000, 74.0000000) : null,
                    'created_at' => $date . ' 09:00:00',
                    'updated_at' => $date . ' 09:00:00',
                ]);
            }
        }
    }
}
