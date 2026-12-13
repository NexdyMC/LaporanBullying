<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        return view('dashboard.admin.kategori');
    }
}
