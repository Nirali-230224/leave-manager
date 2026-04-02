<?php

namespace App\Http\Controllers;

use App\Mail\LeaveApproveRejectMail;
use App\Mail\LeaveStatusMail;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\Leave;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Scalar\String_;

class LeaveController extends Controller
{
    public function index(Request $request)
    {

        // $leaves = Leave::paginate(10);
        if (Auth::user()->hasRole('employee')) {

            // Employee sees only their leaves
            $leaves = Auth::user()->employee->leaves;
        } else {

            // Admin / HR sees all leaves
            $leaves = Leave::with('employee')->get();
        }


        $employees = Employee::with('employee');


        $employeesdata = Employee::all();
        return view('leave.index', compact('leaves', 'employees', 'employeesdata'));
    }

    public function add()
    {

        $employees = Employee::all();
        $leaveTypes = LeaveType::all();

        return view('leave.add', compact('employees', 'leaveTypes'));
    }

    public function store(Request $request)
    {

        $balance = EmployeeLeaveBalance::where('employee_id', $request->employee_id)
            ->where('leave_type_id', $request->leave_type_id)
            ->first();
        if (!$balance) {
            return back()->with('error', 'Leave balance not found');
        }

        if ($balance->balance_leave < $request->total_days) {
            return back()->with('error', 'Not enough leave balance');
        }

        $validatedata = Validator::make($request->all(), [
            'leave_type_id'    =>  'required',
            'employee_id'   =>  'required',
            'reason'        =>  'required',
            'start_date'    =>  'required',
            'end_date'      =>  'required',
            'total_days'    =>  'required',
        ]);

        if ($validatedata->fails()) {
            return redirect()->back()->withErrors($validatedata)->withInput();
        }
        $request->merge(['status' => 'pending']);


        $leaves = Leave::create($request->all());

        Mail::to('niralitandel2302@gmail.com')->send(new LeaveStatusMail($leaves));

        return redirect()->route('leaves.index')->with('success', 'Leave addded successfull');
    }

    public function edit($id)
    {

        $leaves = Leave::find($id);
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();

        return view('leave.add', compact('leaves', 'employees', 'leaveTypes'));
    }

    public function update(Request $request, String $id)
    {
        $validatedata = Validator::make($request->all(), [
            'leave_type_id'    =>  'required',
            'employee_id'   =>  'required',
            'reason'        =>  'required',
            'start_date'    =>  'required',
            'end_date'      =>  'required',
            'total_days'    =>  'required',
        ]);

        if ($validatedata->fails()) {
            return redirect()->back()->withErrors($validatedata)->withInput();
        }
        $leaves = Leave::findOrFail($id);

        $leaves->update([
            'leave_type'    =>  $request->leave_type,
            'employee_id'   =>  $request->employee_id,
            'reason'        =>  $request->reason,
            'start_date'    =>  $request->start_date,
            'end_date'      =>  $request->end_date,
            'total_days'    =>  $request->total_days,
            'status'        =>  $request->status,
        ]);

        return redirect()->route('leaves.index')->with('success', 'Leave updated successfully');
    }

    public function delete(String $id)
    {

        $leaves = Leave::findOrFail($id);

        $leaves->delete();

        return redirect()->route('leaves.index')->with('success', 'Deleted successfully');
    }

    public function approve($id)
    {
        $leave = Leave::findOrFail($id);

        $leave->status = 'approved';
        $leave->save();

        $balance = EmployeeLeaveBalance::where('employee_id', $leave->employee_id)
            ->where('leave_type_id', $leave->leave_type_id)
            ->first();

        if ($balance) {
            $balance->used_leave += $leave->total_days;
            $balance->balance_leave -= $leave->total_days;
            $balance->save();
        }

        return redirect()->back()->with('success', 'Leave approved successfully');
    }

    public function reject($id)
    {
        $leave = Leave::findOrFail($id);

        $leave->status = 'rejected';
        $leave->save();

        Mail::to($leave->employee->email)
            ->send(new LeaveApproveRejectMail($leave));

        return redirect()->back()->with('success', 'Leave Rejected');
    }

    public function leaveSummary()
    {
        $employees = Employee::with('leaveBalances.leaveType')->get();

        return view('reports.leave_summary', compact('employees'));
    }

    public function leaveHistory()
    {
        $leaves = Leave::with('employee', 'leaveType')->latest()->get();

        return view('reports.leave_history', compact('leaves'));
    }
}
