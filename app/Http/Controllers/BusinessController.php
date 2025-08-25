<?php

namespace App\Http\Controllers;

use App\Models\BusinessMetric;
use App\Models\Leave;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    //
    public function index()
    {
        $business = BusinessMetric::all();
        return view('business', ['bussiness' => $business]);
    }

    public function leaveList()
    {
        $liveList = Leave::with('leaveType')->get();
        return view('leavepage', ['leavelist' => $liveList]);
    }


}
