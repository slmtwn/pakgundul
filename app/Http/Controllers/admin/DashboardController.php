<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //menampilkan dashboard
    public function index()
    {
        return view('dashboard')->with('title','Dashboard');
    }
}
