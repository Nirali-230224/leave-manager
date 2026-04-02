<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\EmployeeCreatedMail;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index()
    {

        $employees = Employee::all();

        return response()->json([
            'status'    =>  true,
            'data'  =>  $employees,
        ]);
    }

    public function store(Request $request)
    {

        $validatedata = Validator::make($request->all(), [
            'name'  =>  'required',
            'email' =>  'required|unique:employees',
            'mobile'    =>  'required|unique:employees',
            'department'    =>  'required',
            'designation'   =>  'required',
            'status'    =>  'required',
            'joining_date'  =>  'required',
            'salary'    =>  'required',
            'address'   =>  'required',
        ]);

        if ($validatedata->fails()) {
            return redirect()->back()->withErrors($validatedata)->withInput();
        }

        $employees = $request->all();

        if ($request->hasFile('photo')) {
            $file = $request->photo;
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/employees', $fileName, 'public');

            $employees['photo'] = 'employees/' . $fileName;
        }
        //  dd($employees);

        $employee = Employee::create($employees);

        if ($employee->status == 'active') {
            Mail::to($employee->email)->send(new EmployeeCreatedMail($employee));
        }

        return response()->json([
            'status'    =>  true,
            'data'  =>  $employees
        ]);
    }

    public function update(Request $request, $id)
    {

        $validatedata = Validator::make($request->all(), [
            'name'  =>  'required',
            'email' =>  'required',
            'mobile'    =>  'required',
            'department'    =>  'required',
            'designation'   =>  'required',
            'status'    =>  'required',
            'joining_date'  =>  'required',
            'salary'    =>  'required',
            'address'   =>  'required',
        ]);

        if ($validatedata->fails()) {
            return redirect()->back()->withErrors($validatedata)->withInput();
        }

        $employees = Employee::find($id);

        $data = $request->all();


        if ($request->hasFile('photo')) {
            $file = $request->photo;
            $fileName = time() . '.' . $file->getClientOriginalExtension();

            $file->storeAs('public/employees', $fileName, 'public');
            $data['photo'] = 'employees/' . $fileName;
        }

        $employees->update($data);


        // $employees->update([
        //     'name'  => $request->name,
        //     'email' =>  $request->email,
        //     'mobile'    =>  $request->mobile,
        //     'department'    =>  $request->department,
        //     'designation'   =>  $request->designation,
        //     'status'    =>  $request->status,
        // ]);
        return response()->json([
            'status'    =>  true,
            'data'  =>  $employees
        ]);
    }

    public function delete(String $id)
    {

        $employees = Employee::findOrFail($id);

        $employees->delete();

       return response()->json([
            'status'    =>  true,
            'data'  =>  $employees
        ]);
    }

}
