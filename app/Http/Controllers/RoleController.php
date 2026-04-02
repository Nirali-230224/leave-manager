<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPUnit\Framework\MockObject\Stub\ReturnStub;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(){
        
        $roles = Role::paginate(10);

        return view('roles.index',compact('roles'));
    }

    public function add(){

        $permissions = Permission::all();

        return view('roles.add',compact('permissions'));
    }

    public function store(Request $request){
            $role = Role::create(['name' => $request->name]);
            $role->syncPermissions($request->permissions);

            return redirect()->route('roles.index')->with('success','Role added successfully');
    }

    public function edit($id)
{
    $roles = Role::findById($id);
    $permissions = Permission::all();
    $rolePermissions = $roles->permissions->pluck('name')->toArray();

    return view('roles.add', compact('roles', 'permissions', 'rolePermissions'));
}
    
    public function update(Request $request,$id){
        $role = Role::findById($id);
       // dd($request);
        $role->syncPermissions($request->permissions);
        return redirect()->route('roles.index')->with('success','Role updated successfully');
    }

    public function delete(String $id){

        $role = Role::findById($id)->delete();
        
        return back()->with('success','Data deleted successfully');
    }
}
