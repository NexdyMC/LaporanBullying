<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PemantauanController extends Controller
{
    public function index(): View
    {
        return view('dashboard.guru_bk.tugas-pemantauan');
    }
}
