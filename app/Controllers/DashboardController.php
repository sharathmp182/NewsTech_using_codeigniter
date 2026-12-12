<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    // Display user dashboard
    public function index()
    {
        return view('dashboard');
    }
}
