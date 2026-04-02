<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\returnValue;

class DepartmentController extends Controller
{
    public function index() {

        $departments = Department::paginate(5);
        
        return view('department.index',compact('departments'));
    }

    public function add(){

        return view('department.add');
       
    }

    public function store(Request $request){

        $validatedata = Validator::make($request->all(),[
            'name'  =>  'required',
            'code'  =>  'required',
        ]);

        if($validatedata->fails()){
            return redirect()->back()->withErrors($validatedata)->withInput();
        }

        $departments = Department::create([
            'name'  =>  $request->name,
            'code'  =>  $request->code,
        ]);

        return redirect()->route('departments.index')->with('success','Department added successfully');
    }

    public function edit(Request $request,String $id){

        $departments = Department::find($id);
        
        return view('department.add',compact('departments'));
    }

    public function update(Request $request,$id){

        $validatedata = Validator::make($request->all(),[
            'name'  =>  'required',
            'code'  =>  'required',
        ]);

        if($validatedata->fails()){

            return redirect()->back()->withErrors($validatedata)->withInput();

        }

        $departments = Department::find($id);

        $departments->update([
            'name'  =>  $request->name,
            'code'  =>  $request->code,
        ]);

        return redirect()->route('departments.index')->with('success','Department updated successfully');

    }

    public function delete(String $id){

        $departments = Department::findOrFail($id);
        $departments->delete();

        return redirect()->route('departments.index')->with('success','Department deleted successfully');
    }
    

}
