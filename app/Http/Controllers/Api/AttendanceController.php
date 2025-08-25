<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\OfficeTimeTable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    private static function user()
    {
        return Auth::user();
    }
    public function markCheckInOut(Request $request)
    {
        $user = self::user();
        $employee = $user->employee;
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();
        $mytime = Carbon::now();


        $request->validate([
            'status' => 'required|in:present,leave,holiday'
        ]);

        $last = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->where('is_last_action', true)
            ->orderByDesc('id')
            ->first();

        $officeTime = OfficeTimeTable::first();
        $startTime = Carbon::parse($officeTime->start_time);
        $closeTime = Carbon::parse($officeTime->close_time);

        $isCheckIn = true;
        if ($last && $last->check_in && !$last->check_out) {
            $isCheckIn = false;
        } elseif ($last && $last->check_out) {
            $isCheckIn = true;
        }

        if (!$isCheckIn && (!$last || !$last->check_in)) {
            return response()->json([
                'status' => false,
                'message' => 'Cannot check out without checking in first.'
            ], 400);
        }

        // Mark all previous last actions false
        Attendance::where('employee_id', $employee->id)
            ->where('is_last_action', true)
            ->update(['is_last_action' => false]);

        $lateBy = 0;
        $earlyLeave = null;

        if ($isCheckIn) {
            if ($now->gt($startTime)) {
                $lateBy = 1;
            }

            // Update early leave minutes for previous record
            $previousCheckout = Attendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->whereNotNull('check_out')
                ->whereNull('early_leave')
                ->latest('id')
                ->first();

            if ($previousCheckout && $now->gt(Carbon::parse($previousCheckout->check_out))) {
                $earlyLeaveDuration = Carbon::parse($previousCheckout->check_out)->diffInMinutes($now);
                $previousCheckout->early_leave = $earlyLeaveDuration;
                $previousCheckout->save();
            }
        } else {
            // If checking out before official close time, count early leave
            if ($now->lt($closeTime)) {
            $earlyLeaveMinutes = $closeTime->diffInMinutes($now);
$earlyLeave = $earlyLeaveMinutes >= 1 ? (int) $earlyLeaveMinutes : null;

        }
        }

        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'status' => $request->status,
            'check_in' => $isCheckIn ? $now->format('H:i:s') : null,
            'check_out' => !$isCheckIn ? $now->format('H:i:s') : null,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'is_last_action' => true,
            'late_by' => $lateBy,
            'early_leave' => $earlyLeave,

        ]);

        AttendanceLog::create([
            'attendance_id' => $attendance->id,
            'type' => $isCheckIn ? 'in' : 'out',
        ]);

        if ($isCheckIn && $lateBy == 1) {
            AttendanceLog::create([
                'attendance_id' => $attendance->id,
                'type' => 'late_by',
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => $isCheckIn ? 'Checked in at ' . $attendance->check_in : 'Checked out at ' . $attendance->check_out,
            'data' => $attendance
        ]);
    }

    public function getTodayStatus()
    {
        $user = self::user();
        $employee = $user->employee;
        $today = Carbon::today()->toDateString();

        $last = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->where('is_last_action', true)
            ->first();

        $status = 'Not Checked In';
        if ($last) {
            $status = ($last->check_in && !$last->check_out) ? 'Checked In' : 'Checked Out';
        }

        return response()->json([
            'status' => true,
            'data' => ['attendance_status' => $status]
        ]);
    }

    public function getTodayLogs()
    {
        $user = self::user();
        $employee = $user->employee;
        $today = Carbon::today()->toDateString();

        $records = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->orderBy('id', 'desc')
            ->get(['check_in', 'check_out', 'status', 'created_at']);

        $logs = [];

        foreach ($records as $rec) {
            if ($rec->check_in) {
                $logs[] = [
                    'status' => 'Checked In',
                    'time' => Carbon::createFromFormat('H:i:s', $rec->check_in)->format('h:i A'),
                    'date' => Carbon::parse($rec->created_at)->format('d M Y'),
                ];
            }

            if ($rec->check_out) {
                $logs[] = [
                    'status' => 'Checked Out',
                    'time' => Carbon::createFromFormat('H:i:s', $rec->check_out)->format('h:i A'),
                    'date' => Carbon::parse($rec->created_at)->format('d M Y'),
                ];
            }
        }

        return response()->json([
            'status' => true,
            'data' => $logs,
        ]);
    }




 public function attendacelist(Request $request)
{
    $user = self::user();
    $employee = $user->employee;

    // Base query with logs eager loaded
    $query = Attendance::with('logs')->where('employee_id', $employee->id);

    // Apply optional date filter
    if ($request->filled('date')) {
        try {
            $date = Carbon::parse($request->date)->toDateString();
            $query->whereDate('date', $date);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid date format. Use YYYY-MM-DD.',
            ], 400);
        }
    }

    // Fetch working hours from office timetable
    $officeWorkingHoursDecimal = 8; // default
    $workingHourRecord = OfficeTimeTable::latest()->first();
    if ($workingHourRecord && $workingHourRecord->working_hours) {
        [$hr, $min] = explode(':', $workingHourRecord->working_hours);
        $officeWorkingHoursDecimal = (int)$hr + ((int)$min / 60);
    }

    $attendacelist = $query->orderBy('created_at', 'desc')->get()->map(function ($att) use ($officeWorkingHoursDecimal) {
        $date = Carbon::parse($att->date)->toDateString();
        $workedHoursFormatted = '0hrs 0min';
        $extraHoursFormatted = '0hrs 0min';

        // Filter and sort logs by time to ensure correct pairing
        $logs = $att->logs->sortBy('created_at');

        // Calculate total worked time by pairing 'in' and 'out' logs
        $totalSeconds = 0;
        $checkInTime = null;
        foreach ($logs as $log) {
            if ($log->type === 'in') {
                $checkInTime = Carbon::parse($log->created_at);
            } elseif ($log->type === 'out' && $checkInTime) {
                $checkOutTime = Carbon::parse($log->created_at);
                $totalSeconds += $checkOutTime->diffInSeconds($checkInTime);
                $checkInTime = null; // Reset for the next pair
            }
        }

        // Handle case where last entry is a check-in without a corresponding checkout (e.g., still at work)
        if ($checkInTime) {
            $totalSeconds += now()->diffInSeconds($checkInTime);
        }

        if ($totalSeconds > 0) {
            $workedHoursDecimal = $totalSeconds / 3600;
            $extraHoursDecimal = max(0, $workedHoursDecimal - $officeWorkingHoursDecimal);

            // Format worked hours
            $workedHours = (int) floor($workedHoursDecimal);
            $workedMinutes = (int) round(($workedHoursDecimal - $workedHours) * 60);
            $workedHoursFormatted = "{$workedHours}hrs {$workedMinutes}min";

            // Format extra hours
            if ($extraHoursDecimal > 0) {
                $extraHours = (int) floor($extraHoursDecimal);
                $extraMinutes = (int) round(($extraHoursDecimal - $extraHours) * 60);
                $extraHoursFormatted = "{$extraHours}hrs {$extraMinutes}min";
            }
        }

        return [
            'id' => $att->id,
            'date' => Carbon::parse($att->date)->format('d-m-Y'),
            'check_in' => $att->check_in,
            'check_out' => $att->check_out,
            'status' => $att->status,
            'late_by' => $this->formatToMinutesOnly($att->late_by),
            'early_leave' => $this->formatToMinutesOnly($att->early_leave),
            'latitude' => $att->latitude,
            'longitude' => $att->longitude,
            'worked_hours' => $workedHoursFormatted,
            'extra_hours' => $extraHoursFormatted,
            'logs' => $att->logs->map(function ($log) {
                return [
                    'type' => $log->type,
                    'time' => Carbon::parse($log->created_at)->format('H:i:s'),
                ];
            }),
        ];
    });

    return response()->json([
        'status' => true,
        'data' => $attendacelist
    ]);
}




    function formatToMinutesOnly($minutes)
    {
        if (is_null($minutes) || $minutes < 1) {
            return '0 min';
        }

        $wholeMinutes = floor($minutes);
        return "{$wholeMinutes} min";
    }





}
