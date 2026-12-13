<?php

namespace App\Http\Controllers\Dashboard\Sekolah;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.sekolah.dashboard-sekolah');
    }
}
