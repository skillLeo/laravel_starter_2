<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers       = User::count();
        $totalRoles       = Role::count();
        $totalPermissions = Permission::count();
        $recentUsers      = User::with('roles')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalUsers',
            'totalRoles',
            'totalPermissions',
            'recentUsers'
        ));
    }
}