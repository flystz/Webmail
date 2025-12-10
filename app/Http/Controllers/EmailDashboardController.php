<?php

namespace App\Http\Controllers;

use App\Models\IW_EMAIL;
use App\Models\IW_EMAIL_LOG;

class EmailDashboardController extends Controller
{
    public function index()
    {
        $emails = IW_EMAIL::orderBy('CREATE_DATE', 'desc')->get();
        $logs = IW_EMAIL_LOG::orderBy('CREATE_DATE', 'desc')->get();

        return view('dashboard', compact('emails', 'logs'));
    }
}
