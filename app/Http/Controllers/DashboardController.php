<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();

        $newEmployees = Employee::whereMonth('created_at', now()->month)->count();
        // $averageSalary = Employee::avg('salary');

        // Monthly Employee Growth
        $employeesByMonth = Employee::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month');

        // Department Distribution
        $departmentData = Department::withCount('employee')->get();

        // Daily New Employees
        $newEmployeesChart = Employee::select(
            DB::raw('DAY(created_at) as day'),
            DB::raw('COUNT(*) as count')
        )
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->groupBy('day')
            ->pluck('count', 'day');


$employeeId = Employee::where('user_id', auth()->id())->value('id');        
      

        $balances = EmployeeLeaveBalance::with('leaveType')
            ->where('employee_id', $employeeId)
            ->get();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'newEmployees',
            'employeesByMonth',
            'departmentData',
            'newEmployeesChart',
            'balances'
        ));
    }
}
