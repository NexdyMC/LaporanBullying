<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        return view('dashboard.admin.pengguna');
    }
}
