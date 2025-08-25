<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\WorkDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WorkReportController extends Controller
{
    //
    public function workStore(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        $validator = Validator::make($request->all(), [
            'total_call' => 'required|integer|min:0',
            'total_msg' => 'required|integer|min:0',
            'new_customer' => 'required|integer|min:0',
            'today_business' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        WorkDetail::create([
            'employee_id' => $employee->id,
            'total_call' => $request->total_call,
            'total_msg' => $request->total_msg,
            'new_customer' => $request->new_customer,
            'today_business' => $request->today_business,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Work report submitted successfully.'
        ]);
    }

    // GET - List all work reports of the logged-in employee
    public function worklist(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        $reports = Workdetail::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                 $item->formatted_created_at = Carbon::parse($item->created_at)->format('d-m-Y');
                return $item;
            });

        return response()->json([
            'status' => true,
            'data' => $reports
        ]);
    }
}
