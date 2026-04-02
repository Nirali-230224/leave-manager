<?php

namespace App\Http\Controllers;

use App\Mail\EmployeeCreatedMail;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail as FacadesMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {

        $employees = Employee::with('departmentData');

        if ($request->search) {
            $employees->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->department) {
            $employees->where('department', $request->department);
        }
        if ($request->joining_date) {
            $employees->where('joining_date', $request->joining_date);
        }
        
        $employees = $employees->paginate(10);

        $departments = Department::all();
        return view('employees.index', compact('employees', 'departments'));
    }

    public function add()
    {

        $departments = Department::all();

        return view('employees.add', compact('departments'));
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

        $users = User::create([
            'name'  =>  $request->name,
            'email' =>  $request->email,
            'role'  =>  $request->role,
            'password'  =>  Hash::make('12345678'),
        ]);

        $employees = Employee::create([
            'name'  =>  $request->name,
            'email' =>  $request->email,
            'mobile'    =>  $request->mobile,
            'department'    =>  $request->department,
            'designation'   =>  $request->designation,
            'status'    =>  $request->status,
            'joining_date'  =>  $request->joining_date,
            'salary'    =>  $request->salary,
            'address'   =>  $request->address,
            'user_id'   =>  $users->id,

        ]);

             //   $employees = $request->all();

            $users->assignRole('employee');
            
        $leaveTypes = LeaveType::all();

foreach ($leaveTypes as $type) {
    EmployeeLeaveBalance::create([
        'employee_id' => $employees->id,
        'leave_type_id' => $type->id,
        'balance_leave' => $type->total_leave,
    ]);
}

        if($request->hasFile('photo')){
            $file = $request->file('photo');
            $fileName = time().'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/employees', $fileName, 'public');

            $employees['photo'] = 'employees/'.$fileName; 
            $employees->save();

        }
        //  dd($employees);
                
        if($employees->status == 'active'){
            Mail::to($employees->email)->send(new EmployeeCreatedMail($employees));
        }

        return redirect()->route('employees.index')->with('success', 'Employee added successfully');
    }

    public function edit(String $id)
    {

        $employees = Employee::find($id);
        $departments = Department::all();

        return view('employees.add', compact('employees', 'departments'));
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

        
        if($request->hasFile('photo')){
            $file = $request->photo;
            $fileName = time().'.'.$file->getClientOriginalExtension();

            $file->storeAs('public/employees', $fileName, 'public');
            $data['photo'] = 'employees/'.$fileName; 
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

        return redirect()->route('employees.index')->with('success', 'Employees updated successfully');
    }

    public function delete(String $id)
    {

        $employees = Employee::findOrFail($id);

        $employees->delete();




        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully');
    }

    public function view(String $id){

        $employees = Employee::find($id);

        return view('employees.view',compact('employees'));
    }
}
