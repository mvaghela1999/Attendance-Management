<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\BusinessMetric;
use App\Models\Leave;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BussinesController extends Controller
{
   public function businessMatrix(Request $request)
{
    $user = $request->user();
    $employee = $user->employee;

    $now = Carbon::now();
    $startOfMonth = $now->copy()->startOfMonth();
    $endOfMonth = $now->copy()->endOfMonth();

    $monthlyRecords = BusinessMetric::where('employee_id', $employee->id)
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->get();

    if ($monthlyRecords->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No business matrix data found for this month.'
        ], 404);
    }

    $todayBusiness = (int) $monthlyRecords->where('created_at', '>=', $now->copy()->startOfDay())
        ->where('created_at', '<=', $now->copy()->endOfDay())
        ->sum('today_business');

    $currentBusiness = (int) $monthlyRecords->sum('today_business');
    $goalBusiness = (int) $monthlyRecords->first()->goal_business;

    $daysInMonth = $now->daysInMonth;
    $completedDays = $now->day;
    $remainingDays = $daysInMonth - $completedDays;

    $averagePerDay = $daysInMonth > 0 ? (int) ($goalBusiness / $daysInMonth) : 0;
    $progressPercentage = $goalBusiness > 0 ? (int) (($currentBusiness / $goalBusiness) * 100) : 0;

    return response()->json([
        'status' => true,
        'data' => [
            'today_business' => $todayBusiness,
            'current_business' => $currentBusiness,
            'goal_business' => $goalBusiness,
            'average_per_day' => $averagePerDay,
            'completed_days' => (int) $completedDays,
            'remaining_days' => (int) $remainingDays,
            'monthly_average' => $averagePerDay,
            'progress_percentage' => $progressPercentage
        ]
    ]);
}


    public function requestLeave(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        $validator = Validator::make($request->all(), [
            'leave_type' => 'required|in:free,paid',
            'reason' => 'nullable|string|max:500',
            'request_date' => ['required', 'regex:/^\d{2}-\d{2}-\d{4}$/'],
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $requestDate = Carbon::createFromFormat('d-m-Y', $request->request_date)->format('Y-m-d');
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid date format. Please use d-m-Y.',
            ], 422);
        }

        $leave = Leave::create([
            'employee_id' => $employee->id,
            'leave_type' => $request->leave_type,
            'reason' => $request->reason,
            'request_date' => $requestDate,
            'status' => 'pending',
            'is_read' => 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Leave request submitted successfully.',
            'data' => $leave
        ]);
    }

    // public function updateLeaveStatus(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'status' => 'required|in:approved,rejected',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Validation failed.',
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     $leave = Leave::find($id);

    //     if (!$leave) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Leave request not found.'
    //         ], 404);
    //     }

    //     $leave->status = $request->status;
    //     $leave->leave_approved_by = User::whereRole('admin')->first()->id; // optional: set approver
    //     $leave->is_read = true;
    //     $leave->save();

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Leave status updated successfully.',
    //         'data' => $leave
    //     ]);
    // }

    public function leaveList(Request $request)
    {
         $user = $request->user();
        $employee = $user->employee;

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee profile not found.'
            ], 404);
        }
        $notifications = Notification::select('message', 'notification_date')
        ->orderBy('notification_date', 'desc')
        ->get()
        ->map(function ($notification) {
            return [
                'message' => $notification->message,
                'notification_date' => $notification->notification_date,
            ];
        });


        $leaves = Leave::with('approver:id,name') // Eager load approver with only id and name
            ->where('employee_id', $employee->id)
            ->orderBy('request_date', 'desc')
            ->get()
            ->map(function ($leave) {
                return [
                    'id' => $leave->id,
                    'employee_id' => $leave->employee_id,
                    'leave_type' => $leave->leave_type,
                    'reason' => $leave->reason,
                    'request_date' => $leave->request_date,
                    'status' => $leave->status,
                    'is_read' => $leave->is_read,
                    'leave_approved_by' => $leave->leave_approved_by,
                    'created_at' => $leave->created_at,
                    'updated_at' => $leave->updated_at,
                ];
            });

        return response()->json([
            'status' => true,
            'data' => $leaves,
            'notifications' => $notifications,
        ]);
    }



    public function setGoal(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        $request->validate([
            'goal_business' => 'required|numeric|min:0',
        ]);

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $existingGoal = BusinessMetric::where('employee_id', $employee->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->first();

        if ($existingGoal) {
            $existingGoal->goal_business = $request->goal_business;
            $existingGoal->save();

            return response()->json([
                'status' => true,
                'message' => 'Goal updated successfully.',
                'data' => $existingGoal
            ]);
        }

        $goal = BusinessMetric::create([
            'employee_id' => $employee->id,
            'goal_business' => $request->goal_business,
            'today_business' => 0,
            'current_business' => 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Goal set successfully.',
            'data' => $goal
        ]);
    }

    public function getGoal(Request $request)
{
    $user = $request->user();
    $employee = $user->employee;

    $startOfMonth = Carbon::now()->startOfMonth();
    $endOfMonth = Carbon::now()->endOfMonth();

    $goal = BusinessMetric::where('employee_id', $employee->id)
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->first();

    if ($goal) {
        return response()->json([
            'status' => true,
            'message' => 'Goal fetched successfully.',
            'data' => $goal,
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'No goal set for this month.',
            'data' => null,
        ]);
    }

}


}
