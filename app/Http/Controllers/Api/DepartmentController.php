<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DepartmentController extends Controller
{
    public function index()
    {

        $departments = Department::all();

        return response()->json([
            'status'    =>  true,
            'data'  =>  $departments,
        ]);
    }

    public function store(Request $request)
    {
        $validatedata = Validator::make($request->all(), [
            'name'  =>  'required',
            'code'  =>  'required',
        ]);

        if ($validatedata->fails()) {
            return redirect()->back()->withErrors($validatedata)->withInput();
        }

        $departments = Department::create([
            'name'  =>  $request->name,
            'code'  =>  $request->code,
        ]);

        return response()->json([
            'status'    =>  true,
            'data'  =>  $departments
        ]);
    }

    public function update(Request $request, $id)
    {

        $validatedata = Validator::make($request->all(), [
            'name'  =>  'required',
            'code'  =>  'required',
        ]);

        if ($validatedata->fails()) {

            return redirect()->back()->withErrors($validatedata)->withInput();
        }

        $departments = Department::find($id);

        $departments->update([
            'name'  =>  $request->name,
            'code'  =>  $request->code,
        ]);

        return response()->json([
            'status'    =>  true,
            'data'  =>  $departments
        ]);
    }

    public function delete(String $id){

        $departments = Department::findOrFail($id);
        $departments->delete();

        return response()->json([
            'status'    =>  true,
            'data'  =>  $departments
        ]);
    }
}
