<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ExportController extends Controller
{
    public function index(): View
    {
        return view('dashboard.guru_bk.export');
    }
}
