<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    /* public function __construct()
    {
        $this->middleware('can:Ver Dashboard')->only('index');   
    } */

    public function index()
    {
        $superAdminRoleId = Role::where('name', 'Super Admin')->first()->id;

        $data = [
            'usuarios' => User::whereDoesntHave('roles', function ($query) use ($superAdminRoleId) { $query->where('id', $superAdminRoleId); })->count(),
            'roles' => Role::whereNotIn('name', ['Super Admin'])->count(),
            'sycn' => Survey::where('is_synced', 1)->count(),
            //conteo de los rechazoz
            'rechazo' => Survey::where('status', 'rechazo')->count(),
            'completo' => Survey::where('status', 'completo')->count(),
        ];  

        return view('dashboard' , compact('data'));
    }
}
