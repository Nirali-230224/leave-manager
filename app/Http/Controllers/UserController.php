<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(){

        $users = User::paginate(10);

        return view('users.index',compact('users'));
        
    }

    public function edit(Request $request,$id){
       
        $users = User::find($id);
        $roles = Role::all();

        

        return view('users.edit',compact('users','roles'));
    }

    public function update(Request $request,$id){
         $validatedata = Validator::make($request->all(),[
            'role'  =>  'required',
        ]);

        if($validatedata->fails()){
            return redirect()->back()->withErrors($validatedata)->withInput();
        }
       // dd($request->role);
        $users = User::find($id);

            $users->syncRoles([$request->role]);

       
        return redirect()->route('users.index')->with('success','Data updated');

    }
}
