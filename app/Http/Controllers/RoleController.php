<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:roles']);
    }
	
	public function index() { 
		$data['roles'] = Role::get();
		return view("backend.roles.home" , $data);
	}
	
	public function edit($id) { 
		$data['role'] = Role::find($id);
		$data['permissions'] = Permission::get();
		$data['permissions_role'] = $data['role']->permissions->pluck('id')->toArray();
		return view("backend.roles.edit" , $data);
	}
	
	public function update(Request $request) { 
		$role_id = $request->input('id');
		$role = Role::findOrFail($role_id);
		
		$role->update([
			"display_name" => $request->input('display_name'), 
			"description" => $request->input('description') 
		]);
		
		$permissions = $request->input('permissions');
		$role->syncPermissions($permissions);
		
		return redirect("roles/edit/$role_id")->with('message-success', 'Role updated successfully!');
	}
}
