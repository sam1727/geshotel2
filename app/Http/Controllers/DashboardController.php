<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function superAdmin()
    {
        $user = Session::get('user');
        return view('dashboards.superadmin', compact('user'));
    }

    public function admin()
    {
        $user = Session::get('user');
        return view('dashboards.admin', compact('user'));
    }

    public function general()
    {
        $user = Session::get('user');
        return view('dashboards.general', compact('user'));
    }
}
