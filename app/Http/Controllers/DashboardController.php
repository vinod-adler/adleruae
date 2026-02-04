<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $total_users = User::count();

        return view('admin.layout.dashboard',compact('total_users'));
    }
}
