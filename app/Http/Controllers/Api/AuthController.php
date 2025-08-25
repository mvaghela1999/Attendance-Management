<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\BusinessMetric;
use App\Models\OfficeTimeTable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        info('hello');
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $credentials['email'])->where('role', 'employee')->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    public function getProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
            ], 401);
        }
        /** @var \App\Models\User $user */
        $user->load('employee'); // Eager load related employee info

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'employee_code' => $user->employee->employee_code ?? null,
                'phone' => $user->employee->phone ?? null,
                'address' => $user->employee->address ?? null,
                'joining_date' => $user->employee->joining_date ?? null,
                'department' => $user->employee->department->name ?? null,
                'designation' => $user->employee->designation->title ?? null,
            ]
        ]);
    }

public function homepageapi(Request $request)
{
    $user = Auth::user();
    $employee = $user->employee;

    $today = Carbon::today();
    $now = Carbon::now();

    // Get office working hours (default 8 hours)
    $officeWorkingHoursDecimal = 8;
    $workingHourRecord = OfficeTimeTable::latest()->first();
    if ($workingHourRecord && $workingHourRecord->working_hours) {
        [$hr, $min] = explode(':', $workingHourRecord->working_hours);
        $officeWorkingHoursDecimal = (int)$hr + ((int)$min / 60);
    }

    $todayDate = $today->format('Y-m-d'); // Fixed here - date only string

    // Get today's attendance for check-in/out
    $attendance = Attendance::where('employee_id', $employee->id)
        ->whereDate('date', $today)
        ->first();

    $checkIn = $attendance?->check_in;
    $checkOut = $attendance?->check_out;

    // Calculate today's extra hours
    $extraHoursFormatted = '0hrs 0min';
    if ($checkIn && $checkOut) {
        $checkInTime = Carbon::parse($todayDate . ' ' . $checkIn);
        $checkOutTime = Carbon::parse($todayDate . ' ' . $checkOut);
        if ($checkOutTime->lt($checkInTime)) {
            $checkOutTime->addDay();
        }
        $workedSeconds = $checkOutTime->diffInSeconds($checkInTime);
        $workedHoursDecimal = $workedSeconds / 3600;
        $extraHoursDecimal = max(0, $workedHoursDecimal - $officeWorkingHoursDecimal);
        if ($extraHoursDecimal > 0) {
            $extraHours = (int) floor($extraHoursDecimal);
            $extraMinutes = (int) round(($extraHoursDecimal - $extraHours) * 60);
            $extraHoursFormatted = "{$extraHours}hrs {$extraMinutes}min";
        }
    }

    $startOfMonth = $now->startOfMonth()->toDateString();
    $endOfMonth = $now->endOfMonth()->toDateString();

    $monthlyAttendances = Attendance::where('employee_id', $employee->id)
        ->whereBetween('date', [$startOfMonth, $endOfMonth])
        ->get();

    // Ensure working hours are up-to-date
    $officeWorkingHoursDecimal = 8; // Default
    $workingHourRecord = OfficeTimeTable::latest()->first();
    if ($workingHourRecord && $workingHourRecord->working_hours) {
        [$hr, $min] = explode(':', $workingHourRecord->working_hours);
        $officeWorkingHoursDecimal = (int)$hr + ((int)$min / 60);
    }

    $monthlyExtraSeconds = 0;

  foreach ($monthlyAttendances as $att) {
    if ($att->check_in && $att->check_out) {
        $date = Carbon::parse($att->date)->format('Y-m-d');

        $checkInTime = Carbon::parse($date . ' ' . $att->check_in);
        $checkOutTime = Carbon::parse($date . ' ' . $att->check_out);

        // Fix overnight shifts: If checkout <= checkin, add one day to checkout
        if ($checkOutTime->lessThanOrEqualTo($checkInTime)) {
            $checkOutTime->addDay();
        }

        $workedSeconds = $checkOutTime->diffInSeconds($checkInTime);
        $workedHoursDecimal = $workedSeconds / 3600;

        // Calculate extra hours beyond office hours
        $extraHoursDecimal = max(0, abs($workedHoursDecimal) - $officeWorkingHoursDecimal);

        info("Date: {$att->date}, Check-in: {$att->check_in}, Check-out: {$att->check_out}, Worked Hours: {$workedHoursDecimal}, Office Hours: {$officeWorkingHoursDecimal}, Extra Hours: {$extraHoursDecimal}");

        $monthlyExtraSeconds += $extraHoursDecimal * 3600;
    }
}


    $monthlyExtraHours = (int) floor($monthlyExtraSeconds / 3600);
    $monthlyExtraMinutes = (int) round(($monthlyExtraSeconds % 3600) / 60);
    $monthlyExtraFormatted = "{$monthlyExtraHours}hrs {$monthlyExtraMinutes}min";

    info('Monthly Extra Hours: ' . $monthlyExtraFormatted);

    // Business data calculations
    $monthlyRecords = BusinessMetric::where('employee_id', $employee->id)
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->get();

    $todayBusiness = $monthlyRecords
        ->where('created_at', '>=', $today->startOfDay())
        ->where('created_at', '<=', $today->endOfDay())
        ->sum('today_business');

    $totalBusiness = $monthlyRecords->sum('today_business');
    $goalBusiness = $monthlyRecords->first()?->goal_business ?? 0;
    $monthlyAverage = $goalBusiness > 0 ? round(($totalBusiness / $goalBusiness) * 100, 2) : 0;

    $salary = 10000;
    $bussinessmultiple = $salary > 0 ? intval($totalBusiness / $salary) : 0;

    $monthName = $now->format('F Y');

    return response()->json([
        'status' => true,
        'data' => [
            'username' => $user->name,
            'current_date' => $today->format('d F Y'),
            'month' => $monthName,
            'attendance' => [
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'extra_hours' => $extraHoursFormatted,
                'monthly_extra_hours' => $monthlyExtraFormatted,
            ],
            'business' => [
                'today_business' => $todayBusiness,
                'monthly_total' => $totalBusiness,
                'monthly_average' => $monthlyAverage,
                'goal_business' => $goalBusiness,
                'bussinessmultiple' => $bussinessmultiple,
            ]
        ]
    ]);
}


}
