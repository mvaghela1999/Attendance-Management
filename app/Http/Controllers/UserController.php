<?php

namespace App\Http\Controllers;

use App\Models\BusinessMetric;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('index'); // or 'dashboard'
        }
        return view('login'); // your login.blade.php view
    }

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/index');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function index()
    {
        $employees = Employee::count();

        $businessGoals = BusinessMetric::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->pluck('goal_business');
        $businessCurrent = BusinessMetric::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->pluck('current_business');

        $monthlyBusinessSum = BusinessMetric::whereMonth('created_at', Carbon::now()->month)
        ->whereYear('created_at', Carbon::now()->year)
        ->pluck('today_business')
        ->sum();

        $businessGoalSum = $businessGoals->sum();   
        $businessCurrentSum = $businessCurrent->sum();

        $businessSum = $businessGoals->sum();
        $businessAvg = $businessGoalSum > 0
            ? round(($businessCurrentSum / $businessGoalSum) * 100, 2)
            : 0;

        $cards = [
            [
                'label' => 'Employee',
                'value' => $employees,
                'growth' => '+1',
                'icon' => 'fa-users'
            ],
            [
                'label' => 'Business',
                'value' => $monthlyBusinessSum,
                'growth' => 'This month',
                'icon' => 'fa-tasks'
            ],
            [
                'label' => 'Percentage',
                'value' => round($businessAvg, 2) . '%',
                'growth' => 'This month',
                'icon' => 'fa-calendar-alt'
            ]
        ];
        return view('index', compact('cards'));
    }
    
}
